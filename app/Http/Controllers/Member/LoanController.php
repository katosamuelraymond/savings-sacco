<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanProduct;
use App\Models\LoanRepayment;
use App\Models\Saving;
use App\Models\SavingsBufferTransaction;
use App\Notifications\LoanApplicationNotification;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /**
     * Display a listing of loans
     */
    public function index()
    {
        $user = auth()->user();

        $loanApplications = $user->loanApplications()
            ->with('loanProduct')
            ->latest()
            ->paginate(10);

        $activeLoans = $user->loans()
            ->where('status', 'active')
            ->with(['loanProduct', 'repayments'])
            ->get();

        $loanProducts = LoanProduct::where('is_active', true)->get();

        // Calculate loan eligibility
        $availableLimit = $user->getAvailableLoanLimit();
        $canApply = $user->canApplyForLoan(10000); // Check with minimum amount

        return view('member.loans.index', compact(
            'loanApplications',
            'activeLoans',
            'loanProducts',
            'user',
            'availableLimit',
            'canApply'
        ));
    }

    /**
     * Show the form for creating a new loan application
     */
    public function create()
    {
        $user = auth()->user();

        // Check if user can apply for loan
        if (!$user->canApplyForLoan(10000)) {
            return redirect()->route('member.loans.index')
                ->with('error', 'You are not eligible to apply for a loan at this time.');
        }

        $loanProducts = LoanProduct::where('is_active', true)->get();
        $availableLimit = $user->getAvailableLoanLimit();

        return view('member.loans.apply', compact(
            'loanProducts',
            'user',
            'availableLimit'
        ));
    }

    /**
     * Store a newly created loan application
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_product_id' => 'required|exists:loan_products,id',
            'requested_amount' => 'required|numeric|min:10000',
            'requested_tenure' => 'required|integer|min:3|max:36',
            'purpose' => 'required|string|max:500',
            'collateral_description' => 'nullable|string|max:1000',
            'guarantor_name' => 'nullable|string|max:255',
            'guarantor_phone' => 'nullable|string|max:20',
            'guarantor_address' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $loanProduct = LoanProduct::findOrFail($validated['loan_product_id']);

        // Check eligibility
        if (!$user->canApplyForLoan($validated['requested_amount'])) {
            return back()->with('error', 'You are not eligible to apply for a loan at this time.');
        }

        // Check if amount is within product limits
        if (!$loanProduct->isAmountInRange($validated['requested_amount'])) {
            return back()->with('error', 'Requested amount must be between UGX ' .
                number_format($loanProduct->minimum_amount, 0) . ' and UGX ' .
                number_format($loanProduct->maximum_amount, 0));
        }

        // Check if tenure is within product limits
        if (!$loanProduct->isTenureInRange($validated['requested_tenure'])) {
            return back()->with('error', 'Loan tenure must be between ' .
                $loanProduct->minimum_tenure . ' and ' .
                $loanProduct->maximum_tenure . ' months');
        }

        // Check if user has any pending loan applications
        $pendingApplication = $user->loanApplications()
            ->where('status', 'pending')
            ->exists();

        if ($pendingApplication) {
            return back()->with('error', 'You already have a pending loan application.');
        }

        DB::beginTransaction();

        try {
            // Generate application number
            $applicationCount = LoanApplication::whereYear('created_at', now()->year)->count() + 1;
            $applicationNumber = 'LA-' . now()->format('Y') . '-' . str_pad($applicationCount, 5, '0', STR_PAD_LEFT);

            // Calculate loan details
            $interestRate = $loanProduct->interest_rate;
            $monthlyRepayment = $loanProduct->calculateMonthlyRepayment(
                $validated['requested_amount'],
                $validated['requested_tenure']
            );

            $totalRepayment = $monthlyRepayment * $validated['requested_tenure'];

            // Create loan application
            $loanApplication = $user->loanApplications()->create([
                'loan_product_id' => $validated['loan_product_id'],
                'application_number' => $applicationNumber,
                'requested_amount' => $validated['requested_amount'],
                'requested_tenure' => $validated['requested_tenure'],
                'interest_rate' => $interestRate,
                'monthly_repayment' => $monthlyRepayment,
                'total_repayment' => $totalRepayment,
                'purpose' => $validated['purpose'],
                'collateral_description' => $validated['collateral_description'],
                'guarantor_name' => $validated['guarantor_name'],
                'guarantor_phone' => $validated['guarantor_phone'],
                'guarantor_address' => $validated['guarantor_address'],
                'status' => 'pending',
            ]);

            DB::commit();

            // Notify admin about new loan application
            // $admin = User::where('role', 'admin')->first();
            // if ($admin) {
            //     $admin->notify(new LoanApplicationNotification($loanApplication));
            // }

            return redirect()->route('member.loans.index')
                ->with('success', 'Loan application submitted successfully. It is pending approval.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to submit loan application. Please try again.');
        }
    }

    /**
     * Display the specified loan
     */
    public function show(Loan $loan)
    {
        // Ensure the loan belongs to the current user
        if ($loan->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access.');
        }

        $loan->load(['loanProduct', 'repayments', 'approvedBy']);

        // Calculate repayment progress
        $totalPaid = $loan->repayments->where('status', 'paid')->sum('paid_amount');
        $progress = $loan->total_repayment > 0 ? ($totalPaid / $loan->total_repayment) * 100 : 0;

        // Get upcoming repayments
        $upcomingRepayments = $loan->repayments()
            ->where('status', 'pending')
            ->where('due_date', '>=', now())
            ->orderBy('due_date')
            ->get();

        // Get payment history
        $paymentHistory = $loan->repayments()
            ->where('status', 'paid')
            ->orderBy('payment_date', 'desc')
            ->get();

        return view('member.loans.show', compact(
            'loan',
            'progress',
            'upcomingRepayments',
            'paymentHistory'
        ));
    }

    /**
     * Display user's loans
     */
    public function myLoans(Request $request)
    {
        $user = auth()->user();

        $query = $user->loans()->with(['loanProduct', 'repayments']);

        // Apply filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $loans = $query->latest()->paginate(15);

        // Get loan statistics
        $loanStats = [
            'active' => $user->loans()->where('status', 'active')->count(),
            'completed' => $user->loans()->where('status', 'completed')->count(),
            'defaulted' => $user->loans()->where('status', 'defaulted')->count(),
            'total_borrowed' => $user->loans()->sum('principal_amount'),
            'total_repaid' => $user->loans()
                ->withSum('repayments', 'paid_amount')
                ->get()
                ->sum(function ($loan) {
                    return $loan->repayments_sum_paid_amount ?? 0;
                }),
        ];

        return view('member.loans.my-loans', compact(
            'loans',
            'user',
            'loanStats'
        ));
    }

    // Add these methods to your LoanController class

/**
 * Check buffer eligibility
 */
public function checkBufferEligibility(Request $request, Loan $loan)
{
    $validator = Validator::make($request->all(), [
        'amount' => 'required|numeric|min:0',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ]);
    }

    try {
        $eligibility = LoanRepayment::checkBufferEligibility($loan->member_id, $request->amount);

        return response()->json([
            'success' => true,
            'data' => $eligibility
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error checking eligibility: ' . $e->getMessage()
        ]);
    }
}

/**
 * Process buffer-only payment
 */
public function processBufferPayment(Request $request, Loan $loan)
{
    $validator = Validator::make($request->all(), [
        'buffer_amount' => 'required|numeric|min:' . $loan->monthly_installment,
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

        // Check buffer eligibility
        $eligibility = LoanRepayment::checkBufferEligibility($loan->member_id, $request->buffer_amount);
        if (!$eligibility['eligible']) {
            return redirect()->back()
                ->with('error', $eligibility['message'])
                ->withInput();
        }

        // Create buffer payment
        $repayment = LoanRepayment::createBufferPayment(
            $loan->id,
            $loan->member_id,
            $request->buffer_amount,
            auth()->id()
        );

        DB::commit();

        // Log activity
        auth()->user()->logActivity(
            'buffer_payment',
            'Buffer Payment Processed',
            "Full buffer payment for loan {$loan->loan_number}",
            [
                'loan_id' => $loan->id,
                'loan_number' => $loan->loan_number,
                'member_id' => $loan->member_id,
                'member_name' => $loan->member->full_name,
                'buffer_amount' => $request->buffer_amount,
                'receipt_number' => $repayment->receipt_number,
            ],
            null,
            null,
            $repayment
        );

        return redirect()->route('head-office.loans.show', $loan->id)
            ->with('success', 'Buffer payment processed successfully. Receipt: ' . $repayment->receipt_number);

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', 'Failed to process buffer payment: ' . $e->getMessage());
    }
}

/**
 * Create buffer repayment form
 */
public function createBufferRepayment(Loan $loan)
{
    $loan->load(['member']);

    // Check buffer eligibility
    $eligibility = LoanRepayment::checkBufferEligibility($loan->member_id, $loan->monthly_installment);

    // Get member's savings balance
    $savingsBalance = $loan->member->savingsBalance()->first();

    return view('head-office.loans.buffer-repayment', compact(
        'loan',
        'eligibility',
        'savingsBalance'
    ));
}

/**
 * Bulk buffer payments
 */
public function bulkBufferPayments(Request $request)
{
    $validator = Validator::make($request->all(), [
        'loan_ids' => 'required|array',
        'loan_ids.*' => 'exists:loans,id',
        'buffer_type' => 'required|in:partial,full,cover_shortfall',
        'buffer_amount' => 'nullable|numeric|min:0',
        'reason' => 'required|string|max:255',
        'confirm_action' => 'required|accepted',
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
        $failedLoans = [];

        foreach ($request->loan_ids as $loanId) {
            try {
                $loan = Loan::findOrFail($loanId);
                $member = $loan->member;

                // Determine buffer amount based on type
                $bufferAmount = 0;
                switch ($request->buffer_type) {
                    case 'full':
                        $bufferAmount = $loan->monthly_installment;
                        break;
                    case 'partial':
                        $bufferAmount = $request->buffer_amount ?? ($loan->monthly_installment * 0.5);
                        break;
                    case 'cover_shortfall':
                        // This would need logic to determine shortfall amount
                        $bufferAmount = $request->buffer_amount;
                        break;
                }

                // Check eligibility
                $eligibility = LoanRepayment::checkBufferEligibility($member->id, $bufferAmount);
                if (!$eligibility['eligible']) {
                    $failedLoans[] = $loan->loan_number . ' (' . $eligibility['message'] . ')';
                    continue;
                }

                // Create buffer payment
                LoanRepayment::createBufferPayment(
                    $loan->id,
                    $member->id,
                    $bufferAmount,
                    auth()->id()
                );

                $successCount++;

            } catch (\Exception $e) {
                $failedLoans[] = $loan->loan_number . ' (' . $e->getMessage() . ')';
            }
        }

        DB::commit();

        // Log activity
        auth()->user()->logActivity(
            'bulk_buffer_payments',
            'Bulk Buffer Payments',
            "Processed {$successCount} bulk buffer payments",
            [
                'success_count' => $successCount,
                'failed_count' => count($failedLoans),
                'buffer_type' => $request->buffer_type,
                'reason' => $request->reason,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => "Processed {$successCount} buffer payments successfully",
            'failed' => $failedLoans
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Bulk buffer payment failed: ' . $e->getMessage()
        ]);
    }
}

/**
 * Reverse buffer repayment
 */
public function reverseBufferRepayment(Request $request, LoanRepayment $repayment)
{
    if (!$repayment->is_buffer_used) {
        return redirect()->back()
            ->with('error', 'This repayment does not use buffer.');
    }

    $validator = Validator::make($request->all(), [
        'reversal_reason' => 'required|string|max:500',
        'confirm_action' => 'required|accepted',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    try {
        DB::beginTransaction();

        $loan = $repayment->loan;

        // Reverse buffer transaction
        if ($repayment->buffer_transaction_id) {
            $bufferTransaction = SavingsBufferTransaction::find($repayment->buffer_transaction_id);
            if ($bufferTransaction) {
                $bufferTransaction->update([
                    'status' => SavingsBufferTransaction::STATUS_REVERSED,
                    'notes' => 'Reversed: ' . $request->reversal_reason,
                ]);

                // Create reversal savings entry
                Saving::createBufferReversal(
                    $repayment->member_id,
                    $repayment->branch_id,
                    $repayment->buffer_amount,
                    $bufferTransaction->id,
                    auth()->id(),
                    $request->reversal_reason
                );
            }
        }

        // Reverse loan updates
        $loan->amount_paid -= $repayment->amount;
        $loan->balance += $repayment->principal_amount;
        $loan->penalty_amount -= $repayment->penalty_amount;
        $loan->installments_paid -= 1;

        // Update next payment date
        if ($loan->installments_paid > 0) {
            $loan->next_payment_date = $loan->next_payment_date->subMonth();
        }

        $loan->save();

        // Update repayment status
        $repayment->update([
            'status' => LoanRepayment::STATUS_REVERSED,
            'notes' => $repayment->notes . "\n\nBUFFER REVERSED: " . $request->reversal_reason . " - " . now()->format('Y-m-d H:i:s'),
        ]);

        DB::commit();

        // Log activity
        auth()->user()->logActivity(
            'buffer_repayment_reversal',
            'Buffer Repayment Reversed',
            "Buffer repayment {$repayment->receipt_number} was reversed",
            [
                'repayment_id' => $repayment->id,
                'loan_id' => $loan->id,
                'loan_number' => $loan->loan_number,
                'buffer_amount' => $repayment->buffer_amount,
                'reason' => $request->reversal_reason,
            ],
            null,
            null,
            $repayment
        );

        return redirect()->route('head-office.loans.repayments', $loan->id)
            ->with('success', 'Buffer repayment reversed successfully.');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', 'Failed to reverse buffer repayment: ' . $e->getMessage());
    }
}

/**
 * Update storeRepayment method to include buffer option
 */
public function storeRepayment(Request $request, Loan $loan)
{
    $validator = Validator::make($request->all(), [
        'amount' => 'required|numeric|min:' . ($loan->monthly_installment * 0.5),
        'payment_method' => 'required|in:cash,bank_transfer,mobile_money,cheque,savings_buffer',
        'reference_number' => 'nullable|string|max:100',
        'notes' => 'nullable|string|max:500',
        // Buffer specific fields
        'use_buffer' => 'boolean',
        'buffer_amount' => 'nullable|numeric|min:0|max:' . ($request->amount ?? 0),
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    try {
        DB::beginTransaction();

        $treasurer = auth()->user();

        // Determine if buffer should be used
        $useBuffer = false;
        $bufferAmount = 0;

        if ($request->payment_method === 'savings_buffer') {
            // Full buffer payment
            $useBuffer = true;
            $bufferAmount = $request->amount;
            $request->merge(['amount' => 0]); // No cash payment
        } elseif ($request->boolean('use_buffer', false)) {
            // Partial buffer payment
            $useBuffer = true;
            $bufferAmount = $request->buffer_amount ?? 0;
        }

        // Record payment with buffer option
        $repayment = LoanRepayment::recordPayment([
            'loan_id' => $loan->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'reference_number' => $request->reference_number,
            'notes' => $request->notes,
        ], $treasurer, $useBuffer, $bufferAmount);

        DB::commit();

        // Log activity
        $logType = $useBuffer ? 'buffer_loan_repayment' : 'loan_repayment';
        $logTitle = $useBuffer ? 'Loan Repayment with Buffer' : 'Loan Repayment Recorded';

        auth()->user()->logActivity(
            $logType,
            $logTitle,
            "Loan repayment recorded for {$loan->loan_number}",
            [
                'loan_id' => $loan->id,
                'loan_number' => $loan->loan_number,
                'member_id' => $loan->member_id,
                'member_name' => $loan->member->full_name,
                'amount' => $repayment->amount,
                'buffer_used' => $repayment->is_buffer_used,
                'buffer_amount' => $repayment->buffer_amount,
                'receipt_number' => $repayment->receipt_number,
            ],
            null,
            null,
            $repayment
        );

        return redirect()->route('head-office.loans.show', $loan->id)
            ->with('success', 'Payment recorded successfully. Receipt: ' . $repayment->receipt_number);

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', 'Failed to record payment: ' . $e->getMessage())
            ->withInput();
    }
}
}
