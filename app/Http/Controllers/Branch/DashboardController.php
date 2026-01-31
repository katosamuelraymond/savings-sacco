<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User, Loan, Saving, Meeting, Branch};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $branchId = Auth::user()->branch_id;

        // ========== BRANCH OVERVIEW ==========
        $branch = Branch::with(['manager', 'secretary'])->find($branchId);

        $totalMembers = User::where('branch_id', $branchId)
            ->where('role', 'member')
            ->where('status', 'active')
            ->count();

        $newMembersThisMonth = User::where('branch_id', $branchId)
            ->where('role', 'member')
            ->where('status', 'active')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // ========== FINANCIAL OVERVIEW ==========
        $branchSavings = Saving::whereHas('user', function($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            })
            ->where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->sum('amount');

        $branchWithdrawals = Saving::whereHas('user', function($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            })
            ->where('status', 'verified')
            ->where('transaction_type', 'withdrawal')
            ->sum('amount');

        $netSavings = $branchSavings - $branchWithdrawals;

        // ========== LOAN PORTFOLIO ==========
        $activeLoans = Loan::where('branch_id', $branchId)
            ->whereIn('status', ['active', 'disbursed'])
            ->count();

        $totalLoanAmount = Loan::where('branch_id', $branchId)
            ->whereIn('status', ['active', 'disbursed'])
            ->sum('balance');

        $loanRepayments = DB::table('loan_repayments')
            ->join('loans', 'loan_repayments.loan_id', '=', 'loans.id')
            ->where('loans.branch_id', $branchId)
            ->where('loan_repayments.status', 'verified')
            ->sum('loan_repayments.amount');

        // ========== DAILY ACTIVITY ==========
        $today = now()->format('Y-m-d');
        $todayDeposits = Saving::whereHas('user', function($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            })
            ->whereDate('transaction_date', $today)
            ->where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->sum('amount');

        $todayWithdrawals = Saving::whereHas('user', function($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            })
            ->whereDate('transaction_date', $today)
            ->where('status', 'verified')
            ->where('transaction_type', 'withdrawal')
            ->sum('amount');

        $todayTransactions = Saving::whereHas('user', function($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            })
            ->whereDate('transaction_date', $today)
            ->where('status', 'verified')
            ->count();

        // ========== MONTHLY PERFORMANCE ==========
        $monthlyPerformance = Saving::select(
                DB::raw('DATE(transaction_date) as date'),
                DB::raw('SUM(CASE WHEN transaction_type = "deposit" THEN amount ELSE 0 END) as deposits'),
                DB::raw('SUM(CASE WHEN transaction_type = "withdrawal" THEN amount ELSE 0 END) as withdrawals'),
                DB::raw('COUNT(*) as transaction_count')
            )
            ->whereHas('user', function($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            })
            ->where('status', 'verified')
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Format for chart
        $performanceDates = [];
        $performanceDeposits = [];
        $performanceWithdrawals = [];
        foreach ($monthlyPerformance as $performance) {
            $performanceDates[] = date('d M', strtotime($performance->date));
            $performanceDeposits[] = $performance->deposits;
            $performanceWithdrawals[] = $performance->withdrawals;
        }

        // ========== PENDING APPROVALS ==========
        $pendingLoans = Loan::with(['member'])
            ->where('branch_id', $branchId)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $pendingWithdrawals = Saving::with(['user'])
            ->whereHas('user', function($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            })
            ->where('status', 'pending')
            ->where('transaction_type', 'withdrawal')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // ========== UPCOMING MEETINGS ==========
        $upcomingMeetings = Meeting::where('branch_id', $branchId)
            ->where('meeting_date', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('meeting_date', 'asc')
            ->limit(5)
            ->get();

        // ========== TOP PERFORMING MEMBERS ==========
        $topMembers = User::where('branch_id', $branchId)
            ->where('role', 'member')
            ->where('status', 'active')
            ->withSum(['savings' => function($query) {
                $query->where('status', 'verified')->where('transaction_type', 'deposit');
            }], 'amount')
            ->orderBy('savings_sum_amount', 'desc')
            ->limit(5)
            ->get();

        // ========== LOAN DEFAULT RISK ==========
        $defaultRiskLoans = Loan::with(['member'])
            ->where('branch_id', $branchId)
            ->whereIn('status', ['active', 'disbursed'])
            ->where('next_payment_date', '<', now()->subDays(30))
            ->where('balance', '>', 0)
            ->orderBy('next_payment_date', 'asc')
            ->limit(5)
            ->get();

        // ========== STAFF PERFORMANCE ==========
        $staffMembers = User::where('branch_id', $branchId)
            ->whereIn('role', ['branch_secretary', 'branch_treasurer', 'mobile_treasurer'])
            ->where('status', 'active')
            ->withCount(['recordedTransactions' => function($query) {
                $query->where('status', 'verified')
                      ->whereDate('created_at', now()->subMonth());
            }])
            ->get();

        return view('branch.dashboard.index', compact(
            'branch',
            'totalMembers',
            'newMembersThisMonth',
            'branchSavings',
            'branchWithdrawals',
            'netSavings',
            'activeLoans',
            'totalLoanAmount',
            'loanRepayments',
            'todayDeposits',
            'todayWithdrawals',
            'todayTransactions',
            'performanceDates',
            'performanceDeposits',
            'performanceWithdrawals',
            'pendingLoans',
            'pendingWithdrawals',
            'upcomingMeetings',
            'topMembers',
            'defaultRiskLoans',
            'staffMembers'
        ));
    }
}
