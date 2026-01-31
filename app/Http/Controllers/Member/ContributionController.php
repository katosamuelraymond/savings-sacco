<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Saving;
use App\Models\SavingsBalance;
use App\Notifications\SavingsRequestNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ContributionController extends Controller
{
    /**
     * Display a listing of savings/contributions
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = $user->savings()->with('verifiedBy')->latest();

        // Apply filters
        if ($request->has('type') && in_array($request->type, ['deposit', 'withdrawal'])) {
            $query->where('transaction_type', $request->type);
        }

        if ($request->has('status') && in_array($request->status, ['pending', 'verified', 'rejected'])) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from')) {
            $query->where('transaction_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('transaction_date', '<=', $request->date_to);
        }

        $savings = $query->paginate(15);

        // Get summary statistics
        $totalDeposits = $user->savings()
            ->where('transaction_type', 'deposit')
            ->where('status', 'verified')
            ->sum('amount');

        $totalWithdrawals = $user->savings()
            ->where('transaction_type', 'withdrawal')
            ->where('status', 'verified')
            ->sum('amount');

        $pendingRequests = $user->savings()
            ->where('status', 'pending')
            ->count();

        return view('member.savings.index', compact(
            'savings',
            'user',
            'totalDeposits',
            'totalWithdrawals',
            'pendingRequests'
        ));
    }

    /**
     * Show the form for creating a new savings request
     */
    public function create()
    {
        $user = auth()->user();
        return view('member.savings.create', compact('user'));
    }

    /**
     * Store a newly created savings request
     */
    /**
 * Store a newly created savings request
 */
public function store(Request $request)
{
    $validated = $request->validate([
        'transaction_type' => 'required|in:deposit,withdrawal',
        'amount' => 'required|numeric|min:1000',
        'transaction_date' => 'required|date|before_or_equal:today',
        'payment_method' => 'required|in:cash,bank_transfer,mobile_money',
        'description' => 'nullable|string|max:500',
        'reference_number' => 'nullable|string|max:100',
    ]);

    $user = auth()->user();

    // Additional validation for withdrawals
    if ($validated['transaction_type'] === 'withdrawal') {
        $availableBalance = $user->savings_balance;

        if ($validated['amount'] > $availableBalance) {
            return back()->with('error', 'Insufficient balance. Available balance: UGX ' . number_format($availableBalance, 2));
        }

        // Check if there's a pending withdrawal
        $pendingWithdrawal = $user->savings()
            ->where('transaction_type', 'withdrawal')
            ->where('status', 'pending')
            ->exists();

        if ($pendingWithdrawal) {
            return back()->with('error', 'You already have a pending withdrawal request.');
        }
    }

    // Generate reference number if not provided
    if (empty($validated['reference_number'])) {
        $validated['reference_number'] = 'SAV-' . strtoupper(uniqid());
    }

    DB::beginTransaction();

    try {
        $saving = $user->savings()->create([
            'amount' => $validated['amount'],
            'transaction_type' => $validated['transaction_type'],
            'transaction_date' => $validated['transaction_date'],
            'payment_method' => $validated['payment_method'],
            'description' => $validated['description'],
            'reference_number' => $validated['reference_number'],
            'status' => 'pending', // Always pending initially
            'verified_by' => null,
            'verified_at' => null,
        ]);

        // Update user's last contribution date if it's a deposit
        if ($validated['transaction_type'] === 'deposit') {
            $user->update([
                'last_contribution_date' => $validated['transaction_date'],
            ]);
        }

        DB::commit();

        // Notify treasurer about new savings request
        // $treasurer = User::where('role', 'treasurer')->first();
        // if ($treasurer) {
        //     $treasurer->notify(new SavingsRequestNotification($saving));
        // }

        $action = $validated['transaction_type'] === 'deposit' ? 'deposit' : 'withdrawal';

        return redirect()->route('member.savings.index')
            ->with('success', ucfirst($action) . ' request submitted successfully. It will be processed by the treasurer.');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Failed to submit request: ' . $e->getMessage());
        return back()->with('error', 'Failed to submit request. Please try again.');
    }
}

    /**
     * Display savings history
     */
    public function history(Request $request)
    {
        $user = auth()->user();

        $query = $user->savings()->with('verifiedBy')->latest();

        // Apply filters
        if ($request->has('type') && in_array($request->type, ['deposit', 'withdrawal'])) {
            $query->where('transaction_type', $request->type);
        }

        if ($request->has('year')) {
            $query->whereYear('transaction_date', $request->year);
        }

        if ($request->has('month')) {
            $query->whereMonth('transaction_date', $request->month);
        }

        $savings = $query->paginate(20);

        // Get years for filter dropdown
        $years = $user->savings()
            ->selectRaw('YEAR(transaction_date) as year')
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->pluck('year');

        // Get summary by year
        $yearlySummary = [];
        foreach ($years as $year) {
            $deposits = $user->savings()
                ->whereYear('transaction_date', $year)
                ->where('transaction_type', 'deposit')
                ->where('status', 'verified')
                ->sum('amount');

            $withdrawals = $user->savings()
                ->whereYear('transaction_date', $year)
                ->where('transaction_type', 'withdrawal')
                ->where('status', 'verified')
                ->sum('amount');

            $yearlySummary[$year] = [
                'deposits' => $deposits,
                'withdrawals' => $withdrawals,
                'net' => $deposits - $withdrawals,
            ];
        }

        return view('member.savings.history', compact(
            'savings',
            'user',
            'years',
            'yearlySummary'
        ));
    }

    /**
 * Cancel a pending savings request
 */
public function destroy(Saving $saving)
{
    $user = auth()->user();

    // Verify ownership
    if ($saving->user_id !== $user->id) {
        abort(403, 'Unauthorized action.');
    }

    // Only allow cancellation of pending requests
    if ($saving->status !== 'pending') {
        return back()->with('error', 'Only pending requests can be cancelled.');
    }

    DB::beginTransaction();

    try {
        $saving->delete();

        DB::commit();

        return redirect()->route('member.savings.index')
            ->with('success', 'Request cancelled successfully.');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Failed to cancel request. Please try again.');
    }
}

/**
 * Display a single savings record
 */
public function show(Saving $saving)
{
    $user = auth()->user();

    // Verify ownership
    if ($saving->user_id !== $user->id) {
        abort(403, 'Unauthorized action.');
    }

    return view('member.savings.show', compact('saving', 'user'));
}
}
