<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\SavingsBufferTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class LoanRepaymentController extends Controller
{
    /**
     * Show repayment form with buffer options
     */
   public function create(Loan $loan)
{
    $loan->load(['member', 'branch', 'installments']);

    // Get current due installment
    $currentInstallment = $loan->getNextDueInstallment();

    // Check buffer eligibility (will be updated in Phase 2)
    $bufferEligibility = LoanRepayment::checkBufferEligibility($loan->member_id, $loan->monthly_installment);

    // Get member's savings balance
    $savingsBalance = $loan->member->savingsBalance()->first();

    // NEW: Get forced savings available
    $forcedSavingsAvailable = $loan->getForcedSavingsAvailableForBuffer();

    return view('head-office.loans.repayments.create', compact(
        'loan',
        'currentInstallment',
        'bufferEligibility',
        'savingsBalance',
        'forcedSavingsAvailable' // NEW
    ));
}

    /**
     * Store repayment with buffer option
     */
    public function store(Request $request, Loan $loan)
{
    $validator = Validator::make($request->all(), [
        'amount' => 'required|numeric|min:' . ($loan->monthly_installment * 0.5),
        'payment_method' => 'required|in:cash,bank_transfer,mobile_money,cheque',
        'reference_number' => 'nullable|string|max:100',
        'notes' => 'nullable|string|max:500',
        'installment_id' => 'nullable|exists:loan_installments,id', // NEW: Specific installment
        'use_buffer' => 'boolean',
        'buffer_amount' => 'nullable|numeric|min:0|max:' . ($request->amount ?? 0),
        'buffer_source' => 'nullable|in:forced_savings,regular_savings,both', // NEW: Source selection
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    try {
        DB::beginTransaction();

        $treasurer = auth()->user();
        $useBuffer = $request->boolean('use_buffer', false);
        $bufferAmount = $request->buffer_amount ?? 0;
        $bufferSource = $request->buffer_source ?? 'regular_savings';

        // NEW: Get the installment to pay
        $installmentId = $request->installment_id;
        $installment = null;

        if ($installmentId) {
            $installment = LoanInstallment::find($installmentId);
        } else {
            // Get the next due installment
            $installment = $loan->getNextDueInstallment();
        }

        if (!$installment) {
            return redirect()->back()
                ->with('error', 'No installment found for payment.')
                ->withInput();
        }

        // NEW: Use installment-based repayment
        $repayment = $loan->processInstallmentPayment(
            $installment,
            $request->amount,
            $treasurer,
            $request->payment_method,
            $request->reference_number,
            $request->notes
        );

        // NEW: Handle buffer if requested (Phase 2 will expand this)
        if ($useBuffer && $bufferAmount > 0) {
            // Temporary: Use old buffer system until Phase 2
            $repayment = LoanRepayment::recordPayment([
                'loan_id' => $loan->id,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'reference_number' => $request->reference_number,
                'notes' => $request->notes,
            ], $treasurer, $useBuffer, $bufferAmount);
        }

        DB::commit();

        // Log activity
        auth()->user()->logActivity(
            'loan_repayment',
            'Loan Repayment Recorded',
            "Loan repayment recorded for {$loan->loan_number}, Installment #{$installment->installment_number}",
            [
                'loan_id' => $loan->id,
                'loan_number' => $loan->loan_number,
                'member_id' => $loan->member_id,
                'member_name' => $loan->member->full_name,
                'installment_number' => $installment->installment_number,
                'amount' => $repayment->amount,
                'buffer_used' => $repayment->is_buffer_used ?? false,
                'buffer_amount' => $repayment->buffer_amount ?? 0,
                'receipt_number' => $repayment->receipt_number,
            ],
            null,
            null,
            $repayment
        );

        return redirect()->route('head-office.loans.show', $loan->id)
            ->with('success', 'Payment recorded successfully for installment #' . $installment->installment_number . '. Receipt: ' . $repayment->receipt_number);

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', 'Failed to record payment: ' . $e->getMessage())
            ->withInput();
    }
}

    /**
     * Process buffer-only payment (full payment from savings)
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
     * Check buffer eligibility via AJAX
     */
    public function checkBufferEligibility(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'loan_id' => 'required|exists:loans,id',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);
        }

        try {
            $loan = Loan::findOrFail($request->loan_id);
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
     * Show repayments with buffer filter
     */
    public function index(Request $request)
    {
        $query = LoanRepayment::with(['loan', 'loan.member', 'loan.branch'])
            ->latest();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                  ->orWhereHas('loan', function($q2) use ($search) {
                      $q2->where('loan_number', 'like', "%{$search}%")
                         ->orWhereHas('member', function($q3) use ($search) {
                             $q3->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('member_number', 'like', "%{$search}%");
                         });
                  });
            });
        }

        // Filter by buffer usage
        if ($request->has('buffer_usage')) {
            if ($request->buffer_usage === 'with_buffer') {
                $query->where('is_buffer_used', true);
            } elseif ($request->buffer_usage === 'without_buffer') {
                $query->where('is_buffer_used', false);
            }
        }

        // Filter by buffer type
        if ($request->has('buffer_type') && $request->buffer_type !== 'all') {
            $query->where('buffer_type', $request->buffer_type);
        }

        // Filter by branch
        if ($request->has('branch_id') && $request->branch_id !== 'all') {
            $query->where('branch_id', $request->branch_id);
        }

        // Filter by date range
        if ($request->has('date_range')) {
            $dates = explode(' to ', $request->date_range);
            if (count($dates) == 2) {
                $query->whereBetween('payment_date', [
                    \Carbon\Carbon::parse($dates[0]),
                    \Carbon\Carbon::parse($dates[1])
                ]);
            }
        }

        $repayments = $query->paginate(20);

        // Statistics
        $stats = [
            'total_collected' => LoanRepayment::sum('amount'),
            'total_buffer_used' => LoanRepayment::where('is_buffer_used', true)->sum('buffer_amount'),
            'total_cash_collected' => LoanRepayment::sum(DB::raw('amount - COALESCE(buffer_amount, 0)')),
            'buffer_transactions_count' => LoanRepayment::where('is_buffer_used', true)->count(),
            'full_buffer_payments' => LoanRepayment::where('buffer_type', 'full')->count(),
            'partial_buffer_payments' => LoanRepayment::where('buffer_type', 'partial')->count(),
        ];

        return view('head-office.loans.repayments.index', compact('repayments', 'stats'));
    }

    /**
     * Show repayment details
     */
    public function show(LoanRepayment $repayment)
    {
        $repayment->load([
            'loan',
            'loan.member',
            'loan.branch',
            'recordedBy',
            'verifiedBy',
            'bufferTransaction'
        ]);

        return view('head-office.loans.repayments.show', compact('repayment'));
    }

    /**
     * Reverse repayment (with buffer reversal)
     */
    public function reverse(Request $request, LoanRepayment $repayment)
    {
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

            // Store original data
            $originalData = $repayment->toArray();
            $loan = $repayment->loan;

            // Reverse buffer transaction if used
            if ($repayment->is_buffer_used && $repayment->buffer_transaction_id) {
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
                'notes' => $repayment->notes . "\n\nREVERSED: " . $request->reversal_reason . " - " . now()->format('Y-m-d H:i:s'),
            ]);

            DB::commit();

            // Log activity
            auth()->user()->logActivity(
                'repayment_reversal',
                'Repayment Reversed',
                "Repayment {$repayment->receipt_number} was reversed",
                [
                    'repayment_id' => $repayment->id,
                    'loan_id' => $loan->id,
                    'loan_number' => $loan->loan_number,
                    'amount' => $originalData['amount'],
                    'buffer_reversed' => $repayment->is_buffer_used,
                    'buffer_amount' => $repayment->buffer_amount,
                    'reason' => $request->reversal_reason,
                ],
                null,
                null,
                $repayment
            );

            return redirect()->back()
                ->with('success', 'Repayment reversed successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to reverse repayment: ' . $e->getMessage());
        }
    }
}
