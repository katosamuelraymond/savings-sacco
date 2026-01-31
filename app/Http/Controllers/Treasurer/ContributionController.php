<?php

namespace App\Http\Controllers\Treasurer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Saving;
use App\Models\User;
use App\Models\TransactionCategory;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ContributionController extends Controller
{
    /**
     * Display pending savings for verification
     */
    public function verifyIndex(Request $request)
    {
        $query = Saving::with(['user', 'verifiedBy'])
            ->where('status', 'pending')
            ->latest();

        // Apply filters
        if ($request->has('type') && in_array($request->type, ['deposit', 'withdrawal'])) {
            $query->where('transaction_type', $request->type);
        }

        if ($request->has('date_from')) {
            $query->where('transaction_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('transaction_date', '<=', $request->date_to);
        }

        if ($request->has('source')) {
            $query->where('source', $request->source);
        }

        $pendingSavings = $query->paginate(20);

        // Summary statistics
        $pendingDeposits = Saving::where('status', 'pending')
            ->where('transaction_type', 'deposit')
            ->sum('amount');

        $pendingWithdrawals = Saving::where('status', 'pending')
            ->where('transaction_type', 'withdrawal')
            ->sum('amount');

        $totalPending = $pendingDeposits + $pendingWithdrawals;

        return view('treasurer.contributions.verify', compact(
            'pendingSavings',
            'pendingDeposits',
            'pendingWithdrawals',
            'totalPending'
        ));
    }

    /**
     * Verify a savings transaction
     */
    public function verify(Saving $saving, Request $request)
    {
        $request->validate([
            'action' => 'required|in:verify,reject',
            'rejection_reason' => 'required_if:action,reject|nullable|string|max:500',
            'verification_notes' => 'nullable|string|max:500',
            // For withdrawals, verify payment method
            'actual_payment_method' => 'required_if:action,verify|in:cash,bank_transfer,mobile_money',
            'payment_reference' => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();

        try {
            if ($request->action === 'verify') {

                // === ENHANCED WITHDRAWAL VERIFICATION ===
                if ($saving->transaction_type === 'withdrawal') {

                    // 1. Check if member has sufficient balance (considering pending withdrawals)
                    $pendingWithdrawals = Saving::where('user_id', $saving->user_id)
                        ->where('status', 'pending')
                        ->where('transaction_type', 'withdrawal')
                        ->where('id', '!=', $saving->id)
                        ->sum('amount');

                    $availableBalance = $saving->user->savings_balance - $pendingWithdrawals;

                    if ($saving->amount > $availableBalance) {
                        throw new \Exception('Insufficient balance. Available: UGX ' . number_format($availableBalance, 0));
                    }

                    // 2. Check withdrawal limits (if any)
                    $dailyWithdrawal = Saving::where('user_id', $saving->user_id)
                        ->where('transaction_type', 'withdrawal')
                        ->where('status', 'verified')
                        ->whereDate('verified_at', today())
                        ->sum('amount');

                    $dailyLimit = 5000000; // UGX 5,000,000 daily limit

                    if (($dailyWithdrawal + $saving->amount) > $dailyLimit) {
                        throw new \Exception('Daily withdrawal limit exceeded. Today: UGX ' .
                            number_format($dailyWithdrawal, 0) . ' | Limit: UGX ' . number_format($dailyLimit, 0));
                    }

                    // 3. Update payment method if changed during verification
                    if ($request->actual_payment_method != $saving->payment_method) {
                        $saving->payment_method = $request->actual_payment_method;
                    }

                    // 4. Record payment reference if provided
                    if ($request->filled('payment_reference')) {
                        $saving->payment_reference = $request->payment_reference;
                    }
                }

                // Mark as verified
                $saving->markAsVerified(
                    auth()->id(),
                    $request->verification_notes ?? null
                );

                // Send SMS notification to member
                $this->sendTransactionNotification($saving, 'verified');

                $message = 'Transaction verified successfully.';

            } else {
                // Reject transaction
                $saving->markAsRejected(
                    $request->rejection_reason,
                    auth()->id()
                );

                // Send SMS notification to member
                $this->sendTransactionNotification($saving, 'rejected');

                $message = 'Transaction rejected successfully.';
            }

            DB::commit();

            return redirect()->route('treasurer.savings.verify')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to process transaction: ' . $e->getMessage());
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * BRANCH OPERATIONS: Quick Transaction Dashboard
     */
    public function branchDashboard()
    {
        $today = now()->toDateString();

        $todayStats = [
            'deposits' => Saving::whereDate('transaction_date', $today)
                ->where('transaction_type', 'deposit')
                ->where('status', 'verified')
                ->sum('amount'),

            'withdrawals' => Saving::whereDate('transaction_date', $today)
                ->where('transaction_type', 'withdrawal')
                ->where('status', 'verified')
                ->sum('amount'),

            'transactions' => Saving::whereDate('transaction_date', $today)
                ->where('status', 'verified')
                ->count(),

            'pending' => Saving::where('status', 'pending')->count(),
        ];

        // Recent branch transactions (last 10)
        $recentTransactions = Saving::with('user')
            ->where('source', 'branch')
            ->latest()
            ->take(10)
            ->get();

        return view('treasurer.branch.dashboard', compact('todayStats', 'recentTransactions'));
    }

    /**
     * BRANCH OPERATIONS: Process in-person transaction
     */
    public function processInPerson(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:users,id',
            'transaction_type' => 'required|in:deposit,withdrawal',
            'amount' => 'required|numeric|min:1000',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money',
            'category_id' => 'nullable|exists:transaction_categories,id',
            'description' => 'nullable|string|max:500',
            'received_by' => 'required|string|max:255', // Treasurer name
            'witness_name' => 'required|string|max:255', // For dual control
            'member_signature' => 'nullable|string', // Base64 signature
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $user = User::findOrFail($validated['member_id']);

        DB::beginTransaction();

        try {
            // === WITHDRAWAL CHECKS ===
            if ($validated['transaction_type'] === 'withdrawal') {
                // Check available balance
                if ($validated['amount'] > $user->savings_balance) {
                    throw new \Exception('Insufficient balance. Available: UGX ' .
                        number_format($user->savings_balance, 0));
                }

                // Check daily limits
                $dailyWithdrawal = Saving::where('user_id', $user->id)
                    ->where('transaction_type', 'withdrawal')
                    ->where('status', 'verified')
                    ->whereDate('verified_at', today())
                    ->sum('amount');

                $dailyLimit = 5000000;

                if (($dailyWithdrawal + $validated['amount']) > $dailyLimit) {
                    throw new \Exception('Daily withdrawal limit exceeded. Today: UGX ' .
                        number_format($dailyWithdrawal, 0) . ' | Limit: UGX ' . number_format($dailyLimit, 0));
                }

                // Verify member identity (in real system, check ID)
                if (!$request->has('identity_verified') || $request->identity_verified != '1') {
                    throw new \Exception('Member identity must be verified before withdrawal.');
                }
            }

            // Generate reference number
            $prefix = $validated['transaction_type'] === 'deposit' ? 'BDEP-' : 'BWDL-';
            $reference = $prefix . date('Ymd') . '-' . strtoupper(uniqid());

            // Create transaction
            $saving = Saving::create([
                'user_id' => $validated['member_id'],
                'category_id' => $validated['category_id'],
                'amount' => $validated['amount'],
                'transaction_type' => $validated['transaction_type'],
                'transaction_date' => now(),
                'payment_method' => $validated['payment_method'],
                'description' => $validated['description'],
                'reference_number' => $reference,
                'received_by' => $validated['received_by'],
                'witness_name' => $validated['witness_name'],
                'member_signature' => $validated['member_signature'],
                'source' => 'branch', // Mark as branch transaction
                'status' => 'verified', // Auto-verified for branch transactions
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'verification_notes' => 'Processed at branch with member present',
            ]);

            // Handle attachments (receipts, ID copies, etc.)
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('transaction-attachments/' . $saving->id, 'public');
                    $saving->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'file_type' => $file->getMimeType(),
                    ]);
                }
            }

            // Update user balance
            if ($validated['transaction_type'] === 'deposit') {
                $user->increment('savings_balance', $validated['amount']);
                $user->update(['last_contribution_date' => now()]);
            } else {
                $user->decrement('savings_balance', $validated['amount']);
            }

            // Log the cash movement if cash transaction
            if ($validated['payment_method'] === 'cash') {
                $this->logCashMovement(
                    $validated['transaction_type'],
                    $validated['amount'],
                    $reference,
                    $user->id
                );
            }

            DB::commit();

            // Generate receipt
            $receiptData = [
                'transaction' => $saving,
                'member' => $user,
                'treasurer' => auth()->user()->name,
                'timestamp' => now(),
            ];

            // Send SMS receipt to member
            $this->sendReceiptSMS($saving, $user);

            return response()->json([
                'success' => true,
                'message' => 'Transaction processed successfully',
                'receipt_number' => $reference,
                'receipt_data' => $receiptData,
                'new_balance' => $user->savings_balance,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Branch transaction failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * BRANCH OPERATIONS: Member Lookup for in-person service
     */
    public function memberLookup(Request $request)
    {
        $search = $request->get('search', '');

        $members = User::where('role', 'member')
            ->where('status', 'approved')
            ->where(function($query) use ($search) {
                $query->where('member_number', 'LIKE', "%{$search}%")
                    ->orWhere('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('national_id', 'LIKE', "%{$search}%");
            })
            ->select(['id', 'member_number', 'first_name', 'last_name',
                     'phone', 'savings_balance', 'last_contribution_date'])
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
                ];
            });

        return response()->json($members);
    }

    /**
     * BRANCH OPERATIONS: Print receipt
     */
    public function printReceipt($reference)
    {
        $transaction = Saving::with(['user', 'category'])
            ->where('reference_number', $reference)
            ->firstOrFail();

        return view('treasurer.branch.receipt', compact('transaction'));
    }

    /**
     * BRANCH OPERATIONS: Daily cash reconciliation
     */
    public function cashReconciliation(Request $request)
    {
        $date = $request->get('date', today()->toDateString());

        $cashTransactions = Saving::with('user')
            ->whereDate('transaction_date', $date)
            ->where('payment_method', 'cash')
            ->where('status', 'verified')
            ->get();

        $cashIn = $cashTransactions
            ->where('transaction_type', 'deposit')
            ->sum('amount');

        $cashOut = $cashTransactions
            ->where('transaction_type', 'withdrawal')
            ->sum('amount');

        $expectedCash = $request->get('opening_balance', 0) + $cashIn - $cashOut;

        return view('treasurer.branch.reconciliation', compact(
            'cashTransactions', 'cashIn', 'cashOut', 'expectedCash', 'date'
        ));
    }

    /**
     * Helper: Send transaction notification
     */
    private function sendTransactionNotification(Saving $saving, $status)
    {
        try {
            $user = $saving->user;
            $type = $saving->transaction_type === 'deposit' ? 'Deposit' : 'Withdrawal';

            if ($status === 'verified') {
                $message = "Your {$type} of UGX " . number_format($saving->amount, 0) .
                          " has been approved. Ref: {$saving->reference_number}. New balance: UGX " .
                          number_format($user->savings_balance, 0);
            } else {
                $message = "Your {$type} request of UGX " . number_format($saving->amount, 0) .
                          " has been rejected. Reason: {$saving->rejection_reason}";
            }

            // In real system, integrate with SMS gateway
            // SMS::send($user->phone, $message);

        } catch (\Exception $e) {
            Log::error('Failed to send SMS: ' . $e->getMessage());
        }
    }

    /**
     * Helper: Send receipt via SMS
     */
    private function sendReceiptSMS(Saving $saving, User $user)
    {
        try {
            $type = $saving->transaction_type === 'deposit' ? 'Deposit' : 'Withdrawal';
            $message = "Receipt: {$type} of UGX " . number_format($saving->amount, 0) .
                      ". Ref: {$saving->reference_number}. New balance: UGX " .
                      number_format($user->savings_balance, 0) .
                      ". Thank you for using our branch services.";

            // SMS::send($user->phone, $message);

        } catch (\Exception $e) {
            Log::error('Failed to send receipt SMS: ' . $e->getMessage());
        }
    }

    /**
     * Helper: Log cash movement for audit
     */
    private function logCashMovement($type, $amount, $reference, $memberId)
    {
        // Log cash in/out for daily reconciliation
        // This would go to a separate cash_ledger table
    }

    /**
     * Show form to record manual savings transaction (Updated)
     */
    public function create()
    {
        $users = User::where('role', 'member')
            ->where('status', 'approved')
            ->orderBy('first_name')
            ->get();

        $categories = TransactionCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('treasurer.contributions.record', compact('users', 'categories'));
    }

    /**
     * Store manual savings transaction (Updated)
     */
    public function store(Request $request)
    {
        // This now becomes "back-office manual entry" for corrections
        // For branch transactions, use processInPerson() instead
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'transaction_type' => 'required|in:deposit,withdrawal',
            'amount' => 'required|numeric|min:1000',
            'transaction_date' => 'required|date|before_or_equal:today',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money',
            'category_id' => 'nullable|exists:transaction_categories,id',
            'description' => 'nullable|string|max:500',
            'reference_number' => 'nullable|string|max:100',
            'received_by' => 'required|string|max:255',
            'source' => 'required|in:branch,back_office,correction',
            'verification_notes' => 'required|string|max:500',
        ]);

        $user = User::findOrFail($validated['user_id']);

        // Additional validation for withdrawals
        if ($validated['transaction_type'] === 'withdrawal') {
            $availableBalance = $user->savings_balance;

            if ($validated['amount'] > $availableBalance) {
                return back()->with('error', 'Insufficient balance. Available balance: UGX ' . number_format($availableBalance, 2));
            }
        }

        // Generate reference number if not provided
        if (empty($validated['reference_number'])) {
            $prefix = 'MAN-';
            if ($validated['source'] === 'correction') $prefix = 'COR-';
            if ($validated['source'] === 'back_office') $prefix = 'BO-';
            $validated['reference_number'] = $prefix . strtoupper(uniqid());
        }

        DB::beginTransaction();

        try {
            $saving = Saving::create([
                'user_id' => $validated['user_id'],
                'category_id' => $validated['category_id'],
                'amount' => $validated['amount'],
                'transaction_type' => $validated['transaction_type'],
                'transaction_date' => $validated['transaction_date'],
                'payment_method' => $validated['payment_method'],
                'description' => $validated['description'],
                'reference_number' => $validated['reference_number'],
                'received_by' => $validated['received_by'],
                'source' => $validated['source'],
                'status' => 'verified', // Auto-verified for manual entries
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'verification_notes' => $validated['verification_notes'],
            ]);

            // Update user's savings balance
            if ($validated['transaction_type'] === 'deposit') {
                $user->increment('savings_balance', $validated['amount']);
                $user->update([
                    'last_contribution_date' => $validated['transaction_date'],
                ]);
            } else {
                $user->decrement('savings_balance', $validated['amount']);
            }

            DB::commit();

            return redirect()->route('treasurer.savings.verify')
                ->with('success', 'Manual transaction recorded successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to record transaction: ' . $e->getMessage());
            return back()->with('error', 'Failed to record transaction. Please try again.');
        }
    }

    /**
     * Show bulk upload form
     */
    public function bulkUpload()
    {
        return view('treasurer.contributions.bulk-upload');
    }

    /**
     * Process bulk upload
     */
    public function processBulkUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls',
        ]);

        // TODO: Implement bulk upload logic
        return back()->with('error', 'Bulk upload feature is not yet implemented.');
    }

    /**
     * Delete a savings transaction (admin override)
     */
    public function delete(Saving $saving)
    {
        // Only allow deletion of pending transactions
        // Verified transactions should be reversed, not deleted
        if ($saving->status === 'verified') {
            return back()->with('error', 'Verified transactions cannot be deleted. Please reverse the transaction instead.');
        }

        DB::beginTransaction();

        try {
            $saving->delete();

            DB::commit();

            return redirect()->route('treasurer.savings.verify')
                ->with('success', 'Transaction deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete transaction: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete transaction. Please try again.');
        }
    }

    /**
     * Reverse a verified transaction
     */
    public function reverse(Saving $saving, Request $request)
    {
        $request->validate([
            'reversal_reason' => 'required|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            // Create reversal transaction
            $reversal = Saving::create([
                'user_id' => $saving->user_id,
                'category_id' => $saving->category_id,
                'amount' => $saving->amount,
                'transaction_type' => $saving->transaction_type === 'deposit' ? 'withdrawal' : 'deposit',
                'transaction_date' => now(),
                'payment_method' => $saving->payment_method,
                'description' => 'Reversal: ' . $request->reversal_reason,
                'reference_number' => 'REV-' . $saving->reference_number,
                'received_by' => auth()->user()->name,
                'source' => 'correction',
                'status' => 'verified',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'verification_notes' => 'Reversal of transaction #' . $saving->id,
                'reversed_transaction_id' => $saving->id,
            ]);

            // Reverse the balance effect
            if ($saving->transaction_type === 'deposit') {
                $saving->user->decrement('savings_balance', $saving->amount);
            } else {
                $saving->user->increment('savings_balance', $saving->amount);
            }

            // Mark original as reversed
            $saving->update([
                'status' => 'reversed',
                'reversal_reason' => $request->reversal_reason,
            ]);

            DB::commit();

            return redirect()->route('treasurer.savings.verify')
                ->with('success', 'Transaction reversed successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to reverse transaction: ' . $e->getMessage());
            return back()->with('error', 'Failed to reverse transaction. Please try again.');
        }
    }
}
