<?php

namespace App\Http\Controllers\Treasurer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Saving;
use App\Models\User;
use App\Models\TransactionCategory;
use App\Models\CashDrawer;
use App\Models\CashMovement;
use App\Models\CashReconciliation;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BranchController extends Controller
{
    /**
     * Display branch operations dashboard
     */
    public function index()
    {
        $cashDrawer = CashDrawer::where('assigned_to', auth()->id())
            ->where('status', 'open')
            ->first();

        $todayStats = [
            'deposits' => Saving::whereDate('transaction_date', now())
                ->where('source', 'branch')
                ->where('transaction_type', 'deposit')
                ->sum('amount'),
            'withdrawals' => Saving::whereDate('transaction_date', now())
                ->where('source', 'branch')
                ->where('transaction_type', 'withdrawal')
                ->sum('amount'),
            'transactions' => Saving::whereDate('transaction_date', now())
                ->where('source', 'branch')
                ->count(),
        ];

        $recentTransactions = Saving::with('user')
            ->where('source', 'branch')
            ->latest()
            ->take(10)
            ->get();

        // Remove this line - we don't need to load all members
        // $members = User::where('role', 'member')->where('status', 'approved')->orderBy('first_name')->get();

        $categories = TransactionCategory::active()
            ->orderBy('name')
            ->get();

        return view('treasurer.branch.dashboard', compact(
            'cashDrawer', 'todayStats', 'recentTransactions',
            'categories'  // Removed $members
        ));
    }

    /**
     * Process branch transaction
     */
      /**
 * Process branch transaction
 */
public function processTransaction(Request $request)
{
    $validator = Validator::make($request->all(), [
        'member_id' => 'required|exists:users,id',
        'transaction_type' => 'required|in:deposit,withdrawal',
        'amount' => 'required|numeric|min:1000',
        'payment_method' => 'required|in:cash,bank_transfer,mobile_money',
        'category_id' => 'nullable|exists:transaction_categories,id',
        'description' => 'nullable|string|max:500',
        'received_by' => 'required|string|max:255',
        'witness_name' => 'required|string|max:255',
        'identity_verified' => 'required|boolean',
        'payment_reference' => 'nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        DB::beginTransaction();

        // Get current cash drawer
        $cashDrawer = CashDrawer::where('assigned_to', auth()->id())
            ->where('status', 'open')
            ->first();

        if (!$cashDrawer) {
            throw new \Exception('No cash drawer is open. Please open a cash drawer first.');
        }

        // Get member for validation
        $member = User::find($request->member_id);

        // Check drawer balance for cash withdrawals
        if ($request->payment_method === 'cash' && $request->transaction_type === 'withdrawal') {
            if ($cashDrawer->current_balance < $request->amount) {
                throw new \Exception('Insufficient cash in drawer. Available: UGX ' .
                    number_format($cashDrawer->current_balance, 0));
            }

            // Also check member balance
            if ($member->savings_balance < $request->amount) {
                throw new \Exception('Member has insufficient balance. Available: UGX ' .
                    number_format($member->savings_balance, 0));
            }
        }

        // Process the transaction
        $transaction = Saving::createBranchTransaction($request->all());

        // Update member balance
        if ($request->transaction_type === 'deposit') {
            $member->increment('savings_balance', $request->amount);
        } else {
            $member->decrement('savings_balance', $request->amount);
        }

        // Record cash movement - FIX: Add treasurer_id
        if ($request->payment_method === 'cash') {
            if ($request->transaction_type === 'deposit') {
                $cashDrawer->recordMovement(
                    $request->amount,
                    'in',
                    $transaction->reference_number,
                    "Deposit from {$member->first_name} {$member->last_name}",
                    auth()->id() // Add treasurer_id
                );
            } elseif ($request->transaction_type === 'withdrawal') {
                $cashDrawer->recordMovement(
                    $request->amount,
                    'out',
                    $transaction->reference_number,
                    "Withdrawal to {$member->first_name} {$member->last_name}",
                    auth()->id() // Add treasurer_id
                );
            }
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Transaction processed successfully',
            'transaction' => $transaction,
            'receipt_number' => $transaction->reference_number,
            'new_balance' => $member->fresh()->savings_balance,
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], 422);
    }
}

    /**
     * AJAX member search for Select2
     */
  public function searchMembers(Request $request)
{
    try {
        $search = $request->get('search', '');

        Log::info('Search members request', ['search' => $search]);

        $members = User::where('role', 'member')
            ->where('status', 'approved')
            ->where(function($query) use ($search) {
                $query->where('member_number', 'LIKE', "%{$search}%")
                    ->orWhere('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('id_number', 'LIKE', "%{$search}%") // Changed from national_id to id_number
                    ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'LIKE', "%{$search}%");
            })
            ->orderBy('first_name')
            ->limit(20)
            ->get(['id', 'member_number', 'first_name', 'last_name', 'phone', 'savings_balance', 'id_number']); // Changed from national_id to id_number

        Log::info('Search results', ['count' => $members->count()]);

        return response()->json($members);

    } catch (\Exception $e) {
        Log::error('Search members error: ' . $e->getMessage());
        return response()->json([
            'error' => 'Server error: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Member lookup for branch operations (legacy - keep for compatibility)
     */
    public function memberLookup(Request $request)
    {
        $search = $request->get('q', '');

        $members = User::where('role', 'member')
            ->where('status', 'approved')
            ->where(function($query) use ($search) {
                $query->where('member_number', 'LIKE', "%{$search}%")
                    ->orWhere('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('national_id', 'LIKE', "%{$search}%");
            })
            ->select(['id', 'member_number', 'first_name', 'last_name', 'phone', 'savings_balance', 'national_id'])
            ->orderBy('first_name')
            ->limit(20)
            ->get()
            ->map(function($member) {
                return [
                    'id' => $member->id,
                    'text' => "{$member->member_number} - {$member->first_name} {$member->last_name} - Balance: UGX " .
                              number_format($member->savings_balance, 0),
                    'balance' => $member->savings_balance,
                    'phone' => $member->phone,
                    'national_id' => $member->national_id,
                    'first_name' => $member->first_name,
                    'last_name' => $member->last_name,
                ];
            });

        return response()->json($members);
    }

    /**
     * Print receipt
     */
    public function printReceipt($reference)
    {
        $transaction = Saving::with(['user', 'category'])
            ->where('reference_number', $reference)
            ->where('source', 'branch')
            ->firstOrFail();

        $cashDrawer = CashDrawer::where('assigned_to', auth()->id())
            ->where('status', 'open')
            ->first();

        return view('treasurer.branch.receipt', compact('transaction', 'cashDrawer'));
    }

    /**
     * Quick deposit form
     */
     public function quickDeposit()
    {
        $cashDrawer = CashDrawer::where('assigned_to', auth()->id())
            ->where('status', 'open')
            ->first();

        $todayStats = [
            'deposits' => Saving::whereDate('transaction_date', now())
                ->where('source', 'branch')
                ->where('transaction_type', 'deposit')
                ->sum('amount'),
            'withdrawals' => Saving::whereDate('transaction_date', now())
                ->where('source', 'branch')
                ->where('transaction_type', 'withdrawal')
                ->sum('amount'),
            'transactions' => Saving::whereDate('transaction_date', now())
                ->where('source', 'branch')
                ->count(),
        ];

        $recentTransactions = Saving::with('user')
            ->where('source', 'branch')
            ->latest()
            ->take(10)
            ->get();

        $categories = TransactionCategory::active()
            ->orderBy('name')
            ->get();

        return view('treasurer.branch.quick-deposit', compact(
            'cashDrawer', 'todayStats', 'recentTransactions',
            'categories'
        ));
    }
    /**
     * Quick withdrawal form
     */
    public function quickWithdrawal()
    {
        $cashDrawer = CashDrawer::where('assigned_to', auth()->id())
            ->where('status', 'open')
            ->first();

        $todayStats = [
            'deposits' => Saving::whereDate('transaction_date', now())
                ->where('source', 'branch')
                ->where('transaction_type', 'deposit')
                ->sum('amount'),
            'withdrawals' => Saving::whereDate('transaction_date', now())
                ->where('source', 'branch')
                ->where('transaction_type', 'withdrawal')
                ->sum('amount'),
            'transactions' => Saving::whereDate('transaction_date', now())
                ->where('source', 'branch')
                ->count(),
        ];

        $recentTransactions = Saving::with('user')
            ->where('source', 'branch')
            ->latest()
            ->take(10)
            ->get();

        // Don't load all members - use AJAX search instead
        // $members = User::where('role', 'member')->where('status', 'approved')->orderBy('first_name')->get();

        $categories = TransactionCategory::active()
            ->orderBy('name')
            ->get();

        return view('treasurer.branch.quick-withdrawal', compact(
            'cashDrawer', 'todayStats', 'recentTransactions',
            'categories'  // Removed $members
        ));
    }

    /**
     * Open cash drawer
     */
    public function openDrawer(Request $request)
    {
        $request->validate([
            'drawer_number' => 'required|string|max:50',
            'opening_balance' => 'required|numeric|min:0',
        ]);

        try {
            // Check if user already has an open drawer
            $existingDrawer = CashDrawer::where('assigned_to', auth()->id())
                ->where('status', 'open')
                ->first();

            if ($existingDrawer) {
                return redirect()->route('treasurer.branch.dashboard')
                    ->with('error', 'You already have an open cash drawer. Please close it first.');
            }

            $drawer = CashDrawer::firstOrCreate(
                ['drawer_number' => $request->drawer_number],
                [
                    'drawer_name' => $request->drawer_number,
                    'assigned_to' => auth()->id(),
                    'opening_balance' => $request->opening_balance,
                    'current_balance' => $request->opening_balance,
                    'status' => 'open',
                    'opened_at' => now(),
                    'opened_by' => auth()->id(),
                ]
            );

            // If drawer already exists but is closed, update it
            if ($drawer->status === 'closed' || $drawer->status === 'locked') {
                $drawer->update([
                    'assigned_to' => auth()->id(),
                    'opening_balance' => $request->opening_balance,
                    'current_balance' => $request->opening_balance,
                    'status' => 'open',
                    'opened_at' => now(),
                    'opened_by' => auth()->id(),
                    'closed_at' => null,
                    'closed_by' => null,
                ]);
            }

            return redirect()->route('treasurer.branch.dashboard')
                ->with('success', 'Cash drawer opened successfully. Opening balance: UGX ' . number_format($request->opening_balance, 0));

        } catch (\Exception $e) {
            return redirect()->route('treasurer.branch.dashboard')
                ->with('error', 'Failed to open cash drawer: ' . $e->getMessage());
        }
    }

    /**
     * Close cash drawer
     */
    public function closeDrawer(Request $request)
    {
        $request->validate([
            'closing_balance' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $drawer = CashDrawer::where('assigned_to', auth()->id())
                ->where('status', 'open')
                ->firstOrFail();

            // Calculate expected balance
            $expectedBalance = $drawer->getExpectedBalance();
            $variance = $request->closing_balance - $expectedBalance;

            // Close the drawer
            $drawer->closeDrawer(auth()->id(), $request->closing_balance);

            // Create reconciliation record if model exists
            if (class_exists('App\Models\CashReconciliation')) {
                CashReconciliation::create([
                    'cash_drawer_id' => $drawer->id,
                    'reconciliation_date' => now(),
                    'opening_balance' => $drawer->opening_balance,
                    'closing_balance' => $request->closing_balance,
                    'expected_balance' => $expectedBalance,
                    'variance' => $variance,
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                    'status' => $variance == 0 ? 'verified' : 'adjusted',
                    'notes' => $request->notes,
                ]);
            }

            DB::commit();

            $message = 'Cash drawer closed and reconciled successfully.';
            if ($variance != 0) {
                $message .= ' Variance: UGX ' . number_format($variance, 0) . ($variance > 0 ? ' (Over)' : ' (Short)');
            }

            return redirect()->route('treasurer.branch.dashboard')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('treasurer.branch.dashboard')
                ->with('error', 'Failed to close cash drawer: ' . $e->getMessage());
        }
    }

    /**
     * Get member details for quick forms
     */
    public function getMemberDetails($id)
{
    try {
        $member = User::where('id', $id)
            ->where('role', 'member')
            ->where('status', 'approved')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'member' => [
                'id' => $member->id,
                'member_number' => $member->member_number,
                'first_name' => $member->first_name,
                'last_name' => $member->last_name,
                'phone' => $member->phone,
                'id_number' => $member->id_number, // Changed from national_id to id_number
                'national_id' => $member->id_number, // Keep both for backward compatibility
                'savings_balance' => $member->savings_balance,
                'share_balance' => $member->share_balance,
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Member not found'
        ], 404);
    }
}

}
