<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User, Branch, Loan, LoanRepayment, Saving, Expense, Transaction};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ========== KEY STATISTICS ==========
        $totalMembers = User::where('role', 'member')->where('status', 'active')->count();
        $totalBranches = Branch::where('status', 'active')->count();
        $totalStaff = User::whereIn('role', ['head_office_admin', 'head_office_manager', 'branch_manager', 'branch_secretary', 'branch_treasurer', 'mobile_treasurer'])
            ->where('users.status', 'active')
            ->count();

        // Financial Statistics
        $totalSavings = Saving::where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->sum('amount');

        // Use principal_amount instead of amount
        $totalLoans = Loan::whereIn('status', ['active', 'disbursed'])
            ->sum('principal_amount');

        // FIXED: Use payment_date instead of repayment_date
        $totalLoanRepayments = DB::table('loan_repayments')
            ->where('status', 'verified')
            ->sum('amount');

        $totalExpenses = Expense::where('status', 'paid')
            ->sum('amount');

        // ========== BRANCH PERFORMANCE ==========
        $branchPerformance = Branch::withCount(['members' => function($query) {
            $query->where('users.status', 'active')
                  ->where('users.role', 'member');
        }])
        ->with(['manager'])
        ->where('branches.status', 'active')
        ->get()
        ->map(function($branch) {
            // Calculate branch savings with explicit table references
            $branchSavings = Saving::join('users', 'users.id', '=', 'savings.user_id')
                ->where('users.branch_id', $branch->id)
                ->where('savings.status', 'verified')
                ->where('savings.transaction_type', 'deposit')
                ->sum('savings.amount');

            // Calculate branch loans - FIXED: using member_id and principal_amount
            $branchLoans = Loan::join('users', 'users.id', '=', 'loans.member_id')
                ->where('users.branch_id', $branch->id)
                ->whereIn('loans.status', ['active', 'disbursed'])
                ->sum('loans.principal_amount');

            $branch->total_savings = $branchSavings;
            $branch->total_loans = $branchLoans;
            return $branch;
        });

        // ========== MONTHLY SAVINGS TREND ==========
        $monthlySavings = Saving::select(
                DB::raw('MONTH(transaction_date) as month'),
                DB::raw('YEAR(transaction_date) as year'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->where('transaction_date', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        // Format for chart
        $savingsTrend = [];
        $months = [];
        foreach ($monthlySavings as $saving) {
            $monthName = date('M Y', mktime(0, 0, 0, $saving->month, 1, $saving->year));
            $months[] = $monthName;
            $savingsTrend[] = $saving->total;
        }

        // ========== LOAN PORTFOLIO ==========
        $loanPortfolio = [
            'active' => Loan::where('status', 'active')->count(),
            'disbursed' => Loan::where('status', 'disbursed')->count(),
            'approved' => Loan::where('status', 'approved')->count(),
            'pending' => Loan::where('status', 'pending')->count(),
            'defaulted' => Loan::where('status', 'defaulted')->count(),
            'completed' => Loan::where('status', 'completed')->count(),
        ];

        // ========== RECENT ACTIVITIES ==========
        $recentActivities = Saving::with(['user', 'branch'])
            ->where('savings.status', 'verified')
            ->orderBy('savings.created_at', 'desc')
            ->limit(10)
            ->get();

        // ========== MEMBERSHIP GROWTH ==========
        $membershipGrowth = User::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as count')
            )
            ->where('role', 'member')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        $membershipData = [];
        $memberMonths = [];
        foreach ($membershipGrowth as $growth) {
            $monthName = date('M Y', mktime(0, 0, 0, $growth->month, 1, $growth->year));
            $memberMonths[] = $monthName;
            $membershipData[] = $growth->count;
        }

        // ========== LOAN REPAYMENT RATE ==========
        $totalDueRepayments = Loan::whereIn('status', ['active', 'disbursed'])->sum('total_amount');
        $totalPaidRepayments = $totalLoanRepayments;
        $repaymentRate = $totalDueRepayments > 0 ? ($totalPaidRepayments / $totalDueRepayments) * 100 : 0;

        // ========== TOP PERFORMING BRANCHES ==========
        $topBranches = Branch::select('branches.*')
            ->selectSub(function($query) {
                $query->selectRaw('COUNT(*)')
                    ->from('users')
                    ->whereColumn('users.branch_id', 'branches.id')
                    ->where('users.status', 'active')
                    ->where('users.role', 'member');
            }, 'members_count')
            ->selectSub(function($query) {
                $query->selectRaw('SUM(savings.amount)')
                    ->from('savings')
                    ->join('users', 'users.id', '=', 'savings.user_id')
                    ->whereColumn('users.branch_id', 'branches.id')
                    ->where('savings.status', 'verified')
                    ->where('savings.transaction_type', 'deposit');
            }, 'total_savings')
            ->where('branches.status', 'active')
            ->orderByDesc('total_savings')
            ->limit(5)
            ->get();

        // Additional calculations for the view
        $membershipGrowthRate = $this->calculateMembershipGrowthRate();
        $savingsGrowth = $this->calculateSavingsGrowth();
        $loanDisbursementsData = $this->getLoanDisbursementsData();
        $loanRepaymentsData = $this->getLoanRepaymentsData();
        $todayTransactions = $this->getTodayTransactionsCount();
        $newMembersToday = $this->getNewMembersToday();
        $pendingLoanApplications = $this->getPendingLoanApplications();
        $totalPAR = $this->calculateTotalPAR();
        $par1_30 = $this->calculatePARByDays(1, 30);
        $par31_60 = $this->calculatePARByDays(31, 60);
        $par61_plus = $this->calculatePARByDays(61, null);

        // Get chart data - FIXED: Use consistent data structure
        $chartMonths = $months;
        $chartDepositsData = $savingsTrend;
        $chartWithdrawalsData = $this->getMonthlyWithdrawalsData();
        $chartCollectionsData = $this->getMonthlyCollectionsData();

        return view('head-office.dashboard.index', compact(
            'totalMembers',
            'totalBranches',
            'totalStaff',
            'totalSavings',
            'totalLoans',
            'totalLoanRepayments',
            'totalExpenses',
            'branchPerformance',
            'months',
            'savingsTrend',
            'loanPortfolio',
            'recentActivities',
            'memberMonths',
            'membershipData',
            'repaymentRate',
            'topBranches',
            'membershipGrowthRate',
            'savingsGrowth',
            'loanDisbursementsData',
            'loanRepaymentsData',
            'todayTransactions',
            'newMembersToday',
            'pendingLoanApplications',
            'totalPAR',
            'par1_30',
            'par31_60',
            'par61_plus',
            'chartMonths',
            'chartDepositsData',
            'chartWithdrawalsData',
            'chartCollectionsData'
        ));
    }

    /**
     * Get activities for dashboard (AJAX)
     */
    public function getActivities()
    {
        $activities = Saving::with(['user', 'branch'])
            ->where('savings.status', 'verified')
            ->orderBy('savings.created_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function($activity) {
                return [
                    'title' => $activity->user ? $activity->user->full_name : 'Unknown User',
                    'description' => $activity->transaction_type == 'deposit' ?
                        'Deposited UGX ' . number_format($activity->amount, 0) :
                        'Withdrew UGX ' . number_format($activity->amount, 0),
                    'time' => $activity->created_at->diffForHumans(),
                    'color' => $activity->transaction_type == 'deposit' ? 'success' : 'warning',
                    'icon' => $activity->transaction_type == 'deposit' ? 'plus-circle' : 'minus-circle',
                    'branch' => $activity->branch ? $activity->branch->name : 'Unknown Branch',
                    'user' => $activity->user ? $activity->user->full_name : 'Unknown User'
                ];
            });

        return response()->json($activities);
    }

    // ========== HELPER METHODS ==========

    private function calculateMembershipGrowthRate()
    {
        $currentMonth = User::where('role', 'member')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $lastMonth = User::where('role', 'member')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();

        return $lastMonth > 0 ? (($currentMonth - $lastMonth) / $lastMonth) * 100 : 0;
    }

    private function calculateSavingsGrowth()
    {
        $currentMonth = Saving::where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        $lastMonth = Saving::where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->sum('amount');

        return $currentMonth - $lastMonth;
    }

    private function getLoanDisbursementsData()
    {
        // Get loan disbursements for the last 12 months
        $data = Loan::select(
                DB::raw('MONTH(disbursement_date) as month'),
                DB::raw('YEAR(disbursement_date) as year'),
                DB::raw('SUM(principal_amount) as total')
            )
            ->whereIn('status', ['active', 'disbursed'])
            ->whereNotNull('disbursement_date')
            ->where('disbursement_date', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->pluck('total')
            ->toArray();

        return array_pad($data, 12, 0);
    }

    private function getLoanRepaymentsData()
    {
        // FIXED: Use payment_date instead of repayment_date
        $data = DB::table('loan_repayments')
            ->select(
                DB::raw('MONTH(payment_date) as month'),
                DB::raw('YEAR(payment_date) as year'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'verified')
            ->where('payment_date', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->pluck('total')
            ->toArray();

        return array_pad($data, 12, 0);
    }

    private function getMonthlyWithdrawalsData()
    {
        // Get withdrawals for the last 12 months
        $data = Saving::select(
                DB::raw('MONTH(transaction_date) as month'),
                DB::raw('YEAR(transaction_date) as year'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'verified')
            ->where('transaction_type', 'withdrawal')
            ->where('transaction_date', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->pluck('total')
            ->toArray();

        return array_pad($data, 12, 0);
    }

    private function getMonthlyCollectionsData()
    {
        // Get total collections (deposits + loan repayments) for the last 12 months
        $data = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $startDate = $date->copy()->startOfMonth();
            $endDate = $date->copy()->endOfMonth();

            $deposits = Saving::where('status', 'verified')
                ->where('transaction_type', 'deposit')
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->sum('amount');

            $loanRepayments = DB::table('loan_repayments')
                ->where('status', 'verified')
                ->whereBetween('payment_date', [$startDate, $endDate])
                ->sum('amount');

            $data[] = $deposits + $loanRepayments;
        }

        return $data;
    }

    private function getTodayTransactionsCount()
    {
        return Saving::whereDate('transaction_date', today())->count();
    }

    private function getNewMembersToday()
    {
        return User::where('role', 'member')
            ->whereDate('created_at', today())
            ->count();
    }

    private function getPendingLoanApplications()
    {
        return Loan::where('status', 'pending')->count();
    }

    /**
     * Calculate total Portfolio at Risk (PAR)
     * PAR should be based on balance, not principal_amount
     */
    private function calculateTotalPAR()
    {
        // PAR = Loans overdue by 1+ days
        return Loan::whereIn('status', ['active', 'disbursed'])
            ->where(function($query) {
                $query->where('next_payment_date', '<', now())
                      ->orWhereHas('repayments', function($q) {
                          $q->where('payment_status', 'late')
                            ->where('due_date', '<', now());
                      });
            })
            ->sum('balance');
    }

    /**
     * Calculate PAR by days overdue
     */
    private function calculatePARByDays($minDays, $maxDays = null)
    {
        $query = Loan::whereIn('status', ['active', 'disbursed'])
            ->where('next_payment_date', '<', now()->subDays($minDays - 1));

        if ($maxDays) {
            $query->where('next_payment_date', '>=', now()->subDays($maxDays));
        }

        return $query->sum('balance');
    }

    /**
     * Get daily transactions summary
     */
    public function getDailySummary(Request $request)
    {
        $date = $request->get('date', today());

        $deposits = Saving::where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->whereDate('transaction_date', $date)
            ->sum('amount');

        $withdrawals = Saving::where('status', 'verified')
            ->where('transaction_type', 'withdrawal')
            ->whereDate('transaction_date', $date)
            ->sum('amount');

        $expenses = Expense::where('status', 'paid')
            ->whereDate('expense_date', $date)
            ->sum('amount');

        $newMembers = User::where('role', 'member')
            ->whereDate('created_at', $date)
            ->count();

        return response()->json([
            'date' => $date,
            'deposits' => $deposits,
            'withdrawals' => $withdrawals,
            'expenses' => $expenses,
            'new_members' => $newMembers,
            'net_cashflow' => $deposits - $withdrawals - $expenses
        ]);
    }

    /**
     * Get branch performance comparison
     */
    public function getBranchComparison(Request $request)
    {
        $branches = Branch::where('status', 'active')
            ->withCount(['members' => function($query) {
                $query->where('users.status', 'active')
                      ->where('users.role', 'member');
            }])
            ->get()
            ->map(function($branch) {
                $savings = Saving::join('users', 'users.id', '=', 'savings.user_id')
                    ->where('users.branch_id', $branch->id)
                    ->where('savings.status', 'verified')
                    ->where('savings.transaction_type', 'deposit')
                    ->sum('savings.amount');

                // FIXED: Changed user_id to member_id and balance to principal_amount
                $loans = Loan::join('users', 'users.id', '=', 'loans.member_id')
                    ->where('users.branch_id', $branch->id)
                    ->whereIn('loans.status', ['active', 'disbursed'])
                    ->sum('loans.principal_amount');

                // FIXED: Changed user_id to member_id in loan_repayments join
                $repayments = DB::table('loan_repayments')
                    ->join('loans', 'loan_repayments.loan_id', '=', 'loans.id')
                    ->join('users', 'users.id', '=', 'loans.member_id')
                    ->where('users.branch_id', $branch->id)
                    ->where('loan_repayments.status', 'verified')
                    ->sum('loan_repayments.amount');

                return [
                    'id' => $branch->id,
                    'name' => $branch->name,
                    'code' => $branch->code,
                    'manager' => $branch->manager ? $branch->manager->full_name : 'No Manager',
                    'members_count' => $branch->members_count,
                    'total_savings' => $savings,
                    'total_loans' => $loans,
                    'total_repayments' => $repayments,
                    'savings_per_member' => $branch->members_count > 0 ? $savings / $branch->members_count : 0,
                    'loan_ratio' => $savings > 0 ? ($loans / $savings) * 100 : 0
                ];
            });

        return response()->json($branches);
    }

    /**
     * Get financial trends for charts
     */
    public function getFinancialTrends(Request $request)
    {
        $period = $request->get('period', 'monthly'); // monthly, quarterly, yearly
        $months = $request->get('months', 12);

        $data = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $startDate = $date->copy()->startOfMonth();
            $endDate = $date->copy()->endOfMonth();

            $deposits = Saving::where('status', 'verified')
                ->where('transaction_type', 'deposit')
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->sum('amount');

            $withdrawals = Saving::where('status', 'verified')
                ->where('transaction_type', 'withdrawal')
                ->whereBetween('transaction_date', [$startDate, $endDate])
                ->sum('amount');

            // FIXED: Changed amount to principal_amount
            $loanDisbursements = Loan::whereIn('status', ['active', 'disbursed'])
                ->whereBetween('disbursement_date', [$startDate, $endDate])
                ->sum('principal_amount');

            // FIXED: Use payment_date instead of repayment_date
            $loanRepayments = DB::table('loan_repayments')
                ->where('status', 'verified')
                ->whereBetween('payment_date', [$startDate, $endDate])
                ->sum('amount');

            $expenses = Expense::where('status', 'paid')
                ->whereBetween('expense_date', [$startDate, $endDate])
                ->sum('amount');

            $data[] = [
                'period' => $date->format('M Y'),
                'deposits' => $deposits,
                'withdrawals' => $withdrawals,
                'loan_disbursements' => $loanDisbursements,
                'loan_repayments' => $loanRepayments,
                'expenses' => $expenses,
                'net_cashflow' => $deposits - $withdrawals - $expenses
            ];
        }

        return response()->json($data);
    }

    /**
     * Get dashboard stats summary
     */
    public function getStatsSummary()
    {
        $totalMembers = User::where('role', 'member')->where('status', 'active')->count();
        $activeBranches = Branch::where('status', 'active')->count();
        $totalSavings = Saving::where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->sum('amount');

        // FIXED: Changed amount to principal_amount
        $activeLoans = Loan::whereIn('status', ['active', 'disbursed'])->sum('principal_amount');

        // Today's stats
        $todayDeposits = Saving::where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->whereDate('transaction_date', today())
            ->sum('amount');

        $todayWithdrawals = Saving::where('status', 'verified')
            ->where('transaction_type', 'withdrawal')
            ->whereDate('transaction_date', today())
            ->sum('amount');

        $todayExpenses = Expense::where('status', 'paid')
            ->whereDate('expense_date', today())
            ->sum('amount');

        $todayNewMembers = User::where('role', 'member')
            ->whereDate('created_at', today())
            ->count();

        return response()->json([
            'total_members' => $totalMembers,
            'active_branches' => $activeBranches,
            'total_savings' => $totalSavings,
            'active_loans' => $activeLoans,
            'today_deposits' => $todayDeposits,
            'today_withdrawals' => $todayWithdrawals,
            'today_expenses' => $todayExpenses,
            'today_new_members' => $todayNewMembers,
            'today_net_cashflow' => $todayDeposits - $todayWithdrawals - $todayExpenses
        ]);
    }

    /**
     * Get loan analytics for dashboard
     */
    public function getLoanAnalytics()
    {
        // Loan amount distribution by type
        $loanTypes = Loan::select(
                'loan_type',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(principal_amount) as total_amount'),
                DB::raw('AVG(interest_rate) as avg_interest_rate')
            )
            ->whereIn('status', ['active', 'disbursed', 'completed'])
            ->groupBy('loan_type')
            ->get();

        // Default rate by loan type
        $defaultRates = Loan::select(
                'loan_type',
                DB::raw('COUNT(*) as total_loans'),
                DB::raw('SUM(CASE WHEN status = "defaulted" THEN 1 ELSE 0 END) as defaulted_loans'),
                DB::raw('(SUM(CASE WHEN status = "defaulted" THEN 1 ELSE 0 END) / COUNT(*) * 100) as default_rate')
            )
            ->whereIn('status', ['active', 'disbursed', 'completed', 'defaulted'])
            ->groupBy('loan_type')
            ->get();

        // Monthly loan performance
        $monthlyPerformance = Loan::select(
                DB::raw('YEAR(disbursement_date) as year'),
                DB::raw('MONTH(disbursement_date) as month'),
                DB::raw('COUNT(*) as loans_disbursed'),
                DB::raw('SUM(principal_amount) as amount_disbursed'),
                DB::raw('SUM(CASE WHEN status = "defaulted" THEN 1 ELSE 0 END) as defaults')
            )
            ->whereIn('status', ['active', 'disbursed', 'completed', 'defaulted'])
            ->whereNotNull('disbursement_date')
            ->where('disbursement_date', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        return response()->json([
            'loan_types' => $loanTypes,
            'default_rates' => $defaultRates,
            'monthly_performance' => $monthlyPerformance,
            'overall_default_rate' => $loanTypes->sum('count') > 0 ?
                ($loanTypes->sum(function($type) { return $type->status == 'defaulted' ? 1 : 0; }) / $loanTypes->sum('count') * 100) : 0
        ]);
    }

    /**
     * Quick stats for dashboard cards
     */
    public function getQuickStats()
    {
        return response()->json([
            'today_deposits' => Saving::where('status', 'verified')
                ->where('transaction_type', 'deposit')
                ->whereDate('transaction_date', today())
                ->sum('amount'),
            'today_withdrawals' => Saving::where('status', 'verified')
                ->where('transaction_type', 'withdrawal')
                ->whereDate('transaction_date', today())
                ->sum('amount'),
            'today_loan_repayments' => DB::table('loan_repayments')
                ->where('status', 'verified')
                ->whereDate('payment_date', today())
                ->sum('amount'),
            'pending_transactions' => Saving::where('status', 'pending')->count(),
            'pending_loan_applications' => Loan::where('status', 'pending')->count(),
            'overdue_loans' => Loan::where('next_payment_date', '<', today())
                ->whereIn('status', ['active', 'disbursed'])
                ->count()
        ]);
    }
}
