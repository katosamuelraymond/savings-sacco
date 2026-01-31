<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Saving;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\Meeting;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show member dashboard
     */
    public function index()
    {
        $user = auth()->user();

        // Get savings summary using User model methods
        $totalDeposits = $user->getTotalSavings();
        $totalWithdrawals = $user->getTotalWithdrawals();
        $netSavings = $user->getNetSavingsBalance();

        // Get recent savings (last 5)
        $recentSavings = $user->savings()
            ->with('verifiedBy')
            ->latest()
            ->take(5)
            ->get();

        // Get loan summary
        $activeLoans = $user->loans()
            ->where('status', 'active')
            ->with(['loanProduct', 'repayments' => function($query) {
                $query->where('status', 'pending')->orderBy('due_date');
            }])
            ->get();

        $totalLoanBalance = $user->getTotalLoanBalance();
        $activeLoansCount = $user->getActiveLoansCount();

        // Get upcoming loan repayments (next 30 days)
        $upcomingRepayments = collect();
        $nextPayment = null;

        foreach ($activeLoans as $loan) {
            $repayments = $loan->repayments()
                ->where('status', 'pending')
                ->where('due_date', '>=', now())
                ->where('due_date', '<=', now()->addDays(30))
                ->get();

            $upcomingRepayments = $upcomingRepayments->merge($repayments);
        }

        // Sort and get next payment
        $upcomingRepayments = $upcomingRepayments->sortBy('due_date');
        $nextPayment = $upcomingRepayments->first();

        // Get pending loan applications
        $pendingApplications = $user->loanApplications()
            ->where('status', 'pending')
            ->count();

        // Get upcoming meetings (next 7 days)
        $upcomingMeetings = Meeting::where('date', '>=', now()->toDateString())
            ->where('date', '<=', now()->addDays(7))
            ->where('status', 'scheduled')
            ->orderBy('date')
            ->orderBy('start_time')
            ->take(3)
            ->get();

        // Get financial performance data (last 6 months)
        $months = collect();
        $savingsData = collect();

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            $monthDeposits = $user->savings()
                ->where('transaction_type', 'deposit')
                ->where('status', 'verified')
                ->whereBetween('transaction_date', [$monthStart, $monthEnd])
                ->sum('amount');

            $months->push($month->format('M Y'));
            $savingsData->push($monthDeposits);
        }

        // Calculate percentage increase if we have last month's data
        $percentageIncrease = 0;
        if (count($savingsData) >= 2 && $savingsData[4] > 0) {
            $lastMonth = $savingsData[4];
            $currentMonth = $savingsData[5] ?? $savingsData[4];
            $percentageIncrease = $lastMonth > 0 ? (($currentMonth - $lastMonth) / $lastMonth) * 100 : 0;
        }

        $data = [
            'user' => $user,
            'totalDeposits' => $totalDeposits,
            'totalWithdrawals' => $totalWithdrawals,
            'netSavings' => $netSavings,
            'totalSavings' => $user->savings_balance ?? 0, // Use the actual balance field
            'recentSavings' => $recentSavings,
            'activeLoans' => $activeLoans,
            'totalLoanBalance' => $totalLoanBalance,
            'activeLoansCount' => $activeLoansCount,
            'upcomingRepayments' => $upcomingRepayments->take(3),
            'nextPayment' => $nextPayment, // Pass the whole object, not just amount
            'nextPaymentAmount' => $nextPayment ? $nextPayment->due_amount : 0,
            'nextPaymentDate' => $nextPayment ? $nextPayment->due_date : null,
            'pendingApplications' => $pendingApplications,
            'availableLoanLimit' => $user->getAvailableLoanLimit(),
            'chartMonths' => $months,
            'chartSavingsData' => $savingsData,
            'percentageIncrease' => round($percentageIncrease, 1),
            'share_balance' => $user->share_balance ?? 0,
            'upcomingMeetings' => $upcomingMeetings,
        ];

        return view('member.dashboard.index', $data);
    }

    /**
     * Get dashboard statistics for AJAX requests
     */
    public function getStats()
    {
        $user = auth()->user();

        return response()->json([
            'savings_balance' => number_format($user->savings_balance ?? 0, 0),
            'total_loan_balance' => number_format($user->getTotalLoanBalance(), 0),
            'available_loan_limit' => number_format($user->getAvailableLoanLimit(), 0),
            'active_loans_count' => $user->getActiveLoansCount(),
            'pending_applications' => $user->loanApplications()->where('status', 'pending')->count(),
            'share_balance' => number_format($user->share_balance ?? 0, 0),
        ]);
    }

    /**
     * Get recent transactions for AJAX
     */
    public function getRecentTransactions()
    {
        $transactions = auth()->user()->savings()
            ->with('verifiedBy')
            ->latest()
            ->take(10)
            ->get()
            ->map(function($saving) {
                return [
                    'date' => $saving->transaction_date->format('M d, Y'),
                    'type' => $saving->transaction_type,
                    'type_label' => $saving->transaction_type == 'deposit' ? 'Deposit' : 'Withdrawal',
                    'description' => $saving->description ?? ($saving->transaction_type == 'deposit' ? 'Savings Contribution' : 'Savings Withdrawal'),
                    'amount' => number_format($saving->amount, 0),
                    'status' => $saving->status,
                    'status_class' => $saving->status == 'verified' ? 'active' :
                                   ($saving->status == 'pending' ? 'pending' : 'rejected'),
                    'badge_class' => $saving->transaction_type == 'deposit' ? 'bg-success' : 'bg-warning',
                    'text_class' => $saving->transaction_type == 'deposit' ? 'text-success' : 'text-danger',
                ];
            });

        return response()->json(['transactions' => $transactions]);
    }

    /**
     * Get upcoming payments for AJAX
     */
    public function getUpcomingPayments()
    {
        $user = auth()->user();
        $upcomingRepayments = collect();

        $activeLoans = $user->loans()
            ->where('status', 'active')
            ->with(['repayments' => function($query) {
                $query->where('status', 'pending')
                      ->where('due_date', '>=', now())
                      ->where('due_date', '<=', now()->addDays(30))
                      ->orderBy('due_date');
            }])
            ->get();

        foreach ($activeLoans as $loan) {
            $upcomingRepayments = $upcomingRepayments->merge($loan->repayments);
        }

        $upcomingRepayments = $upcomingRepayments->sortBy('due_date')->take(3);

        $formattedRepayments = $upcomingRepayments->map(function($repayment) {
            return [
                'installment_number' => $repayment->installment_number,
                'due_date' => $repayment->due_date->format('M d, Y'),
                'due_amount' => number_format($repayment->due_amount, 0),
                'loan_id' => $repayment->loan_id,
            ];
        });

        return response()->json(['payments' => $formattedRepayments]);
    }
}
