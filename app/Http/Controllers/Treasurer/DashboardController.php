<?php

namespace App\Http\Controllers\Treasurer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Saving;
use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\User;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display treasurer dashboard
     */
    public function index()
    {
        $data = $this->getDashboardData();
        return view('treasurer.dashboard.index', $data);
    }

    /**
     * Get all dashboard data with caching for performance
     */
   private function getDashboardData()
{
    $user = Auth::user();
    $branchId = $user->branch_id;

    // Cache dashboard data for 5 minutes to reduce database load
    $cacheKey = 'treasurer_dashboard_' . $user->id . '_' . date('Y-m-d-H');

    return Cache::remember($cacheKey, 300, function () use ($user, $branchId) {
        $today = now();
        $startOfMonth = $today->copy()->startOfMonth();
        $endOfMonth = $today->copy()->endOfMonth();
        $yesterday = $today->copy()->subDay();
        $lastWeek = $today->copy()->subWeek();

        // === REAL-TIME CASH POSITION ===
        // Get cash transactions for this branch
        $todayCashIn = Saving::where('branch_id', $branchId)
            ->whereDate('transaction_date', $today)
            ->where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->where('payment_method', 'cash')
            ->sum('amount');

        $todayCashOut = Saving::where('branch_id', $branchId)
            ->whereDate('transaction_date', $today)
            ->where('status', 'verified')
            ->where('transaction_type', 'withdrawal')
            ->where('payment_method', 'cash')
            ->sum('amount');

        // Get opening balance from cash reconciliation or use 0
        $openingBalance = 0; // You'll need to implement CashReconciliation model
        $expectedCash = $openingBalance + $todayCashIn - $todayCashOut;

        // === SAVINGS STATISTICS ===
        // Get total savings from savings_balances table
        $totalSavings = \App\Models\SavingsBalance::where('branch_id', $branchId)
            ->sum('current_balance');

        $pendingSavings = Saving::where('branch_id', $branchId)
            ->where('status', 'pending')
            ->count();

        $todayDeposits = Saving::where('branch_id', $branchId)
            ->whereDate('transaction_date', $today)
            ->where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->sum('amount');

        $todayWithdrawals = Saving::where('branch_id', $branchId)
            ->whereDate('transaction_date', $today)
            ->where('status', 'verified')
            ->where('transaction_type', 'withdrawal')
            ->sum('amount');

        // === LOAN PORTFOLIO STATISTICS ===
        $totalActiveLoans = Loan::where('branch_id', $branchId)
            ->where('status', 'active')
            ->count();

        $totalLoanAmount = Loan::where('branch_id', $branchId)
            ->where('status', 'active')
            ->sum('principal_amount');

        // Overdue repayments
        $overdueRepayments = LoanRepayment::where('branch_id', $branchId)
            ->where('status', 'pending')
            ->where('due_date', '<', $today)
            ->count();

        // === PORTFOLIO AT RISK (PAR) ===
        $par1_30 = $this->calculatePAR(1, 30, $branchId);
        $par31_60 = $this->calculatePAR(31, 60, $branchId);
        $par61_plus = $this->calculatePAR(61, null, $branchId);
        $totalPAR = $par1_30 + $par31_60 + $par61_plus;

        // === DAILY COLLECTIONS ===
        $todayCollections = LoanRepayment::where('branch_id', $branchId)
            ->whereDate('payment_date', $today)
            ->where('status', 'verified')
            ->sum('amount');

        $weeklyCollections = LoanRepayment::where('branch_id', $branchId)
            ->whereBetween('payment_date', [$lastWeek, $today])
            ->where('status', 'verified')
            ->sum('amount');

        // === EXPENSE MANAGEMENT ===
        try {
            $pendingExpenses = Expense::where('branch_id', $branchId)
                ->where('status', 'pending')
                ->count();

            $monthlyExpenses = Expense::where('branch_id', $branchId)
                ->where('status', 'approved')
                ->whereBetween('expense_date', [$startOfMonth, $endOfMonth])
                ->sum('amount');
        } catch (\Exception $e) {
            $pendingExpenses = 0;
            $monthlyExpenses = 0;
        }

        // === MEMBER ACTIVITY ===
        $totalMembers = User::where('branch_id', $branchId)
            ->where('role', 'member')
            ->where('status', 'active')
            ->count();

        // Active members (contributed in last week)
        $activeMembers = User::where('branch_id', $branchId)
            ->where('role', 'member')
            ->where('status', 'active')
            ->whereHas('savings', function($query) use ($lastWeek, $branchId) {
                $query->where('transaction_date', '>=', $lastWeek)
                    ->where('status', 'verified')
                    ->where('branch_id', $branchId);
            })
            ->count();

        // === RECENT ACTIVITIES ===
        $recentPending = Saving::with('user')
            ->where('branch_id', $branchId)
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentOverdue = LoanRepayment::with(['loan' => function($query) {
                $query->with('user');
            }])
            ->where('branch_id', $branchId)
            ->where('status', 'pending')
            ->where('due_date', '<', $today)
            ->orderBy('due_date')
            ->take(5)
            ->get();

        // === RECENT EXPENSES ===
        $recentExpenses = collect();
        if (class_exists(\App\Models\Expense::class)) {
            $recentExpenses = \App\Models\Expense::with('category')
                ->where('branch_id', $branchId)
                ->where('status', 'approved')
                ->latest()
                ->take(5)
                ->get();
        }

        // === CHART DATA - Last 6 months for better trend analysis ===
        $chartData = $this->generateChartData(6, $branchId);

        return [
            // Cash Position
            'expectedCash' => $expectedCash,
            'todayCashIn' => $todayCashIn,
            'todayCashOut' => $todayCashOut,
            'openingBalance' => $openingBalance,

            // Savings Metrics
            'totalSavings' => $totalSavings,
            'pendingSavings' => $pendingSavings,
            'todayDeposits' => $todayDeposits,
            'todayWithdrawals' => $todayWithdrawals,

            // Loan Portfolio
            'totalActiveLoans' => $totalActiveLoans,
            'totalLoanAmount' => $totalLoanAmount,
            'overdueRepayments' => $overdueRepayments,
            'todayCollections' => $todayCollections,
            'weeklyCollections' => $weeklyCollections,

            // Portfolio at Risk
            'par1_30' => $par1_30,
            'par31_60' => $par31_60,
            'par61_plus' => $par61_plus,
            'totalPAR' => $totalPAR,

            // Expense Management
            'pendingExpenses' => $pendingExpenses,
            'monthlyExpenses' => $monthlyExpenses,

            // Member Statistics
            'totalMembers' => $totalMembers,
            'activeMembers' => $activeMembers,

            // Recent Activities
            'recentPending' => $recentPending,
            'recentOverdue' => $recentOverdue,
            'recentExpenses' => $recentExpenses,

            // Chart Data
            'chartMonths' => $chartData['months'],
            'chartDepositsData' => $chartData['deposits'],
            'chartWithdrawalsData' => $chartData['withdrawals'],
            'chartLoansData' => $chartData['loans'],
            'chartCollectionsData' => $chartData['collections'],

            // User info for display
            'user' => $user,
            'branchId' => $branchId,
        ];
    });
}

    /**
     * Calculate Portfolio at Risk (PAR) for given days range
     */
   private function calculatePAR($daysFrom = 1, $daysTo = null, $branchId = null)
{
    $today = now();

    $query = LoanRepayment::join('loans', 'loan_repayments.loan_id', '=', 'loans.id')
        ->where('loan_repayments.status', 'pending')
        ->where('loan_repayments.due_date', '<', $today);

    // Add branch filter if provided
    if ($branchId) {
        $query->where('loan_repayments.branch_id', $branchId);
    }

    if ($daysTo) {
        $startDate = $today->copy()->subDays($daysTo);
        $endDate = $today->copy()->subDays($daysFrom - 1);
        $query->whereBetween('loan_repayments.due_date', [$startDate, $endDate]);
    } else {
        $startDate = $today->copy()->subDays($daysFrom - 1);
        $query->where('loan_repayments.due_date', '<', $startDate);
    }

    // Fixed: Use 'amount' instead of 'due_amount'
    return $query->sum('loan_repayments.amount');
}

    /**
     * Generate chart data for specified number of months
     */
    private function generateChartData($months = 6, $branchId = null)
    {
        $monthsArray = collect();
        $depositsArray = collect();
        $withdrawalsArray = collect();
        $loansArray = collect();
        $collectionsArray = collect();

        for ($i = $months - 1; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            // Monthly deposits
            $monthDeposits = Saving::where('status', 'verified')
                ->where('transaction_type', 'deposit')
                ->whereBetween('transaction_date', [$monthStart, $monthEnd]);

            // Monthly withdrawals
            $monthWithdrawals = Saving::where('status', 'verified')
                ->where('transaction_type', 'withdrawal')
                ->whereBetween('transaction_date', [$monthStart, $monthEnd]);

            // Monthly loans disbursed
            $monthLoans = Loan::where('status', 'disbursed')
                ->whereBetween('disbursement_date', [$monthStart, $monthEnd]);

            // Monthly collections
            $monthCollections = LoanRepayment::where('status', 'verified')
                ->whereBetween('payment_date', [$monthStart, $monthEnd]);

            // Add branch filter if provided
            if ($branchId) {
                $monthDeposits->where('branch_id', $branchId);
                $monthWithdrawals->where('branch_id', $branchId);
                $monthLoans->where('branch_id', $branchId);
                $monthCollections->where('branch_id', $branchId);
            }

            $monthsArray->push($month->format('M Y'));
            $depositsArray->push($monthDeposits->sum('amount'));
            $withdrawalsArray->push($monthWithdrawals->sum('amount'));
            $loansArray->push($monthLoans->sum('principal_amount'));
            $collectionsArray->push($monthCollections->sum('amount'));
        }

        return [
            'months' => $monthsArray,
            'deposits' => $depositsArray,
            'withdrawals' => $withdrawalsArray,
            'loans' => $loansArray,
            'collections' => $collectionsArray,
        ];
    }

    /**
     * Get quick stats for dashboard widgets (AJAX endpoint)
     */
    public function quickStats(Request $request)
    {
        $user = Auth::user();
        $branchId = $user->branch_id;

        $stats = [
            'cash_in_hand' => $this->getCashInHand($branchId),
            'today_transactions' => $this->getTodayTransactionCount($branchId),
            'urgent_actions' => $this->getUrgentActionsCount($branchId),
            'system_alerts' => $this->getSystemAlerts($branchId),
        ];

        return response()->json($stats);
    }

    /**
     * Get cash in hand (estimated)
     */
    private function getCashInHand($branchId)
    {
        // Simplified version - sum up cash transactions
        $today = now();
        $startOfDay = $today->copy()->startOfDay();

        // Get today's cash transactions for this branch
        $todayCashIn = Saving::where('branch_id', $branchId)
            ->whereDate('transaction_date', $today)
            ->where('payment_method', 'cash')
            ->where('transaction_type', 'deposit')
            ->where('status', 'verified')
            ->sum('amount');

        $todayCashOut = Saving::where('branch_id', $branchId)
            ->whereDate('transaction_date', $today)
            ->where('payment_method', 'cash')
            ->where('transaction_type', 'withdrawal')
            ->where('status', 'verified')
            ->sum('amount');

        return $todayCashIn - $todayCashOut;
    }

    /**
     * Get today's transaction count
     */
    private function getTodayTransactionCount($branchId)
    {
        return Saving::where('branch_id', $branchId)
            ->whereDate('transaction_date', now())
            ->where('status', 'verified')
            ->count();
    }

    /**
     * Get count of urgent actions needed
     */
    private function getUrgentActionsCount($branchId)
    {
        $count = 0;

        // Overdue repayments > 30 days
        $count += LoanRepayment::where('branch_id', $branchId)
            ->where('status', 'pending')
            ->where('due_date', '<', now()->subDays(30))
            ->count();

        // Large pending transactions (> 1M)
        $count += Saving::where('branch_id', $branchId)
            ->where('status', 'pending')
            ->where('amount', '>', 1000000)
            ->count();

        return $count;
    }

    /**
     * Get system alerts
     */
    private function getSystemAlerts($branchId)
    {
        $alerts = [];

        // Check for low cash
        $cashInHand = $this->getCashInHand($branchId);
        if ($cashInHand < 500000) { // Less than 500K
            $alerts[] = [
                'type' => 'warning',
                'message' => 'Low cash balance: UGX ' . number_format($cashInHand, 0),
                'action' => 'Reconcile cash'
            ];
        }

        // Check for high PAR
        $totalPAR = $this->calculatePAR(1, null, $branchId);
        $totalLoanAmount = Loan::where('branch_id', $branchId)
            ->where('status', 'active')
            ->sum('principal_amount');

        if ($totalLoanAmount > 0) {
            $parPercentage = ($totalPAR / $totalLoanAmount) * 100;
            if ($parPercentage > 10) { // PAR > 10%
                $alerts[] = [
                    'type' => 'danger',
                    'message' => 'High PAR: ' . number_format($parPercentage, 1) . '%',
                    'action' => 'Review overdue loans'
                ];
            }
        }

        // Check for unverified large transactions
        $largePending = Saving::where('branch_id', $branchId)
            ->where('status', 'pending')
            ->where('amount', '>', 2000000) // > 2M
            ->count();

        if ($largePending > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => $largePending . ' large transaction(s) pending verification',
                'action' => 'Verify now'
            ];
        }

        return $alerts;
    }

    /**
     * Get activity timeline (AJAX endpoint)
     */
    public function activityTimeline(Request $request)
    {
        $user = Auth::user();
        $branchId = $user->branch_id;

        $activities = collect();

        // Recent transactions
        $transactions = Saving::with('user')
            ->where('branch_id', $branchId)
            ->where('status', 'verified')
            ->latest()
            ->take(10)
            ->get()
            ->map(function($transaction) {
                return [
                    'time' => $transaction->created_at->format('H:i'),
                    'type' => 'transaction',
                    'title' => $transaction->transaction_type == 'deposit' ? 'Deposit' : 'Withdrawal',
                    'description' => $transaction->user->first_name . ' - UGX ' . number_format($transaction->amount, 0),
                    'icon' => $transaction->transaction_type == 'deposit' ? 'arrow-down' : 'arrow-up',
                    'color' => $transaction->transaction_type == 'deposit' ? 'success' : 'warning',
                ];
            });

        $activities = $activities->merge($transactions);

        // Recent repayments
        $repayments = LoanRepayment::with(['loan' => function($q) {
            $q->with('user');
        }])
        ->where('branch_id', $branchId)
        ->where('status', 'verified')
        ->latest()
        ->take(10)
        ->get()
        ->map(function($repayment) {
            return [
                'time' => $repayment->payment_date->format('H:i'),
                'type' => 'repayment',
                'title' => 'Loan Repayment',
                'description' => $repayment->loan->user->first_name . ' - UGX ' . number_format($repayment->amount, 0),
                'icon' => 'dollar-sign',
                'color' => 'info',
            ];
        });

        $activities = $activities->merge($repayments);

        // Sort by time
        $activities = $activities->sortByDesc('time')->values();

        return response()->json($activities);
    }
}
