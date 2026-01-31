<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use App\Models\Saving;
use App\Models\User;
use App\Models\Branch;
use App\Models\TransactionCategory;
use App\Models\SavingsBalance;
use App\Models\SavingsBufferTransaction;
use App\Models\SavingsInterest;
use App\Models\SavingsInterestRate;
use App\Models\SavingsSetting;
use App\Models\SavingsWithdrawalLimit;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SavingsExport;
use App\Models\Loan;

class SavingsController extends Controller
{
    // ========== EXISTING METHODS (PRESERVED) ==========

    // Display all savings transactions
    public function index(Request $request)
    {
        $query = Saving::with(['user', 'branch', 'category', 'recordedBy', 'verifiedBy'])
            ->latest();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('receipt_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('member_number', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by branch
        if ($request->has('branch_id') && $request->branch_id !== 'all') {
            $query->where('branch_id', $request->branch_id);
        }

        // Filter by transaction type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('transaction_type', $request->type);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->has('payment_method') && $request->payment_method !== 'all') {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by date range
        if ($request->has('date_range')) {
            $dates = explode(' to ', $request->date_range);
            if (count($dates) == 2) {
                $query->whereBetween('transaction_date', [
                    Carbon::parse($dates[0]),
                    Carbon::parse($dates[1])
                ]);
            }
        }

        $transactions = $query->paginate(20);
        $branches = Branch::where('status', 'active')->get();
        $categories = TransactionCategory::where('type', 'savings')->get();

        // Statistics
        $stats = $this->getSavingsStats($request);

        return view('head-office.savings.index', compact(
            'transactions', 'branches', 'categories', 'stats'
        ));
    }

    // Show deposit transactions
    public function deposits(Request $request)
    {
        $query = Saving::with(['user', 'branch', 'category'])
            ->where('transaction_type', 'deposit')
            ->latest();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('member_number', 'like', "%{$search}%");
                  });
            });
        }

        $transactions = $query->paginate(20);
        $branches = Branch::where('status', 'active')->get();

        return view('head-office.savings.deposits', compact('transactions', 'branches'));
    }

    // Show withdrawal transactions
    public function withdrawals(Request $request)
    {
        $query = Saving::with(['user', 'branch', 'category'])
            ->where('transaction_type', 'withdrawal')
            ->latest();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('member_number', 'like', "%{$search}%");
                  });
            });
        }

        $transactions = $query->paginate(20);
        $branches = Branch::where('status', 'active')->get();

        return view('head-office.savings.withdrawals', compact('transactions', 'branches'));
    }

    // Show transaction details
    public function show(Saving $saving)
    {
        $saving->load([
             'user',
        'user.savingsBalance',
        'branch',
        'category',
        'recordedBy',
        'verifiedBy',
        'approvedBy',
        'reversedBy'
        ]);

        return view('head-office.savings.show', compact('saving'));
    }

    // Verify transaction
    public function verify(Saving $saving)
    {
        if ($saving->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Only pending transactions can be verified.');
        }

        try {
            DB::transaction(function () use ($saving) {
                $saving->update([
                    'status' => 'verified',
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                ]);

                // Update savings balance
                $saving->updateSavingsBalance();

                // Log activity
                auth()->user()->logActivity(
                    'savings_verification',
                    'Savings Verified',
                    "Transaction {$saving->reference_number} verified",
                    [
                        'transaction_id' => $saving->id,
                        'user_id' => $saving->user_id,
                        'user_name' => $saving->user->full_name,
                        'amount' => $saving->amount,
                        'type' => $saving->transaction_type,
                        'reference' => $saving->reference_number,
                    ],
                    null,
                    null,
                    $saving
                );
            });

            return redirect()->back()
                ->with('success', 'Transaction verified successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to verify transaction: ' . $e->getMessage());
        }
    }

    // Approve transaction (for withdrawals requiring approval)
    public function approve(Request $request, Saving $saving)
    {
        if (!$saving->requires_approval) {
            return redirect()->back()
                ->with('error', 'This transaction does not require approval.');
        }

        if ($saving->status !== 'verified') {
            return redirect()->back()
                ->with('error', 'Only verified transactions can be approved.');
        }

        $validator = Validator::make($request->all(), [
            'approval_notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::transaction(function () use ($saving, $request) {
                $saving->approve(auth()->id(), $request->approval_notes);

                // Release hold amount
                $balance = $saving->user->savingsBalance()->first();
                if ($balance) {
                    $balance->releaseHold($saving->amount);
                }

                // Log activity
                auth()->user()->logActivity(
                    'savings_approval',
                    'Savings Approved',
                    "Withdrawal of {$saving->amount} approved for {$saving->user->full_name}",
                    [
                        'transaction_id' => $saving->id,
                        'user_id' => $saving->user_id,
                        'user_name' => $saving->user->full_name,
                        'amount' => $saving->amount,
                        'reference' => $saving->reference_number,
                    ],
                    null,
                    null,
                    $saving
                );
            });

            return redirect()->back()
                ->with('success', 'Transaction approved successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to approve transaction: ' . $e->getMessage());
        }
    }

    // Reject transaction
    public function reject(Request $request, Saving $saving)
    {
        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::transaction(function () use ($saving, $request) {
                $saving->update([
                    'status' => 'rejected',
                    'rejection_reason' => $request->rejection_reason,
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                ]);

                // Release hold amount if it's a withdrawal
                if ($saving->isWithdrawal()) {
                    $balance = $saving->user->savingsBalance()->first();
                    if ($balance) {
                        $balance->releaseHold($saving->amount);
                    }
                }

                // Log activity
                auth()->user()->logActivity(
                    'savings_rejection',
                    'Savings Rejected',
                    "Transaction {$saving->reference_number} rejected",
                    [
                        'transaction_id' => $saving->id,
                        'user_id' => $saving->user_id,
                        'user_name' => $saving->user->full_name,
                        'amount' => $saving->amount,
                        'reason' => $request->rejection_reason,
                        'reference' => $saving->reference_number,
                    ],
                    null,
                    null,
                    $saving
                );
            });

            return redirect()->back()
                ->with('success', 'Transaction rejected successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to reject transaction: ' . $e->getMessage());
        }
    }

    // Reverse transaction
    public function reverse(Request $request, Saving $saving)
    {
        if (!$saving->isApproved() && !$saving->isVerified()) {
            return redirect()->back()
                ->with('error', 'Only approved or verified transactions can be reversed.');
        }

        $validator = Validator::make($request->all(), [
            'reversal_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::transaction(function () use ($saving, $request) {
                $saving->update([
                    'status' => 'reversed',
                    'reversal_reason' => $request->reversal_reason,
                    'reversed_by' => auth()->id(),
                    'reversed_at' => now(),
                ]);

                // Reverse the transaction effect on balance
                $balance = $saving->user->savingsBalance()->first();
                if ($balance) {
                    $balance->updateBalance();
                }

                // Log activity
                auth()->user()->logActivity(
                    'savings_reversal',
                    'Savings Reversed',
                    "Transaction {$saving->reference_number} reversed",
                    [
                        'transaction_id' => $saving->id,
                        'user_id' => $saving->user_id,
                        'user_name' => $saving->user->full_name,
                        'amount' => $saving->amount,
                        'reason' => $request->reversal_reason,
                        'reference' => $saving->reference_number,
                    ],
                    null,
                    null,
                    $saving
                );
            });

            return redirect()->back()
                ->with('success', 'Transaction reversed successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to reverse transaction: ' . $e->getMessage());
        }
    }

    // ========== NEW ENHANCED METHODS ==========

    // ========== HEAD OFFICE CREATION CAPABILITY ==========

    /**
     * Show form to create savings transaction
     */
    public function create(Request $request)
    {
        // Get active members
        $members = User::where('role', 'member')
            ->where('status', 'active')
            ->orderBy('first_name')
            ->get();

        // Get active branches
        $branches = Branch::where('status', 'active')
            ->orderBy('name')
            ->get();

        // Get savings categories
       $categories = TransactionCategory::where('is_active', true)
    ->where(function($query) {
        $query->where('sub_type', 'savings_deposit')
              ->orWhere('sub_type', 'savings_withdrawal');
    })
    ->orderBy('name')
    ->get();

        // Get withdrawal purposes for dropdown
        $withdrawalPurposes = [
            'emergency' => 'Emergency',
            'education' => 'Education',
            'medical' => 'Medical',
            'business' => 'Business',
            'personal' => 'Personal',
            'other' => 'Other'
        ];

        // Get payment methods
        $paymentMethods = [
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'mobile_money' => 'Mobile Money',
            'cheque' => 'Cheque'
        ];

        return view('head-office.savings.create', compact(
            'members',
            'branches',
            'categories',
            'withdrawalPurposes',
            'paymentMethods'
        ));
    }

    /**
     * Store new savings transaction
     */
    /**
 * Store new savings transaction
 */
/**
 * Store new savings transaction - Head Office Version

 * Store new savings transaction - Simplified Version
 */
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'user_id' => 'required|exists:users,id',
        'branch_id' => 'required|exists:branches,id',
        'transaction_type' => 'required|in:deposit,withdrawal',
        'amount' => 'required|numeric|min:0.01|max:10000000',
        'transaction_date' => 'required|date',
        'payment_method' => 'required|in:cash,bank_transfer,mobile_money,cheque',
        'category_id' => 'nullable|exists:transaction_categories,id',
        'description' => 'nullable|string|max:500',
        'withdrawal_purpose' => 'nullable',
        'requires_approval' => 'boolean',
        'approval_notes' => 'nullable|string|max:500',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    try {
        DB::beginTransaction();

        // Get user
        $user = User::with('savingsBalance')->findOrFail($request->user_id);
        $currentUser = auth()->user();

        // HEAD OFFICE: Check if current user has Head Office authority
        $isHeadOffice = $currentUser->isHeadOfficeAdmin() ||
                       $currentUser->isHeadOfficeManager() ||
                       $currentUser->isSystemAdmin();

        // Generate reference number
        $referenceNumber = 'SAV-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

        // Get previous balance
        $previousBalance = $user->savingsBalance ? $user->savingsBalance->current_balance : 0;
        $availableBalance = $user->savingsBalance ? $user->savingsBalance->available_balance : 0;

        // Check withdrawal for Head Office
        if ($request->transaction_type === 'withdrawal') {
            // HEAD OFFICE: Skip balance checks
            if (!$isHeadOffice && $request->amount > $availableBalance) {
                return redirect()->back()
                    ->with('error', 'Insufficient available balance. Available: $' . number_format($availableBalance, 2))
                    ->withInput();
            }
        }

        // Create transaction data
        $transactionData = [
            'user_id' => $request->user_id,
            'branch_id' => $request->branch_id,
            'transaction_type' => $request->transaction_type,
            'amount' => $request->amount,
            'transaction_date' => $request->transaction_date,
            'payment_method' => $request->payment_method,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'reference_number' => $referenceNumber,
            'recorded_by' => $currentUser->id,
            'status' => 'verified',
            'verified_by' => $currentUser->id,
            'verified_at' => now(),
        ];

        // For withdrawals
        if ($request->transaction_type === 'withdrawal') {
            $transactionData['withdrawal_purpose'] = $request->withdrawal_purpose;

            // HEAD OFFICE: No approval required, auto-approve
            $transactionData['requires_approval'] = false;
            $transactionData['approved_by'] = $currentUser->id;
            $transactionData['approved_at'] = now();
            $transactionData['approval_notes'] = $isHeadOffice ? 'Auto-approved by Head Office' : 'Approved';
        }

        // Create transaction
        $saving = Saving::create($transactionData);

        // Update savings balance
        $saving->updateSavingsBalance();

        // Get new balance
        $user->refresh();
        $newBalance = $user->savingsBalance ? $user->savingsBalance->current_balance : $previousBalance;

        DB::commit();

        // Success response
        return redirect()->route('head-office.savings.create')
            ->with([
                'success' => 'Savings transaction created successfully!',
                'transaction_id' => $saving->reference_number,
                'transaction_db_id' => $saving->id,
                'amount' => $saving->amount,
                'transaction_type' => $saving->transaction_type,
                'member_name' => $user->full_name,
                'member_number' => $user->member_number,
                'payment_method' => $saving->payment_method,
                'previous_balance' => $previousBalance,
                'new_balance' => $newBalance,
                'is_head_office_transaction' => $isHeadOffice,
            ])
            ->withInput(['user_id' => $user->id]);

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', 'Failed to create transaction: ' . $e->getMessage())
            ->withInput();
    }
}
    /**
     * Show form to edit savings transaction
     */
    public function edit(Saving $saving)
    {
        // Check if transaction can be edited
        if ($saving->isApproved() || $saving->isReversed()) {
            return redirect()->back()
                ->with('error', 'Approved or reversed transactions cannot be edited.');
        }

        $members = User::where('role', 'member')
            ->where('status', 'active')
            ->orderBy('first_name')
            ->get();

        $branches = Branch::where('status', 'active')
            ->orderBy('name')
            ->get();

        $categories = TransactionCategory::where('is_active', true)
    ->where(function($query) {
        $query->where('sub_type', 'savings_deposit')
              ->orWhere('sub_type', 'savings_withdrawal');
    })
    ->orderBy('name')
    ->get();

        $withdrawalPurposes = [
            'emergency' => 'Emergency',
            'education' => 'Education',
            'medical' => 'Medical',
            'business' => 'Business',
            'personal' => 'Personal',
            'other' => 'Other'
        ];

        $paymentMethods = [
            'cash' => 'Cash',
            'bank_transfer' => 'Bank Transfer',
            'mobile_money' => 'Mobile Money',
            'cheque' => 'Cheque'
        ];

        return view('head-office.savings.edit', compact(
            'saving',
            'members',
            'branches',
            'categories',
            'withdrawalPurposes',
            'paymentMethods'
        ));
    }

    /**
     * Update savings transaction
     */
    public function update(Request $request, Saving $saving)
    {
        // Check if transaction can be edited
        if ($saving->isApproved() || $saving->isReversed()) {
            return redirect()->back()
                ->with('error', 'Approved or reversed transactions cannot be edited.');
        }

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:100|max:10000000',
            'transaction_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,mobile_money,cheque',
            'category_id' => 'nullable|exists:transaction_categories,id',
            'description' => 'nullable|string|max:500',
            'receipt_number' => 'nullable|string|max:100|unique:savings,receipt_number,' . $saving->id,
            'withdrawal_purpose' => 'required_if:transaction_type,withdrawal|in:emergency,education,medical,business,personal,other',
            'correction_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Store old data for logging
            $oldData = $saving->toArray();

            // Update transaction
            $saving->update([
                'amount' => $request->amount,
                'transaction_date' => $request->transaction_date,
                'payment_method' => $request->payment_method,
                'category_id' => $request->category_id,
                'description' => $request->description,
                'receipt_number' => $request->receipt_number,
                'withdrawal_purpose' => $saving->isWithdrawal() ? $request->withdrawal_purpose : null,
                'correction_reason' => $request->correction_reason,
                'corrected_by' => auth()->id(),
                'corrected_at' => now(),
            ]);

            // Update savings balance
            $saving->updateSavingsBalance();

            DB::commit();

            // Log activity
            auth()->user()->logActivity(
                'savings_correction',
                'Savings Transaction Corrected',
                "Savings transaction {$saving->reference_number} corrected by Head Office",
                [
                    'transaction_id' => $saving->id,
                    'old_amount' => $oldData['amount'],
                    'new_amount' => $saving->amount,
                    'correction_reason' => $request->correction_reason,
                    'reference' => $saving->reference_number,
                ],
                null,
                null,
                $saving
            );

            return redirect()->route('head-office.savings.show', $saving->id)
                ->with('success', 'Transaction updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to update transaction: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Delete savings transaction
     */
    public function destroy(Request $request, Saving $saving)
    {
        // Check if transaction can be deleted
        if ($saving->isApproved() || $saving->isVerified() || $saving->isReversed()) {
            return redirect()->back()
                ->with('error', 'Only pending transactions can be deleted.');
        }

        $validator = Validator::make($request->all(), [
            'deletion_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Store data for logging
            $transactionData = $saving->toArray();

            // Release hold if it's a withdrawal
            if ($saving->isWithdrawal()) {
                $balance = $saving->user->savingsBalance()->first();
                if ($balance) {
                    $balance->releaseHold($saving->amount);
                }
            }

            // Soft delete
            $saving->update([
                'deletion_reason' => $request->deletion_reason,
                'deleted_by' => auth()->id(),
            ]);
            $saving->delete();

            DB::commit();

            // Log activity
            auth()->user()->logActivity(
                'savings_deletion',
                'Savings Transaction Deleted',
                "Savings transaction {$transactionData['reference_number']} deleted by Head Office",
                [
                    'original_transaction_id' => $saving->id,
                    'amount' => $transactionData['amount'],
                    'transaction_type' => $transactionData['transaction_type'],
                    'user_id' => $transactionData['user_id'],
                    'deletion_reason' => $request->deletion_reason,
                    'reference' => $transactionData['reference_number'],
                ]
            );

            return redirect()->route('head-office.savings.index')
                ->with('success', 'Transaction deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to delete transaction: ' . $e->getMessage());
        }
    }

    // ========== INTEREST MANAGEMENT ==========

    /**
     * Show interest calculation interface
     */
    public function interestCalculation(Request $request)
    {
        // Get current interest rate
        $currentRate = SavingsInterestRate::where('status', 'active')->first();

        // Get recent interest calculations
        $recentCalculations = SavingsInterest::orderBy('calculation_date', 'desc')
            ->take(10)
            ->get();

        // Get savings settings
        $settings = SavingsSetting::first();

        // Get members with savings
        $membersWithSavings = User::where('role', 'member')
            ->whereHas('savingsBalance', function($q) {
                $q->where('current_balance', '>', 0);
            })
            ->count();

        return view('head-office.savings.interest.calculation', compact(
            'currentRate',
            'recentCalculations',
            'settings',
            'membersWithSavings'
        ));
    }

    /**
     * Calculate interest preview
     */
    public function calculateInterestPreview(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'calculation_date' => 'required|date',
            'interest_rate' => 'required|numeric|min:0.1|max:50',
            'calculation_period' => 'required|in:monthly,quarterly,semi_annual,annual',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Calculate interest for all members
            $preview = $this->calculateInterestForPeriod(
                $request->calculation_date,
                $request->interest_rate,
                $request->calculation_period,
                $request->branch_id
            );

            // Store preview in session for posting
            session(['interest_preview' => $preview]);

            return view('head-office.savings.interest.preview', compact('preview'))
                ->with('success', 'Interest calculation preview generated.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to calculate interest: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Post interest to member balances
     */
    public function postInterest(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'confirm_post' => 'required|accepted',
            'posting_date' => 'required|date',
            'batch_reference' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Get preview from session
        $preview = session('interest_preview');
        if (!$preview) {
            return redirect()->route('head-office.savings.interest.calculation')
                ->with('error', 'No interest calculation preview found. Please calculate first.');
        }

        try {
            DB::beginTransaction();

            // Create interest batch
            $interestBatch = SavingsInterest::create([
                'batch_reference' => $request->batch_reference,
                'calculation_date' => $preview['calculation_date'],
                'posting_date' => $request->posting_date,
                'interest_rate' => $preview['interest_rate'],
                'calculation_period' => $preview['calculation_period'],
                'total_members' => $preview['total_members'],
                'total_interest' => $preview['total_interest'],
                'posted_by' => auth()->id(),
                'status' => 'posted',
            ]);

            // Process each member's interest
            foreach ($preview['members'] as $memberData) {
                // Create interest transaction for member
                $interestTransaction = Saving::create([
                    'user_id' => $memberData['user_id'],
                    'branch_id' => $memberData['branch_id'],
                    'transaction_type' => 'deposit',
                    'amount' => $memberData['interest_amount'],
                    'transaction_date' => $request->posting_date,
                    'payment_method' => 'interest',
                    'description' => "Interest for {$preview['calculation_period']} period at {$preview['interest_rate']}%",
                    'reference_number' => 'INT-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT),
                    'recorded_by' => auth()->id(),
                    'recorded_location' => 'head_office',
                    'status' => 'verified',
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                    'interest_batch_id' => $interestBatch->id,
                ]);

                // Update member's savings balance
                $interestTransaction->updateSavingsBalance();
            }

            DB::commit();

            // Clear preview session
            session()->forget('interest_preview');

            // Log activity
            auth()->user()->logActivity(
                'interest_posting',
                'Interest Posted',
                "Interest posted for {$preview['total_members']} members. Total: {$preview['total_interest']}",
                [
                    'batch_id' => $interestBatch->id,
                    'batch_reference' => $interestBatch->batch_reference,
                    'total_members' => $interestBatch->total_members,
                    'total_interest' => $interestBatch->total_interest,
                    'interest_rate' => $interestBatch->interest_rate,
                ],
                null,
                null,
                $interestBatch
            );

            return redirect()->route('head-office.savings.interest.transactions')
                ->with('success', "Interest posted successfully for {$preview['total_members']} members. Total: " . number_format($preview['total_interest']));

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to post interest: ' . $e->getMessage());
        }
    }

    /**
     * View interest transactions
     */
    public function interestTransactions(Request $request)
    {
        $query = SavingsInterest::with(['postedBy'])
            ->orderBy('created_at', 'desc');

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('batch_reference', 'like', "%{$search}%")
                  ->orWhereHas('postedBy', function($q2) use ($search) {
                      $q2->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by date range
        if ($request->has('date_range')) {
            $dates = explode(' to ', $request->date_range);
            if (count($dates) == 2) {
                $query->whereBetween('posting_date', [
                    Carbon::parse($dates[0]),
                    Carbon::parse($dates[1])
                ]);
            }
        }

        $interestBatches = $query->paginate(20);

        return view('head-office.savings.interest.transactions', compact('interestBatches'));
    }

    /**
     * View interest batch details
     */
    public function interestBatchDetails($id)
    {
        $batch = SavingsInterest::with(['postedBy'])->findOrFail($id);

        $transactions = Saving::where('interest_batch_id', $id)
            ->with(['user', 'branch'])
            ->paginate(20);

        return view('head-office.savings.interest.batch-details', compact('batch', 'transactions'));
    }

    /**
     * Reverse interest batch
     */
    public function reverseInterest(Request $request, $id)
    {
        $batch = SavingsInterest::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'reversal_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Update batch status
            $batch->update([
                'status' => 'reversed',
                'reversal_reason' => $request->reversal_reason,
                'reversed_by' => auth()->id(),
                'reversed_at' => now(),
            ]);

            // Reverse all transactions in the batch
            $transactions = Saving::where('interest_batch_id', $id)->get();
            foreach ($transactions as $transaction) {
                // Create reversal transaction
                $reversal = Saving::create([
                    'user_id' => $transaction->user_id,
                    'branch_id' => $transaction->branch_id,
                    'transaction_type' => 'withdrawal',
                    'amount' => $transaction->amount,
                    'transaction_date' => now(),
                    'payment_method' => 'reversal',
                    'description' => "Reversal of interest posted on {$batch->posting_date->format('Y-m-d')}",
                    'reference_number' => 'REV-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT),
                    'recorded_by' => auth()->id(),
                    'recorded_location' => 'head_office',
                    'status' => 'verified',
                    'verified_by' => auth()->id(),
                    'verified_at' => now(),
                    'reversal_of_id' => $transaction->id,
                    'reversal_reason' => $request->reversal_reason,
                ]);

                // Update member's savings balance
                $reversal->updateSavingsBalance();
            }

            DB::commit();

            // Log activity
            auth()->user()->logActivity(
                'interest_reversal',
                'Interest Batch Reversed',
                "Interest batch {$batch->batch_reference} reversed",
                [
                    'batch_id' => $batch->id,
                    'batch_reference' => $batch->batch_reference,
                    'total_transactions' => $transactions->count(),
                    'total_amount' => $batch->total_interest,
                    'reversal_reason' => $request->reversal_reason,
                ],
                null,
                null,
                $batch
            );

            return redirect()->route('head-office.savings.interest.transactions')
                ->with('success', 'Interest batch reversed successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to reverse interest batch: ' . $e->getMessage());
        }
    }

    // ========== BUFFER TRANSACTION MANAGEMENT ==========

    /**
     * Show buffer transactions
     */
    public function bufferTransactions(Request $request)
    {
        $query = SavingsBufferTransaction::with(['loan.member', 'loan.branch', 'user', 'processor'])
            ->latest();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('loan', function($q2) use ($search) {
                    $q2->where('loan_number', 'like', "%{$search}%")
                       ->orWhereHas('member', function($q3) use ($search) {
                           $q3->where('first_name', 'like', "%{$search}%")
                              ->orWhere('last_name', 'like', "%{$search}%")
                              ->orWhere('member_number', 'like', "%{$search}%");
                       });
                })
                ->orWhereHas('user', function($q2) use ($search) {
                    $q2->where('first_name', 'like', "%{$search}%")
                       ->orWhere('last_name', 'like', "%{$search}%");
                });
            });
        }

        // Filter by branch
        if ($request->has('branch_id') && $request->branch_id !== 'all') {
            $query->whereHas('loan', function($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }

        // Filter by transaction type
        if ($request->has('transaction_type') && $request->transaction_type !== 'all') {
            $query->where('transaction_type', $request->transaction_type);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('date_range')) {
            $dates = explode(' to ', $request->date_range);
            if (count($dates) == 2) {
                $query->whereBetween('created_at', [
                    Carbon::parse($dates[0]),
                    Carbon::parse($dates[1])
                ]);
            }
        }

        $transactions = $query->paginate(20);
        $branches = Branch::where('status', 'active')->get();

        // Statistics
        $stats = [
            'total_buffer_used' => SavingsBufferTransaction::sum('amount'),
            'total_transactions' => SavingsBufferTransaction::count(),
            'payment_cover_count' => SavingsBufferTransaction::where('transaction_type', 'payment_cover')->count(),
            'partial_cover_count' => SavingsBufferTransaction::where('transaction_type', 'partial_cover')->count(),
            'unique_members' => SavingsBufferTransaction::distinct('user_id')->count('user_id'),
        ];

        return view('head-office.savings.buffer.transactions', compact('transactions', 'branches', 'stats'));
    }

    /**
     * Create buffer transaction
     */
    public function createBufferTransaction(Request $request)
    {
        // Get members with loans and savings
        $members = User::where('role', 'member')
            ->where('status', 'active')
            ->whereHas('loans', function($q) {
                $q->whereIn('status', ['active', 'disbursed']);
            })
            ->whereHas('savingsBalance', function($q) {
                $q->where('available_balance', '>', 0);
            })
            ->orderBy('first_name')
            ->get();

        // Get active loans
        $loans = Loan::whereIn('status', ['active', 'disbursed'])
            ->where('balance', '>', 0)
            ->with(['member'])
            ->orderBy('loan_number')
            ->get();

        return view('head-office.savings.buffer.create', compact('members', 'loans'));
    }

    /**
     * Store buffer transaction
     */
    public function storeBufferTransaction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'loan_id' => 'required|exists:loans,id',
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:100|max:1000000',
            'transaction_type' => 'required|in:payment_cover,partial_cover',
            'notes' => 'nullable|string|max:500',
            'confirm_action' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Get loan and user
            $loan = Loan::findOrFail($request->loan_id);
            $user = User::findOrFail($request->user_id);

            // Check if user has sufficient savings
            $balance = $user->savingsBalance()->first();
            if (!$balance || $balance->available_balance < $request->amount) {
                return redirect()->back()
                    ->with('error', 'Insufficient available savings balance.')
                    ->withInput();
            }

            // Create buffer transaction
            $bufferTransaction = SavingsBufferTransaction::create([
                'loan_id' => $loan->id,
                'user_id' => $user->id,
                'amount' => $request->amount,
                'transaction_type' => $request->transaction_type,
                'status' => 'completed',
                'notes' => $request->notes,
                'processed_by' => auth()->id(),
            ]);

            // Create savings withdrawal for buffer
            $saving = Saving::create([
                'user_id' => $user->id,
                'branch_id' => $loan->branch_id,
                'transaction_type' => 'withdrawal',
                'amount' => $request->amount,
                'transaction_date' => now(),
                'payment_method' => 'buffer_transfer',
                'description' => "Buffer transaction for loan {$loan->loan_number}: {$request->notes}",
                'reference_number' => 'BUF-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT),
                'recorded_by' => auth()->id(),
                'recorded_location' => 'head_office',
                'status' => 'verified',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'buffer_transaction_id' => $bufferTransaction->id,
                'withdrawal_purpose' => 'loan_payment',
            ]);

            // Update savings balance
            $saving->updateSavingsBalance();

            // Update loan payment
            // (You would integrate with your loan repayment system here)

            DB::commit();

            // Log activity
            auth()->user()->logActivity(
                'buffer_transaction',
                'Buffer Transaction Created',
                "Buffer transaction created for loan {$loan->loan_number}",
                [
                    'buffer_id' => $bufferTransaction->id,
                    'loan_id' => $loan->id,
                    'loan_number' => $loan->loan_number,
                    'user_id' => $user->id,
                    'user_name' => $user->full_name,
                    'amount' => $request->amount,
                    'transaction_type' => $request->transaction_type,
                ],
                null,
                null,
                $bufferTransaction
            );

            return redirect()->route('head-office.savings.buffer.transactions')
                ->with('success', 'Buffer transaction created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to create buffer transaction: ' . $e->getMessage())
                ->withInput();
        }
    }

    // ========== BULK OPERATIONS ==========

    /**
     * Bulk verify transactions
     */
    public function bulkVerify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction_ids' => 'required|array',
            'transaction_ids.*' => 'exists:savings,id',
            'verification_notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);
        }

        try {
            DB::beginTransaction();

            $successCount = 0;
            $failedTransactions = [];

            foreach ($request->transaction_ids as $transactionId) {
                try {
                    $saving = Saving::findOrFail($transactionId);

                    if ($saving->status !== 'pending') {
                        $failedTransactions[] = $saving->reference_number . ' (Not pending)';
                        continue;
                    }

                    // Verify transaction
                    $saving->update([
                        'status' => 'verified',
                        'verified_by' => auth()->id(),
                        'verified_at' => now(),
                    ]);

                    // Update savings balance
                    $saving->updateSavingsBalance();

                    $successCount++;

                } catch (\Exception $e) {
                    $failedTransactions[] = $saving->reference_number . ' (' . $e->getMessage() . ')';
                }
            }

            DB::commit();

            // Log activity
            auth()->user()->logActivity(
                'bulk_verification',
                'Bulk Verification',
                "Bulk verified {$successCount} savings transactions",
                [
                    'success_count' => $successCount,
                    'failed_count' => count($failedTransactions),
                    'verification_notes' => $request->verification_notes,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => "Successfully verified {$successCount} transaction(s)",
                'failed' => $failedTransactions
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Bulk verification failed: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Bulk approve transactions
     */
    public function bulkApprove(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction_ids' => 'required|array',
            'transaction_ids.*' => 'exists:savings,id',
            'approval_notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);
        }

        try {
            DB::beginTransaction();

            $successCount = 0;
            $failedTransactions = [];

            foreach ($request->transaction_ids as $transactionId) {
                try {
                    $saving = Saving::findOrFail($transactionId);

                    if ($saving->status !== 'verified' || !$saving->requires_approval) {
                        $failedTransactions[] = $saving->reference_number . ' (Not eligible)';
                        continue;
                    }

                    // Approve transaction
                    $saving->approve(auth()->id(), $request->approval_notes);

                    // Release hold amount
                    $balance = $saving->user->savingsBalance()->first();
                    if ($balance) {
                        $balance->releaseHold($saving->amount);
                    }

                    $successCount++;

                } catch (\Exception $e) {
                    $failedTransactions[] = $saving->reference_number . ' (' . $e->getMessage() . ')';
                }
            }

            DB::commit();

            // Log activity
            auth()->user()->logActivity(
                'bulk_approval',
                'Bulk Approval',
                "Bulk approved {$successCount} savings transactions",
                [
                    'success_count' => $successCount,
                    'failed_count' => count($failedTransactions),
                    'approval_notes' => $request->approval_notes,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => "Successfully approved {$successCount} transaction(s)",
                'failed' => $failedTransactions
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Bulk approval failed: ' . $e->getMessage()
            ]);
        }
    }

    // ========== ENHANCED EXPORT FUNCTIONALITY ==========

    /**
     * Export transactions
     */
    public function export(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'export_type' => 'required|in:csv,excel,pdf',
            'export_range' => 'required|in:current_page,all_filtered,custom',
            'start_date' => 'required_if:export_range,custom|nullable|date',
            'end_date' => 'required_if:export_range,custom|nullable|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Build query based on filters
        $query = Saving::with(['user', 'branch', 'category', 'recordedBy', 'verifiedBy']);

        // Apply existing filters from request
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('transaction_type', $request->type);
        }

        if ($request->has('branch_id') && $request->branch_id !== 'all') {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Apply date range
        if ($request->export_range === 'custom') {
            $query->whereBetween('transaction_date', [
                $request->start_date,
                $request->end_date
            ]);
        } elseif ($request->has('date_range') && $request->date_range) {
            $dates = explode(' to ', $request->date_range);
            if (count($dates) == 2) {
                $query->whereBetween('transaction_date', [
                    Carbon::parse($dates[0]),
                    Carbon::parse($dates[1])
                ]);
            }
        }

        $transactions = $query->get();

        // Generate filename
        $filename = 'savings_transactions_' . now()->format('Ymd_His');

        // Export based on type
        switch ($request->export_type) {
            case 'csv':
                return Excel::download(new SavingsExport($transactions), $filename . '.csv');

            case 'excel':
                return Excel::download(new SavingsExport($transactions), $filename . '.xlsx');

            case 'pdf':
                $pdf = PDF::loadView('head-office.savings.exports.pdf', compact('transactions'));
                return $pdf->download($filename . '.pdf');
        }

        return redirect()->back()
            ->with('error', 'Invalid export type.');
    }

    /**
     * Generate member statement
     */
    public function generateStatement(Request $request, User $user)
{
    $validator = Validator::make($request->all(), [
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'format' => 'required|in:pdf,html,view',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    // Get transactions for period
    $transactions = Saving::where('user_id', $user->id)
        ->whereBetween('transaction_date', [$request->start_date, $request->end_date])
        ->with(['branch', 'category'])
        ->orderBy('transaction_date', 'desc')
        ->get();

    // Get opening balance
    $openingBalance = Saving::where('user_id', $user->id)
        ->where('transaction_date', '<', $request->start_date)
        ->whereIn('status', ['verified', 'approved'])
        ->sum(DB::raw('CASE WHEN transaction_type = "deposit" THEN amount ELSE -amount END'));

    // Get closing balance
    $closingBalance = $openingBalance + $transactions->sum(function($transaction) {
        return $transaction->transaction_type === 'deposit' ? $transaction->amount : -$transaction->amount;
    });

    // Prepare statement data
    $statementData = [
        'user' => $user,
        'transactions' => $transactions,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'opening_balance' => $openingBalance,
        'closing_balance' => $closingBalance,
        'total_deposits' => $transactions->where('transaction_type', 'deposit')->sum('amount'),
        'total_withdrawals' => $transactions->where('transaction_type', 'withdrawal')->sum('amount'),
        'generated_at' => now(),
        'generated_by' => auth()->user()->full_name,
    ];

    // Generate PDF (now it will work!)
    if ($request->format === 'pdf') {
        $pdf = PDF::loadView('head-office.savings.exports.statement-pdf', $statementData);

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        // Optional: Set font
        $pdf->setOptions([
            'defaultFont' => 'sans-serif',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);

        $filename = "statement_{$user->member_number}_{$request->start_date}_to_{$request->end_date}.pdf";

        return $pdf->download($filename);
    }

    // For HTML format (if you still want it)
    if ($request->format === 'html') {
        $html = view('head-office.savings.exports.statement-html', $statementData)->render();

        $filename = "statement_{$user->member_number}_{$request->start_date}_to_{$request->end_date}.html";

        return Response::make($html, 200, [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    // View in browser
    return view('head-office.savings.exports.statement-view', $statementData);
}

    // ========== MEMBER PORTFOLIO VIEW ==========

   /**
 * Show member savings portfolio
 */
public function memberPortfolio(User $user, Request $request)
{
    $user->load(['savingsBalance', 'branch']);

    // Get recent transactions WITH pagination
    $recentTransactions = Saving::where('user_id', $user->id)
        ->with(['category', 'branch'])
        ->orderBy('transaction_date', 'desc')
        ->paginate(10); // Changed from get() to paginate(10)

    // Get monthly summary
    $monthlySummary = Saving::where('user_id', $user->id)
        ->whereIn('status', ['verified', 'approved'])
        ->select(
            DB::raw('DATE_FORMAT(transaction_date, "%Y-%m") as month'),
            DB::raw('SUM(CASE WHEN transaction_type = "deposit" THEN amount ELSE 0 END) as deposits'),
            DB::raw('SUM(CASE WHEN transaction_type = "withdrawal" THEN amount ELSE 0 END) as withdrawals'),
            DB::raw('COUNT(*) as transaction_count')
        )
        ->groupBy('month')
        ->orderBy('month', 'desc')
        ->take(12)
        ->get();

    // Get buffer transactions
    $bufferTransactions = SavingsBufferTransaction::where('user_id', $user->id)
        ->with(['loan', 'processor'])
        ->latest()
        ->take(10)
        ->get();

    // Get interest earned
    $interestEarned = Saving::where('user_id', $user->id)
        ->where('payment_method', 'interest')
        ->sum('amount');

    return view('head-office.savings.member.portfolio', compact(
        'user',
        'recentTransactions',
        'monthlySummary',
        'bufferTransactions',
        'interestEarned'
    ));
}

    // ========== SETTINGS MANAGEMENT ==========

    /**
     * Show savings settings
     */
    public function settings()
    {
        $settings = SavingsSetting::first();
        $interestRates = SavingsInterestRate::orderBy('min_balance')->get();
        $withdrawalLimits = SavingsWithdrawalLimit::orderBy('limit_type')->get();

        return view('head-office.savings.settings.index', compact('settings', 'interestRates', 'withdrawalLimits'));
    }

    /**
     * Update savings settings
     */
    public function updateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'interest_calculation_method' => 'required|in:daily,monthly,quarterly',
            'default_interest_rate' => 'required|numeric|min:0.1|max:50',
            'minimum_opening_balance' => 'required|numeric|min:0',
            'maximum_daily_withdrawal' => 'required|numeric|min:1000',
            'maximum_monthly_withdrawal' => 'required|numeric|min:1000',
            'withdrawal_approval_threshold' => 'required|numeric|min:0',
            'buffer_transfer_limit' => 'required|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $settings = SavingsSetting::firstOrCreate([]);
            $settings->update($request->all());

            // Log activity
            auth()->user()->logActivity(
                'savings_settings_update',
                'Savings Settings Updated',
                'Savings settings were updated',
                $request->all(),
                null,
                null,
                $settings
            );

            return redirect()->back()
                ->with('success', 'Savings settings updated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update settings: ' . $e->getMessage());
        }
    }

    // ========== HELPER METHODS ==========

    /**
     * Get savings statistics
     */
   /**
 * Dashboard statistics
 */
// public function dashboard()
// {
//     $stats = $this->getSavingsStats(new Request());

//     // Additional dashboard stats
//     $stats['members_with_loans_and_savings'] = User::where('role', 'member')
//         ->whereHas('savingsBalance', function($q) {
//             $q->where('current_balance', '>', 0);
//         })
//         ->whereHas('loans', function($q) {
//             $q->whereIn('status', ['active', 'disbursed']);
//         })
//         ->count();

//     $stats['buffer_transactions_today'] = SavingsBufferTransaction::whereDate('created_at', today())
//         ->count();

//     $stats['pending_approvals'] = Saving::where('status', 'verified')
//         ->where('requires_approval', true)
//         ->count();

//     $stats['interest_paid_this_month'] = Saving::where('payment_method', 'interest')
//         ->whereMonth('transaction_date', now()->month)
//         ->whereYear('transaction_date', now()->year)
//         ->sum('amount');

//     // Recent transactions
//     $recentTransactions = Saving::with(['user', 'branch'])
//         ->latest()
//         ->take(10)
//         ->get();

//     // Recent buffer transactions
//     $recentBufferTransactions = SavingsBufferTransaction::with(['loan.member', 'user'])
//         ->latest()
//         ->take(10)
//         ->get();

//     // Branch performance - FIXED VERSION
//     $branchPerformance = Branch::withCount(['savings as total_deposits' => function($q) {
//             $q->where('transaction_type', 'deposit')
//               ->whereIn('savings.status', ['verified', 'approved']); // Specify table
//         }])
//         ->withCount(['savings as total_withdrawals' => function($q) {
//             $q->where('transaction_type', 'withdrawal')
//               ->whereIn('savings.status', ['verified', 'approved']); // Specify table
//         }])
//         ->orderBy('total_deposits', 'desc')
//         ->take(5)
//         ->get();

//     return view('head-office.savings.dashboard', compact(
//         'stats',
//         'recentTransactions',
//         'recentBufferTransactions',
//         'branchPerformance'
//     ));
// }

/**
 * Check member balance via AJAX
 */
// public function checkBalance(Request $request)
// {
//     $validator = Validator::make($request->all(), [
//         'member_number' => 'required|string|max:50',
//     ]);

//     if ($validator->fails()) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Please enter a valid member number.'
//         ]);
//     }

//     try {
//         // Find member by member number
//         $user = User::where('member_number', $request->member_number)
//             ->orWhere('phone', $request->member_number)
//             ->first();

//         if (!$user) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Member not found.'
//             ]);
//         }

//         // Get savings balance
//         $balance = $user->savingsBalance()->first();

//         if (!$balance) {
//             return response()->json([
//                 'success' => true,
//                 'balance' => 0,
//                 'available' => 0,
//                 'member_name' => $user->full_name,
//                 'member_number' => $user->member_number
//             ]);
//         }

//         return response()->json([
//             'success' => true,
//             'balance' => $balance->current_balance,
//             'available' => $balance->available_balance,
//             'member_name' => $user->full_name,
//             'member_number' => $user->member_number
//         ]);

//     } catch (\Exception $e) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Error checking balance: ' . $e->getMessage()
//         ]);
//     }
// }
    /**
     * Calculate interest for period
     */
    private function calculateInterestForPeriod($calculationDate, $interestRate, $period, $branchId = null)
    {
        $calculationDate = Carbon::parse($calculationDate);

        // Determine days in period
        $daysInPeriod = match($period) {
            'monthly' => 30,
            'quarterly' => 91,
            'semi_annual' => 182,
            'annual' => 365,
            default => 30,
        };

        // Get members with positive balance
        $query = SavingsBalance::where('current_balance', '>', 0)
            ->with(['user', 'branch']);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $balances = $query->get();

        $totalInterest = 0;
        $members = [];

        foreach ($balances as $balance) {
            // Calculate interest
            $interestAmount = ($balance->current_balance * $interestRate * $daysInPeriod) / (365 * 100);

            // Round to 2 decimal places
            $interestAmount = round($interestAmount, 2);

            if ($interestAmount > 0) {
                $members[] = [
                    'user_id' => $balance->user_id,
                    'user_name' => $balance->user->full_name,
                    'member_number' => $balance->user->member_number,
                    'branch_id' => $balance->branch_id,
                    'branch_name' => $balance->branch->name ?? 'N/A',
                    'current_balance' => $balance->current_balance,
                    'interest_rate' => $interestRate,
                    'interest_amount' => $interestAmount,
                ];

                $totalInterest += $interestAmount;
            }
        }

        return [
            'calculation_date' => $calculationDate,
            'interest_rate' => $interestRate,
            'calculation_period' => $period,
            'days_in_period' => $daysInPeriod,
            'total_members' => count($members),
            'total_interest' => round($totalInterest, 2),
            'members' => $members,
            'branch_id' => $branchId,
        ];
    }

    /**
     * Check withdrawal eligibility
     */
    private function checkWithdrawalEligibility(User $user, $amount)
    {
        $balance = $user->savingsBalance()->first();

        if (!$balance) {
            return [
                'eligible' => false,
                'message' => 'No savings balance found.',
                'requires_approval' => false,
            ];
        }

        // Check minimum balance
        $minBalance = SavingsSetting::first()->minimum_opening_balance ?? 0;
        if (($balance->current_balance - $amount) < $minBalance) {
            return [
                'eligible' => false,
                'message' => 'Withdrawal would leave balance below minimum required amount.',
                'requires_approval' => false,
            ];
        }

        // Check daily limit
        $todayWithdrawals = Saving::where('user_id', $user->id)
            ->where('transaction_type', 'withdrawal')
            ->whereDate('transaction_date', today())
            ->whereIn('status', ['verified', 'approved'])
            ->sum('amount');

        $dailyLimit = SavingsSetting::first()->maximum_daily_withdrawal ?? 50000;
        if (($todayWithdrawals + $amount) > $dailyLimit) {
            return [
                'eligible' => false,
                'message' => 'Exceeds daily withdrawal limit.',
                'requires_approval' => false,
            ];
        }

        // Check monthly limit
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $monthlyWithdrawals = Saving::where('user_id', $user->id)
            ->where('transaction_type', 'withdrawal')
            ->whereBetween('transaction_date', [$monthStart, $monthEnd])
            ->whereIn('status', ['verified', 'approved'])
            ->sum('amount');

        $monthlyLimit = SavingsSetting::first()->maximum_monthly_withdrawal ?? 200000;
        if (($monthlyWithdrawals + $amount) > $monthlyLimit) {
            return [
                'eligible' => false,
                'message' => 'Exceeds monthly withdrawal limit.',
                'requires_approval' => false,
            ];
        }

        // Check approval threshold
        $approvalThreshold = SavingsSetting::first()->withdrawal_approval_threshold ?? 50000;
        $requiresApproval = $amount > $approvalThreshold;

        return [
            'eligible' => true,
            'message' => 'Eligible for withdrawal.',
            'requires_approval' => $requiresApproval,
            'available_balance' => $balance->available_balance,
            'current_balance' => $balance->current_balance,
        ];
    }

    /**
     * Dashboard statistics
     */
   /**
 * Dashboard statistics
 */
public function dashboard()
{
    $stats = $this->getSavingsStats(new Request());

    // Additional dashboard stats
    $stats['members_with_loans_and_savings'] = User::where('role', 'member')
        ->whereHas('savingsBalance', function($q) {
            $q->where('current_balance', '>', 0);
        })
        ->whereHas('loans', function($q) {
            $q->whereIn('status', ['active', 'disbursed']);
        })
        ->count();

    $stats['buffer_transactions_today'] = SavingsBufferTransaction::whereDate('created_at', today())
        ->count();

    $stats['pending_approvals'] = Saving::where('status', 'verified')
        ->where('requires_approval', true)
        ->count();

    $stats['interest_paid_this_month'] = Saving::where('payment_method', 'interest')
        ->whereMonth('transaction_date', now()->month)
        ->whereYear('transaction_date', now()->year)
        ->sum('amount');

    // Recent transactions
    $recentTransactions = Saving::with(['user', 'branch'])
        ->latest()
        ->take(10)
        ->get();

    // Recent buffer transactions
    $recentBufferTransactions = SavingsBufferTransaction::with(['loan.member', 'user'])
        ->latest()
        ->take(10)
        ->get();

    // Branch performance - FIXED VERSION
    $branchPerformance = Branch::withCount(['savings as total_deposits' => function($q) {
            $q->where('transaction_type', 'deposit')
              ->whereIn('savings.status', ['verified', 'approved']); // Specify table
        }])
        ->withCount(['savings as total_withdrawals' => function($q) {
            $q->where('transaction_type', 'withdrawal')
              ->whereIn('savings.status', ['verified', 'approved']); // Specify table
        }])
        ->orderBy('total_deposits', 'desc')
        ->take(5)
        ->get();

    return view('head-office.savings.dashboard', compact(
        'stats',
        'recentTransactions',
        'recentBufferTransactions',
        'branchPerformance'
    ));
}

/**
 * Get savings statistics
 */
/**
 * Get savings statistics - ENHANCED VERSION
 */
private function getSavingsStats(Request $request)
{
    $query = Saving::query();

    if ($request->has('branch_id') && $request->branch_id !== 'all') {
        $query->where('branch_id', $request->branch_id);
    }

    if ($request->has('date_range')) {
        $dates = explode(' to ', $request->date_range);
        if (count($dates) == 2) {
            $query->whereBetween('transaction_date', [
                Carbon::parse($dates[0])->startOfDay(),
                Carbon::parse($dates[1])->endOfDay()
            ]);
        }
    }

    // Get all active members with savings
    $membersWithSavingsQuery = User::where('role', 'member')
        ->where('status', 'active')
        ->whereHas('savingsBalance', function($q) use ($request) {
            if ($request->has('branch_id') && $request->branch_id !== 'all') {
                $q->where('branch_id', $request->branch_id);
            }
            $q->where('current_balance', '>', 0);
        });

    // Get total savings balance with branch filter
    $totalBalanceQuery = SavingsBalance::query();
    if ($request->has('branch_id') && $request->branch_id !== 'all') {
        $totalBalanceQuery->where('branch_id', $request->branch_id);
    }

    // Calculate today's date properly
    $today = Carbon::today();

    return [
        // Existing transaction stats
        'total_deposits' => (clone $query)->where('transaction_type', 'deposit')
            ->whereIn('status', ['verified', 'approved', 'completed'])
            ->sum('amount'),
        'total_withdrawals' => (clone $query)->where('transaction_type', 'withdrawal')
            ->whereIn('status', ['verified', 'approved', 'completed'])
            ->sum('amount'),
        'pending_count' => (clone $query)->where('status', 'pending')->count(),
        'total_transactions' => (clone $query)->count(),
        'today_deposits' => Saving::where('transaction_type', 'deposit')
            ->whereDate('transaction_date', $today)
            ->whereIn('status', ['verified', 'approved', 'completed'])
            ->sum('amount'),
        'today_withdrawals' => Saving::where('transaction_type', 'withdrawal')
            ->whereDate('transaction_date', $today)
            ->whereIn('status', ['verified', 'approved', 'completed'])
            ->sum('amount'),

        // NEW: Savings Balance Stats
        'total_savings_balance' => $totalBalanceQuery->sum('current_balance'),
        'total_members_with_savings' => $membersWithSavingsQuery->count(),
        'average_savings_balance' => $totalBalanceQuery->avg('current_balance') ?? 0,
        'total_available_balance' => $totalBalanceQuery->sum('available_balance'),
        'total_hold_amount' => $totalBalanceQuery->sum('hold_amount'),

        // Additional stats
        'top_saver_balance' => $totalBalanceQuery->max('current_balance') ?? 0,
        'members_with_zero_balance' => User::where('role', 'member')
            ->where('status', 'active')
            ->whereDoesntHave('savingsBalance', function($q) {
                $q->where('current_balance', '>', 0);
            })
            ->count(),
    ];
}

// public function searchMembers(Request $request)
// {
//     $search = $request->input('search');
//     $searchBy = $request->input('search_by', 'all');

//     $query = User::role('member')
//         ->with(['savingsBalance'])
//         ->select('id', 'first_name', 'last_name', 'member_number', 'phone', 'email');

//     if ($search) {
//         if ($searchBy === 'all') {
//             $query->where(function($q) use ($search) {
//                 $q->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
//                   ->orWhere('member_number', 'LIKE', "%{$search}%")
//                   ->orWhere('phone', 'LIKE', "%{$search}%")
//                   ->orWhere('email', 'LIKE', "%{$search}%");
//             });
//         } elseif ($searchBy === 'name') {
//             $query->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
//         } else {
//             $query->where($searchBy, 'LIKE', "%{$search}%");
//         }
//     }

//     $members = $query->limit(20)->get();

//     $results = $members->map(function($member) {
//         return [
//             'id' => $member->id,
//             'text' => $member->full_name . ' (' . ($member->member_number ?? 'N/A') . ')',
//             'member_number' => $member->member_number ?? 'N/A',
//             'phone' => $member->phone,
//             'email' => $member->email,
//             'balance' => $member->savingsBalance->current_balance ?? 0,
//             'available' => $member->savingsBalance->available_balance ?? 0
//         ];
//     });

//     if ($request->input('quick')) {
//         return response()->json(['results' => $results]);
//     }

//     return response()->json([
//         'results' => $results->toArray(),
//         'pagination' => ['more' => false]
//     ]);
// }


  public function searchMembers(Request $request)
    {
        $search = $request->input('search');

        $members = User::where('role', 'member') // Use direct where clause instead of role() scope
            ->where('status', 'active')
            ->with(['savingsBalance'])
            ->where(function($query) use ($search) {
                $query->where('first_name', 'LIKE', "%{$search}%")
                      ->orWhere('last_name', 'LIKE', "%{$search}%")
                      ->orWhere('member_number', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%")
                      ->orWhere('phone', 'LIKE', "%{$search}%");
            })
            ->limit(20)
            ->get()
            ->map(function($member) {
                return [
                    'id' => $member->id,
                    'text' => $member->full_name . ' (' . ($member->member_number ?? 'N/A') . ')',
                    'member_number' => $member->member_number ?? 'N/A',
                    'phone' => $member->phone ?? 'N/A',
                    'email' => $member->email ?? 'N/A',
                    'balance' => $member->savingsBalance ? $member->savingsBalance->current_balance : 0,
                    'available' => $member->savingsBalance ? $member->savingsBalance->available_balance : 0
                ];
            });

        if ($request->input('quick')) {
            return response()->json(['results' => $members]);
        }

        return response()->json([
            'results' => $members->toArray(),
            'pagination' => ['more' => false]
        ]);
    }


   public function getRecentTransactions(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'limit' => 'nullable|integer|min:1|max:20'
        ]);

        $transactions = Saving::where('user_id', $request->user_id)
            ->with(['category', 'branch'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit($request->input('limit', 5))
            ->get()
            ->map(function($transaction) {
                return [
                    'date' => $transaction->transaction_date->format('M d, Y'),
                    'type' => $transaction->transaction_type,
                    'amount' => number_format($transaction->amount, 2),
                    'description' => $transaction->description,
                    'status' => $transaction->status
                ];
            });

        return response()->json([
            'success' => true,
            'transactions' => $transactions
        ]);
    }

    /**
     * Get today's statistics - FIXED VERSION
     */
    public function getTodayStatistics()
{
    $today = Carbon::today();
    $tomorrow = Carbon::tomorrow();

    $deposits = Saving::where('transaction_type', 'deposit')
        ->where('transaction_date', '>=', $today)
        ->where('transaction_date', '<', $tomorrow)
        ->whereIn('status', ['verified', 'approved', 'completed'])
        ->sum('amount');

    $withdrawals = Saving::where('transaction_type', 'withdrawal')
        ->where('transaction_date', '>=', $today)
        ->where('transaction_date', '<', $tomorrow)
        ->whereIn('status', ['verified', 'approved', 'completed'])
        ->sum('amount');

    $count = Saving::where('transaction_date', '>=', $today)
        ->where('transaction_date', '<', $tomorrow)
        ->whereIn('status', ['verified', 'approved', 'completed'])
        ->count();

    return response()->json([
        'success' => true,
        'deposits' => $deposits,
        'withdrawals' => $withdrawals,
        'count' => $count
    ]);
}

public function checkBalance(Request $request)
{
    $request->validate([
        'member_number' => 'required|string'
    ]);

    // FIXED: Use direct where clause instead of role('member')
    $member = User::where('role', 'member')
        ->where('member_number', $request->member_number)
        ->with(['savingsBalance'])
        ->first();

    if (!$member) {
        return response()->json([
            'success' => false,
            'message' => 'Member not found'
        ]);
    }

    return response()->json([
        'success' => true,
        'member_name' => $member->full_name,
        'member_number' => $member->member_number,
        'balance' => $member->savingsBalance ? $member->savingsBalance->current_balance : 0,
        'available' => $member->savingsBalance ? $member->savingsBalance->available_balance : 0
    ]);
}



/**
 * Show form to generate statement for a member
 */
public function generateStatementForm(User $user)
{
    return view('head-office.savings.generate-statement', compact('user'));
}


/**
 * Get member's loans for buffer transactions
 */
public function getMemberLoans(Request $request)
{
    try {
        // Validate request
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->toArray()
            ], 400);
        }

        $user = User::findOrFail($request->user_id);

        // Get active loans - USE 'member_id' NOT 'user_id'
        $loans = Loan::where('member_id', $user->id) // Changed from 'user_id' to 'member_id'
            ->whereIn('status', ['active', 'disbursed', 'approved'])
            ->where('balance', '>', 0)
            ->with(['repayments' => function($query) {
                $query->where('status', 'pending')
                      ->orderBy('due_date', 'asc');
            }])
            ->get()
            ->map(function($loan) {
                // Calculate due amount from pending repayments
                $dueAmount = $loan->repayments->where('status', 'pending')->sum('amount_due');
                $nextPayment = $loan->repayments->where('status', 'pending')->first();

                return [
                    'id' => $loan->id,
                    'loan_number' => $loan->loan_number,
                    'balance' => (float) $loan->balance,
                    'due_amount' => (float) $dueAmount,
                    'installment' => (float) ($loan->installment_amount ?? $loan->monthly_installment ?? 0),
                    'next_payment' => $nextPayment ? $nextPayment->due_date : null,
                    'loan_type' => $loan->loan_type,
                    'status' => $loan->status,
                    'created_at' => $loan->created_at ? $loan->created_at->format('Y-m-d') : null,
                    'branch_id' => $loan->branch_id
                ];
            });

        return response()->json([
            'success' => true,
            'loans' => $loans,
            'message' => $loans->count() . ' loan(s) found for ' . $user->full_name
        ]);

    } catch (\Exception $e) {
        Log::error('Error in getMemberLoans: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'user_id' => $request->user_id ?? 'null'
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Error loading loans: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Show forced savings for a member
 */
public function forcedSavings(Request $request, User $user)
{
    $forcedSavings = ForcedSaving::where('member_id', $user->id)
        ->with(['loan', 'installment'])
        ->orderBy('created_at', 'desc')
        ->paginate(20);

    $totalForcedSavings = $forcedSavings->sum('amount');
    $totalAvailable = $forcedSavings->sum('buffer_available');

    return view('head-office.savings.forced-savings', compact(
        'user',
        'forcedSavings',
        'totalForcedSavings',
        'totalAvailable'
    ));
}

/**
 * Show loan installments for a member
 */
public function loanInstallments(Request $request, User $user)
{
    $loans = Loan::where('member_id', $user->id)
        ->whereIn('status', ['active', 'disbursed'])
        ->with(['installments' => function($q) {
            $q->orderBy('due_date');
        }])
        ->paginate(10);

    return view('head-office.savings.loan-installments', compact('user', 'loans'));
}
}
