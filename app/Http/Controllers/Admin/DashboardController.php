<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User, Loan, Saving, Branch};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ========== SYSTEM OVERVIEW ==========
        $pendingApprovals = User::where('status', 'pending')->count();
        $activeMembers = User::where('role', 'member')->where('status', 'active')->count();
        $totalStaff = User::whereIn('role', ['branch_manager', 'branch_secretary', 'branch_treasurer', 'mobile_treasurer'])->where('status', 'active')->count();
        $activeBranches = Branch::where('status', 'active')->count();

        // ========== FINANCIAL SNAPSHOT ==========
        $totalDeposits = Saving::where('status', 'verified')->where('transaction_type', 'deposit')->sum('amount');
        $totalWithdrawals = Saving::where('status', 'verified')->where('transaction_type', 'withdrawal')->sum('amount');
        $netSavings = $totalDeposits - $totalWithdrawals;

        $activeLoans = Loan::whereIn('status', ['active', 'disbursed'])->count();
        $loanPortfolioValue = Loan::whereIn('status', ['active', 'disbursed'])->sum('balance');
        $loanApplicationsPending = Loan::where('status', 'pending')->count();

        // ========== DAILY TRANSACTIONS ==========
        $today = now()->format('Y-m-d');
        $todayDeposits = Saving::whereDate('transaction_date', $today)
            ->where('status', 'verified')
            ->where('transaction_type', 'deposit')
            ->sum('amount');

        $todayWithdrawals = Saving::whereDate('transaction_date', $today)
            ->where('status', 'verified')
            ->where('transaction_type', 'withdrawal')
            ->sum('amount');

        // ========== RECENT USER REGISTRATIONS ==========
        $recentRegistrations = User::where('role', 'member')
            ->with('branch')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // ========== PENDING LOAN APPLICATIONS ==========
        $pendingLoans = Loan::with(['member', 'branch'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // ========== TRANSACTION SUMMARY (Last 7 days) ==========
        $weeklyTransactions = Saving::select(
                DB::raw('DATE(transaction_date) as date'),
                DB::raw('SUM(CASE WHEN transaction_type = "deposit" THEN amount ELSE 0 END) as deposits'),
                DB::raw('SUM(CASE WHEN transaction_type = "withdrawal" THEN amount ELSE 0 END) as withdrawals')
            )
            ->where('status', 'verified')
            ->where('transaction_date', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Format for chart
        $dates = [];
        $depositData = [];
        $withdrawalData = [];
        foreach ($weeklyTransactions as $transaction) {
            $dates[] = date('M d', strtotime($transaction->date));
            $depositData[] = $transaction->deposits;
            $withdrawalData[] = $transaction->withdrawals;
        }

        // ========== MEMBER ACTIVITY ==========
        $activeMembersCount = User::where('role', 'member')
            ->where('status', 'active')
            ->whereHas('savings', function($query) {
                $query->where('transaction_date', '>=', now()->subMonth());
            })
            ->count();

        $inactiveMembersCount = User::where('role', 'member')
            ->where('status', 'active')
            ->whereDoesntHave('savings', function($query) {
                $query->where('transaction_date', '>=', now()->subMonth());
            })
            ->count();

        // ========== BRANCH ACTIVITY ==========
        $branchActivity = Branch::withCount(['members' => function($query) {
                $query->where('status', 'active');
            }])
            ->with(['manager'])
            ->where('status', 'active')
            ->orderBy('created_at', 'asc')
            ->get();

        // ========== SYSTEM ALERTS ==========
        $systemAlerts = $this->getSystemAlerts();

        return view('admin.dashboard.index', compact(
            'pendingApprovals',
            'activeMembers',
            'totalStaff',
            'activeBranches',
            'totalDeposits',
            'totalWithdrawals',
            'netSavings',
            'activeLoans',
            'loanPortfolioValue',
            'loanApplicationsPending',
            'todayDeposits',
            'todayWithdrawals',
            'recentRegistrations',
            'pendingLoans',
            'dates',
            'depositData',
            'withdrawalData',
            'activeMembersCount',
            'inactiveMembersCount',
            'branchActivity',
            'systemAlerts'
        ));
    }

    private function getSystemAlerts()
    {
        $alerts = [];

        // Check for pending approvals
        $pendingUsers = User::where('status', 'pending')->count();
        if ($pendingUsers > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "{$pendingUsers} user(s) pending approval",
                'link' => route('admin.users.pending')
            ];
        }

        // Check for pending loans
        $pendingLoans = Loan::where('status', 'pending')->count();
        if ($pendingLoans > 0) {
            $alerts[] = [
                'type' => 'info',
                'message' => "{$pendingLoans} loan application(s) pending review",
                'link' => route('admin.loans.pending')
            ];
        }

        // Check for inactive branches
        $inactiveBranches = Branch::where('status', 'inactive')->count();
        if ($inactiveBranches > 0) {
            $alerts[] = [
                'type' => 'danger',
                'message' => "{$inactiveBranches} branch(es) are inactive",
                'link' => route('admin.branches.index')
            ];
        }

        return $alerts;
    }
}
