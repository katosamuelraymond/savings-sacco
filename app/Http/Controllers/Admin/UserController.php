<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display all users
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Apply filters
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('member_number', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Display pending member registrations
     */
    public function pending()
    {
        $pendingUsers = User::where('status', 'pending')
            ->where('role', 'member')
            ->latest()
            ->get();

        return view('admin.users.pending', compact('pendingUsers'));
    }

    /**
     * Approve a member registration
     */
    public function approve(Request $request, User $user)
    {
        $request->validate([
            'approval_notes' => 'nullable|string|max:500'
        ]);

        $user->approve(auth()->id(), $request->approval_notes);

        return redirect()->route('admin.users.pending')
            ->with('success', 'User approved successfully.');
    }

    /**
     * Reject a member registration
     */
    public function reject(Request $request, User $user)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $user->reject(auth()->id(), $request->rejection_reason);

        return redirect()->route('admin.users.pending')
            ->with('success', 'User rejected successfully.');
    }

    /**
     * Suspend a user
     */
    public function suspend(Request $request, User $user)
    {
        $request->validate([
            'suspension_reason' => 'required|string|max:500'
        ]);

        $user->suspend($request->suspension_reason);

        return back()->with('success', 'User suspended successfully.');
    }

    /**
     * Activate a user
     */
    public function activate(User $user)
    {
        $user->activate();

        return back()->with('success', 'User activated successfully.');
    }

    /**
     * Show user details
     */
    public function show(User $user)
    {
        $user->load([
            'savings' => function ($query) {
                $query->latest()->take(10);
            },
            'loans' => function ($query) {
                $query->with('loanProduct')->latest()->take(5);
            },
            'loanApplications' => function ($query) {
                $query->with('loanProduct')->latest()->take(5);
            },
            'savingsBalance',
            'approver'
        ]);

        // Calculate statistics
        $stats = [
            'total_savings' => $user->getTotalSavings(),
            'total_withdrawals' => $user->getTotalWithdrawals(),
            'net_savings' => $user->getNetSavingsBalance(),
            'total_loans' => $user->loans()->count(),
            'active_loans' => $user->activeLoans()->count(),
            'total_loan_amount' => $user->loans()->sum('principal_amount'),
            'total_repaid' => $user->loans()->withSum('repayments', 'paid_amount')->get()->sum('repayments_sum_paid_amount'),
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    /**
     * Create staff user form
     */
    public function createStaff()
    {
        return view('admin.users.create-staff');
    }

    /**
     * Store new staff user
     */
    public function storeStaff(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|unique:users,phone',
            'role' => 'required|in:admin,treasurer,secretary',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Staff user created successfully.');
    }
}
