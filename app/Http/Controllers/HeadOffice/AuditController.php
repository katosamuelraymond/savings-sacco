<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User, Saving, Loan, LoanRepayment, Expense, ActivityLog, Branch};
use Illuminate\Support\Facades\DB;

class AuditController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('head-office.audit.logs', compact('logs'));
    }

    public function activities()
    {
        $activities = ActivityLog::select('type', 'action', DB::raw('COUNT(*) as count'))
            ->groupBy('type', 'action')
            ->orderBy('count', 'desc')
            ->get();

        return view('head-office.audit.activities', compact('activities'));
    }

    public function loginHistory()
    {
        $logins = ActivityLog::where('type', 'login')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('head-office.audit.login-history', compact('logins'));
    }

    public function transactions()
    {
        $transactions = Saving::with(['user', 'branch', 'recordedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('head-office.audit.transactions', compact('transactions'));
    }

    public function userActivity($userId)
    {
        $user = User::findOrFail($userId);
        $activities = ActivityLog::where('user_id', $userId)
            ->orWhere('loggable_id', $userId)
            ->where('loggable_type', User::class)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('head-office.audit.user-activity', compact('user', 'activities'));
    }
}
