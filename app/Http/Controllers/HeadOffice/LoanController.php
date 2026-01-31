<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\LoanProduct;
use App\Models\Branch;
use App\Models\User;
use App\Models\LoanSetting;
use App\Models\Guarantor;
use App\Models\Collateral;
use App\Models\PenaltyWaiver;
use App\Models\SavingsBufferTransaction;
use App\Models\LoanApprovalLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class LoanController extends Controller
{
    // ========== YOUR ORIGINAL METHODS (PRESERVED) ==========

    // Display all loans with filters
    public function index(Request $request)
    {
        $query = Loan::with(['member', 'branch', 'loanProduct', 'approvedBy'])
            ->whereIn('status', ['submitted', 'under_review', 'approved', 'rejected', 'disbursed', 'active', 'completed', 'defaulted'])
            ->latest();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('loan_number', 'like', "%{$search}%")
                  ->orWhereHas('member', function($q2) use ($search) {
                      $q2->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('member_number', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by branch
        if ($request->has('branch_id') && $request->branch_id !== 'all') {
            $query->where('branch_id', $request->branch_id);
        }

        // Filter by loan type
        if ($request->has('loan_type') && $request->loan_type !== 'all') {
            $query->where('loan_type', $request->loan_type);
        }

        // Filter by date range
        if ($request->has('date_range')) {
            $dates = explode(' to ', $request->date_range);
            if (count($dates) == 2) {
                $query->whereBetween('application_date', [Carbon::parse($dates[0]), Carbon::parse($dates[1])]);
            }
        }

        $loans = $query->paginate(20);
        $branches = Branch::where('status', 'active')->get();
        $loanProducts = LoanProduct::where('status', 'active')->get();

        return view('head-office.loans.index', compact('loans', 'branches', 'loanProducts'));
    }

    // Show pending loans (awaiting approval)
    public function pending(Request $request)
    {
        $query = Loan::with(['member', 'branch', 'loanProduct'])
            ->whereIn('status', ['submitted', 'under_review', 'pending_head_office'])
            ->latest();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('loan_number', 'like', "%{$search}%")
                  ->orWhereHas('member', function($q2) use ($search) {
                      $q2->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('member_number', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by approval level
        if ($request->has('approval_level')) {
            if ($request->approval_level === 'head_office') {
                $query->where('approval_level_needed', 'head_office');
            } elseif ($request->approval_level === 'branch') {
                $query->where('approval_level_needed', 'branch');
            }
        }

        $loans = $query->paginate(20);
        $branches = Branch::where('status', 'active')->get();

        return view('head-office.loans.pending', compact('loans', 'branches'));
    }

    // Show approved loans
   public function approved(Request $request)
{
    $query = Loan::with(['member', 'branch', 'loanProduct', 'approvedBy'])
        ->where('status', 'approved')
        ->latest();

    if ($request->has('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('loan_number', 'like', "%{$search}%")
              ->orWhereHas('member', function($q2) use ($search) {
                  $q2->where('first_name', 'like', "%{$search}%")
                     ->orWhere('last_name', 'like', "%{$search}%")
                     ->orWhere('member_number', 'like', "%{$search}%");
              });
        });
    }

    // Add branch filter
    if ($request->has('branch_id') && $request->branch_id) {
        $query->where('branch_id', $request->branch_id);
    }

    // Add approval days filter
    if ($request->has('approval_days')) {
        $daysFilter = $request->approval_days;
        if ($daysFilter === '0-3') {
            $query->whereDate('approval_date', '>=', now()->subDays(3));
        } elseif ($daysFilter === '4-7') {
            $query->whereBetween('approval_date', [now()->subDays(7), now()->subDays(4)]);
        } elseif ($daysFilter === '7+') {
            $query->whereDate('approval_date', '<', now()->subDays(7));
        }
    }

    // Add loan type filter
    if ($request->has('loan_type') && $request->loan_type) {
        $query->where('loan_type', $request->loan_type);
    }

    $loans = $query->paginate(20);
    $branches = Branch::where('status', 'active')->get();  // Add this line

    // Calculate statistics for the page
    $stats = [
        'avg_approval_hours' => $this->calculateAverageApprovalHours(),
        'pending_disbursement' => Loan::where('status', 'approved')->count(),
        'pending_disbursement_percentage' => Loan::where('status', 'approved')->count() > 0
            ? round((Loan::where('status', 'approved')->count() / Loan::whereIn('status', ['approved', 'disbursed'])->count()) * 100, 1)
            : 0,
        'avg_disbursement_delay' => $this->calculateAverageDisbursementDelay(),
        'cancellation_rate' => $this->calculateCancellationRate(),
    ];

    return view('head-office.loans.approved', compact('loans', 'branches', 'stats'));
}

// Add these helper methods to your controller:
private function calculateAverageApprovalHours()
{
    $approvedLoans = Loan::where('status', 'approved')
        ->whereNotNull('approval_date')
        ->whereNotNull('created_at')
        ->get();

    if ($approvedLoans->isEmpty()) {
        return 0;
    }

    $totalHours = 0;
    foreach ($approvedLoans as $loan) {
        $hours = $loan->created_at->diffInHours($loan->approval_date);
        $totalHours += $hours;
    }

    return round($totalHours / $approvedLoans->count(), 1);
}

private function calculateAverageDisbursementDelay()
{
    $disbursedLoans = Loan::where('status', 'disbursed')
        ->whereNotNull('approval_date')
        ->whereNotNull('disbursement_date')
        ->get();

    if ($disbursedLoans->isEmpty()) {
        return 0;
    }

    $totalDays = 0;
    foreach ($disbursedLoans as $loan) {
        $days = $loan->approval_date->diffInDays($loan->disbursement_date);
        $totalDays += $days;
    }

    return round($totalDays / $disbursedLoans->count(), 1);
}

private function calculateCancellationRate()
{
    $totalApproved = Loan::where('status', 'approved')->count();
    $cancelledAfterApproval = Loan::where('status', 'cancelled')
        ->whereNotNull('approval_date')
        ->count();

    if ($totalApproved == 0) {
        return 0;
    }

    return round(($cancelledAfterApproval / $totalApproved) * 100, 1);
}

    // Show disbursed loans
    public function disbursed(Request $request)
    {
        $query = Loan::with(['member', 'branch', 'loanProduct', 'disbursedBy'])
            ->where('status', 'disbursed')
            ->latest();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('loan_number', 'like', "%{$search}%")
                  ->orWhereHas('member', function($q2) use ($search) {
                      $q2->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('member_number', 'like', "%{$search}%");
                  });
            });
        }

        $loans = $query->paginate(20);
        return view('head-office.loans.disbursed', compact('loans'));
    }

    // Show active loans
   public function active(Request $request)
{
    $query = Loan::with(['member', 'branch', 'loanProduct'])
        ->where('status', 'active')
        ->latest();

    // Search functionality
    if ($request->has('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('loan_number', 'like', "%{$search}%")
              ->orWhereHas('member', function($q2) use ($search) {
                  $q2->where('first_name', 'like', "%{$search}%")
                     ->orWhere('last_name', 'like', "%{$search}%")
                     ->orWhere('member_number', 'like', "%{$search}%");
              });
        });
    }

    // Filter by branch
    if ($request->has('branch_id') && $request->branch_id) {
        $query->where('branch_id', $request->branch_id);
    }

    // Filter by performance
    if ($request->has('performance')) {
        $performance = $request->performance;
        switch ($performance) {
            case 'good':
                $query->where('days_overdue', '<=', 0);
                break;
            case 'watch':
                $query->whereBetween('days_overdue', [1, 30]);
                break;
            case 'risk':
                $query->whereBetween('days_overdue', [31, 60]);
                break;
            case 'critical':
                $query->where('days_overdue', '>', 60);
                break;
        }
    }

    $activeLoans = $query->paginate(20);
    $branches = Branch::where('status', 'active')->get();

    // Calculate statistics for the stats cards and portfolio
    $stats = $this->calculateActiveLoanStats($activeLoans);

    return view('head-office.loans.active', compact('activeLoans', 'branches', 'stats'));
}

    // Show defaulted loans
    public function defaulted(Request $request)
    {
        $query = Loan::with(['member', 'branch', 'loanProduct'])
            ->where('status', 'defaulted')
            ->latest();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('loan_number', 'like', "%{$search}%")
                  ->orWhereHas('member', function($q2) use ($search) {
                      $q2->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('member_number', 'like', "%{$search}%");
                  });
            });
        }

        $loans = $query->paginate(20);
        return view('head-office.loans.defaulted', compact('loans'));
    }

    // Show loan details
   public function show(Loan $loan)
{
    $loan->load([
        'member',
        'branch',
        'loanProduct',
        'reviewedBy',
        'approvedBy',
        'disbursedBy',
        'createdBy',
        'branchManager',
        'repayments' => function($q) {
            $q->latest();
        },
        'installments' => function($q) {
            $q->orderBy('installment_number'); // NEW: Add installments
        },
        'forcedSavings', // NEW: Add forced savings
        'guarantorsList',
        'collaterals',
        'penaltyWaivers',
        'savingsBufferTransactions',
        'approvalLogs' => function($q) {
            $q->with('user')->latest();
        }
    ]);

    // Update loan statistics
    $loanStats = [
        'total_paid_percentage' => $loan->total_amount > 0 ?
            round(($loan->amount_paid / $loan->total_amount) * 100, 2) : 0,
        'remaining_installments' => $loan->term_months - $loan->installments_paid,
        'next_payment_due_days' => $loan->next_payment_date ?
            now()->diffInDays($loan->next_payment_date, false) : null,
        'monthly_interest' => ($loan->balance * $loan->interest_rate) / (12 * 100),
        'total_penalty' => $loan->penalty_amount,
        'total_forced_savings' => $loan->total_forced_savings,
        'days_overdue' => $loan->days_overdue,

        // NEW: Installment-based stats
        'paid_installments' => $loan->installments->where('status', 'paid')->count(),
        'overdue_installments' => $loan->installments->where('status', 'overdue')->count(),
        'due_installments' => $loan->installments->where('status', 'due')->count(),
        'forced_savings_available' => $loan->forcedSavings->sum('buffer_available'),
    ];

    // Get loan settings for calculations
    $loanSettings = LoanSetting::getSettings();

    return view('head-office.loans.show', compact('loan', 'loanStats', 'loanSettings'));
    }

    // Approve loan (Head Office approval)
    public function approve(Request $request, Loan $loan)
    {
        if (!in_array($loan->status, ['submitted', 'under_review', 'pending_head_office'])) {
            return redirect()->back()
                ->with('error', 'Only submitted or under review loans can be approved.');
        }

        // Check if head office approval is needed
        if ($loan->approval_level_needed !== 'head_office') {
            return redirect()->back()
                ->with('error', 'This loan does not require head office approval.');
        }

        $validator = Validator::make($request->all(), [
            'approval_notes' => 'nullable|string|max:500',
            'approved_amount' => 'required|numeric|min:1000|max:' . $loan->principal_amount,
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Update loan with head office approval
            $loan->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approval_date' => now(),
                'approval_notes' => $request->approval_notes,
                'principal_amount' => $request->approved_amount,
            ]);

            // Recalculate loan details with new amount
            $loan->calculateLoanDetails();
            $loan->save();

            // Log head office approval
            LoanApprovalLog::logAction(
                $loan->id,
                auth()->id(),
                auth()->user()->role,
                LoanApprovalLog::ACTION_APPROVED,
                $request->approval_notes,
                LoanApprovalLog::APPROVAL_HEAD_OFFICE,
                ['approved_amount' => $request->approved_amount]
            );

            DB::commit();

            // Log activity
            auth()->user()->logActivity(
                'loan_approval',
                'Loan Approved (Head Office)',
                "Loan {$loan->loan_number} was approved by Head Office",
                [
                    'loan_id' => $loan->id,
                    'loan_number' => $loan->loan_number,
                    'member_id' => $loan->member_id,
                    'member_name' => $loan->member->full_name,
                    'amount' => $request->approved_amount,
                    'notes' => $request->approval_notes
                ],
                null,
                null,
                $loan
            );

            return redirect()->back()
                ->with('success', 'Loan approved successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error approving loan: ' . $e->getMessage());
        }
    }

    // Reject loan (Head Office rejection)
    public function reject(Request $request, Loan $loan)
    {
        if (!in_array($loan->status, ['submitted', 'under_review', 'pending_head_office'])) {
            return redirect()->back()
                ->with('error', 'Only submitted, under review, or pending head office loans can be rejected.');
        }

        // Check if head office approval is needed
        if ($loan->approval_level_needed !== 'head_office') {
            return redirect()->back()
                ->with('error', 'This loan does not require head office approval.');
        }

        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $loan->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
            ]);

            // Log head office rejection
            LoanApprovalLog::logAction(
                $loan->id,
                auth()->id(),
                auth()->user()->role,
                LoanApprovalLog::ACTION_REJECTED,
                $request->rejection_reason,
                LoanApprovalLog::APPROVAL_HEAD_OFFICE
            );

            DB::commit();

            // Log activity
            auth()->user()->logActivity(
                'loan_rejection',
                'Loan Rejected (Head Office)',
                "Loan {$loan->loan_number} was rejected by Head Office",
                [
                    'loan_id' => $loan->id,
                    'loan_number' => $loan->loan_number,
                    'member_id' => $loan->member_id,
                    'member_name' => $loan->member->full_name,
                    'reason' => $request->rejection_reason
                ],
                null,
                null,
                $loan
            );

            return redirect()->back()
                ->with('success', 'Loan rejected successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error rejecting loan: ' . $e->getMessage());
        }
    }

    // Request more information
    public function requestInfo(Request $request, Loan $loan)
    {
        if (!in_array($loan->status, ['submitted', 'under_review', 'pending_head_office'])) {
            return redirect()->back()
                ->with('error', 'Cannot request information for this loan status.');
        }

        $validator = Validator::make($request->all(), [
            'information_request' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $loan->update([
                'status' => 'under_review',
                'review_notes' => $loan->review_notes . "\n\nHead Office Request: " . $request->information_request . "\nDate: " . now()->format('Y-m-d H:i:s'),
            ]);

            // Log information request
            LoanApprovalLog::logAction(
                $loan->id,
                auth()->id(),
                auth()->user()->role,
                LoanApprovalLog::ACTION_REVIEWED,
                "Head Office requested more information: " . $request->information_request,
                LoanApprovalLog::APPROVAL_HEAD_OFFICE
            );

            DB::commit();

            return redirect()->back()
                ->with('success', 'Information request sent to branch.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error sending information request: ' . $e->getMessage());
        }
    }

    // Disburse loan (Head Office can also disburse)
    public function disburse(Request $request, Loan $loan)
{
    if ($loan->status !== 'approved') {
        return redirect()->back()
            ->with('error', 'Only approved loans can be disbursed.');
    }

    $validator = Validator::make($request->all(), [
        'disbursement_date' => 'required|date',
        'grace_period_days' => 'required|integer|min:0|max:30',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    try {
        DB::beginTransaction();

        $disbursementDate = Carbon::parse($request->disbursement_date);
        $gracePeriodEndDate = $disbursementDate->copy()->addDays($request->grace_period_days);
        $firstPaymentDate = $gracePeriodEndDate->copy()->addDay();

        $loan->update([
            'status' => 'disbursed',
            'disbursed_by' => auth()->id(),
            'disbursement_date' => $disbursementDate,
            'grace_period_days' => $request->grace_period_days,
            'grace_period_end_date' => $gracePeriodEndDate,
            'first_payment_date' => $firstPaymentDate,
            'next_payment_date' => $firstPaymentDate,
            'amount_disbursed' => $loan->principal_amount,
        ]);

        // Calculate maturity date
        $maturityDate = $firstPaymentDate->copy()->addMonths($loan->term_months);
        $loan->maturity_date = $maturityDate;
        $loan->save();

        // NEW: Generate installment schedule
        $loan->generateInstallmentSchedule();

        // Log disbursement
        LoanApprovalLog::logAction(
            $loan->id,
            auth()->id(),
            auth()->user()->role,
            LoanApprovalLog::ACTION_DISBURSED,
            "Loan disbursed with {$request->grace_period_days} days grace period",
            LoanApprovalLog::APPROVAL_HEAD_OFFICE,
            [
                'disbursement_date' => $disbursementDate->format('Y-m-d'),
                'grace_period_days' => $request->grace_period_days,
                'first_payment_date' => $firstPaymentDate->format('Y-m-d')
            ]
        );

        DB::commit();

        // Log activity
        auth()->user()->logActivity(
            'loan_disbursement',
            'Loan Disbursed (Head Office)',
            "Loan {$loan->loan_number} was disbursed by Head Office",
            [
                'loan_id' => $loan->id,
                'loan_number' => $loan->loan_number,
                'member_id' => $loan->member_id,
                'member_name' => $loan->member->full_name,
                'amount' => $loan->principal_amount,
                'disbursement_date' => $disbursementDate,
                'grace_period_days' => $request->grace_period_days
            ],
            null,
            null,
            $loan
        );

        return redirect()->back()
            ->with('success', 'Loan disbursed successfully with ' . $request->grace_period_days . ' days grace period. Installment schedule generated.');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', 'Error disbursing loan: ' . $e->getMessage());
    }
}

    // Show loan repayments
    public function repayments(Loan $loan)
    {
        $loan->load(['member', 'branch', 'loanProduct']);
        $repayments = $loan->repayments()->with(['recordedBy', 'verifiedBy'])->latest()->paginate(20);

        // Calculate repayment statistics
        $stats = [
            'total_paid' => $loan->amount_paid,
            'total_interest' => $loan->repayments()->sum('interest_amount'),
            'total_penalty' => $loan->repayments()->sum('penalty_amount'),
            'on_time_payments' => $loan->repayments()->where('payment_status', 'on_time')->count(),
            'late_payments' => $loan->repayments()->where('payment_status', 'late')->count(),
            'early_payments' => $loan->repayments()->where('payment_status', 'early')->count(),
            'forced_savings_total' => $loan->total_forced_savings,
        ];

        return view('head-office.loans.repayments', compact('loan', 'repayments', 'stats'));
    }

    // Show loan guarantors
    public function guarantors(Loan $loan)
    {
        $loan->load(['member', 'branch']);
        $guarantors = $loan->guarantorsList;

        return view('head-office.loans.guarantors', compact('loan', 'guarantors'));
    }

    // Show loan collaterals
    public function collaterals(Loan $loan)
    {
        $loan->load(['member', 'branch']);
        $collaterals = $loan->collaterals;

        return view('head-office.loans.collaterals', compact('loan', 'collaterals'));
    }

    // Show penalty waivers
    public function penaltyWaivers(Request $request)
    {
        $query = PenaltyWaiver::with(['loan', 'loan.member', 'approver'])
            ->where('approval_level', 'head_office')
            ->latest();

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
                });
            });
        }

        $waivers = $query->paginate(20);
        $totalWaived = PenaltyWaiver::where('approval_level', 'head_office')->sum('waived_amount');

        return view('head-office.loans.penalty-waivers', compact('waivers', 'totalWaived'));
    }

    // Approve penalty waiver
    public function approvePenaltyWaiver(Request $request, PenaltyWaiver $waiver)
    {
        if ($waiver->approval_level !== 'head_office') {
            return redirect()->back()
                ->with('error', 'This waiver does not require head office approval.');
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
            DB::beginTransaction();

            $waiver->update([
                'approved_by' => auth()->id(),
                'approval_notes' => $request->approval_notes,
            ]);

            // Update loan penalty amount
            $loan = $waiver->loan;
            $loan->penalty_amount -= $waiver->waived_amount;
            $loan->save();

            DB::commit();

            // Log activity
            auth()->user()->logActivity(
                'penalty_waiver_approval',
                'Penalty Waiver Approved',
                "Penalty waiver for loan {$loan->loan_number} was approved",
                [
                    'loan_id' => $loan->id,
                    'loan_number' => $loan->loan_number,
                    'member_id' => $loan->member_id,
                    'member_name' => $loan->member->full_name,
                    'waived_amount' => $waiver->waived_amount,
                    'notes' => $request->approval_notes
                ],
                null,
                null,
                $loan
            );

            return redirect()->back()
                ->with('success', 'Penalty waiver approved successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error approving penalty waiver: ' . $e->getMessage());
        }
    }

    // Show savings buffer transactions
    public function savingsBuffer(Loan $loan)
    {
        $loan->load(['member', 'branch']);
        $transactions = $loan->savingsBufferTransactions()->with(['user', 'processor'])->latest()->paginate(20);

        return view('head-office.loans.savings-buffer', compact('loan', 'transactions'));
    }

    // Show audit logs
    public function auditLogs(Request $request)
    {
        $query = LoanApprovalLog::with(['loan', 'user'])
            ->where('approval_level', 'head_office')
            ->latest();

        if ($request->has('loan_id')) {
            $query->where('loan_id', $request->loan_id);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('action')) {
            $query->where('action', $request->action);
        }

        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $logs = $query->paginate(20);

        return view('head-office.loans.audit-logs', compact('logs'));
    }

    // Loan portfolio statistics
    public function portfolio()
    {
        $stats = DB::table('loans')
            ->select([
                DB::raw('COUNT(*) as total_loans'),
                DB::raw('SUM(principal_amount) as total_portfolio'),
                DB::raw('SUM(balance) as total_outstanding'),
                DB::raw('SUM(amount_paid) as total_repaid'),
                DB::raw('SUM(total_forced_savings) as total_forced_savings'),
                DB::raw("COUNT(CASE WHEN status = 'active' THEN 1 END) as active_loans"),
                DB::raw("COUNT(CASE WHEN status = 'defaulted' THEN 1 END) as defaulted_loans"),
                DB::raw("COUNT(CASE WHEN days_overdue > 30 THEN 1 END) as overdue_loans"),
                DB::raw('AVG(principal_amount) as avg_loan_size'),
                DB::raw('AVG(interest_rate) as avg_interest_rate'),
            ])
            ->first();

        // Loans by status
        $loansByStatus = Loan::select('status', DB::raw('COUNT(*) as count, SUM(principal_amount) as total'))
            ->groupBy('status')
            ->get();

        // Loans by type
        $loansByType = Loan::select('loan_type', DB::raw('COUNT(*) as count, SUM(principal_amount) as total'))
            ->groupBy('loan_type')
            ->get();

        // Monthly disbursements (last 6 months)
        $monthlyDisbursements = Loan::select(
                DB::raw("DATE_FORMAT(disbursement_date, '%Y-%m') as month"),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(principal_amount) as total')
            )
            ->where('disbursement_date', '>=', now()->subMonths(6))
            ->whereNotNull('disbursement_date')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top branches by portfolio
        $topBranches = DB::table('loans')
            ->join('branches', 'loans.branch_id', '=', 'branches.id')
            ->select('branches.name', 'branches.branch_code',
                DB::raw('COUNT(loans.id) as loan_count'),
                DB::raw('SUM(loans.principal_amount) as total_portfolio'),
                DB::raw('SUM(loans.balance) as total_outstanding'),
                DB::raw('SUM(loans.total_forced_savings) as total_forced_savings')
            )
            ->groupBy('branches.id', 'branches.name', 'branches.branch_code')
            ->orderBy('total_portfolio', 'desc')
            ->limit(10)
            ->get();

        // Loan performance by product
        $performanceByProduct = Loan::select('loan_type',
                DB::raw('COUNT(*) as total_loans'),
                DB::raw('SUM(principal_amount) as total_disbursed'),
                DB::raw('SUM(balance) as total_outstanding'),
                DB::raw("COUNT(CASE WHEN status = 'defaulted' THEN 1 END) as defaulted_count"),
                DB::raw("ROUND((COUNT(CASE WHEN status = 'defaulted' THEN 1 END) * 100.0 / COUNT(*)), 2) as default_rate")
            )
            ->groupBy('loan_type')
            ->orderBy('total_disbursed', 'desc')
            ->get();

        return view('head-office.loans.portfolio', compact(
            'stats',
            'loansByStatus',
            'loansByType',
            'monthlyDisbursements',
            'topBranches',
            'performanceByProduct'
        ));
    }

    // Loan calculator
    public function calculator()
    {
        $loanProducts = LoanProduct::where('status', 'active')->get();
        $loanSettings = LoanSetting::getSettings();

        return view('head-office.loans.calculator', compact('loanProducts', 'loanSettings'));
    }

    // Calculate loan details
    public function calculate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'principal_amount' => 'required|numeric|min:1000',
            'interest_rate' => 'required|numeric|min:1|max:100',
            'term_months' => 'required|integer|min:1|max:60',
            'grace_period_days' => 'nullable|integer|min:0|max:30',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);
        }

        $principal = $request->principal_amount;
        $interestRate = $request->interest_rate;
        $termMonths = $request->term_months;
        $gracePeriodDays = $request->grace_period_days ?? 14;

        // Calculate loan details
        $totalInterest = ($principal * $interestRate * $termMonths) / (12 * 100);
        $totalAmount = $principal + $totalInterest;
        $monthlyInstallment = $totalAmount / $termMonths;

        // Calculate forced savings (5% of monthly installment)
        $forcedSavingsPerPayment = ($monthlyInstallment * 5) / 100;
        $totalForcedSavings = $forcedSavingsPerPayment * $termMonths;

        // Calculate dates
        $disbursementDate = now();
        $gracePeriodEndDate = $disbursementDate->copy()->addDays($gracePeriodDays);
        $firstPaymentDate = $gracePeriodEndDate->copy()->addDay();
        $maturityDate = $firstPaymentDate->copy()->addMonths($termMonths);

        return response()->json([
            'success' => true,
            'data' => [
                'principal_amount' => number_format($principal, 2),
                'interest_rate' => number_format($interestRate, 2) . '%',
                'term_months' => $termMonths,
                'total_interest' => number_format($totalInterest, 2),
                'total_amount' => number_format($totalAmount, 2),
                'monthly_installment' => number_format($monthlyInstallment, 2),
                'grace_period_days' => $gracePeriodDays,
                'grace_period_end_date' => $gracePeriodEndDate->format('M d, Y'),
                'first_payment_date' => $firstPaymentDate->format('M d, Y'),
                'maturity_date' => $maturityDate->format('M d, Y'),
                'forced_savings_per_payment' => number_format($forcedSavingsPerPayment, 2),
                'total_forced_savings' => number_format($totalForcedSavings, 2),
            ]
        ]);
    }

    // Export loans
    public function export($status)
    {
        $loans = Loan::with(['member', 'branch', 'loanProduct'])
            ->where('status', $status)
            ->get();

        // You can implement CSV or Excel export here
        // For now, return JSON
        return response()->json([
            'message' => 'Export functionality to be implemented',
            'count' => $loans->count(),
            'status' => $status
        ]);
    }

    // Generate loan statement
    public function statement(Loan $loan)
    {
        $loan->load(['member', 'branch', 'loanProduct', 'repayments']);

        $statement = [
            'loan' => $loan,
            'member' => $loan->member,
            'repayments' => $loan->repayments()->orderBy('payment_date')->get(),
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'outstanding_balance' => $loan->balance,
            'total_paid' => $loan->amount_paid,
            'remaining_installments' => $loan->term_months - $loan->installments_paid,
            'next_payment_due' => $loan->next_payment_date ? $loan->next_payment_date->format('M d, Y') : 'N/A',
            'total_forced_savings' => $loan->total_forced_savings,
            'total_penalty' => $loan->penalty_amount,
        ];

        // You can implement PDF generation here
        return response()->json($statement);
    }

    // Update loan settings
    public function updateSettings(Request $request)
    {
        // Debug: Check if request is reaching here
        Log::info('Update settings request received', $request->all());

        $validator = Validator::make($request->all(), [
            'grace_period_days' => 'required|integer|min:0|max:30',
            'forced_savings_percentage' => 'required|numeric|min:0|max:20',
            'branch_manager_limit' => 'required|numeric|min:100000',
            'head_office_limit' => 'required|numeric|min:1000000',
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed', $validator->errors()->toArray());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Log::info('Updating loan settings');
            $settings = LoanSetting::getSettings();
            $settings->update($request->all());

            // Log activity
            auth()->user()->logActivity(
                'loan_settings_update',
                'Loan Settings Updated',
                'Loan settings were updated by Head Office',
                $request->all(),
                null,
                null
            );

            Log::info('Settings updated successfully');
            return redirect()->back()
                ->with('success', 'Loan settings updated successfully.');

        } catch (\Exception $e) {
            Log::error('Error updating settings: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error updating settings: ' . $e->getMessage());
        }
    }

    // ========== NEW SACCO-SPECIFIC METHODS ==========

    /**
     * SACCO Dashboard with Portfolio at Risk (PAR) calculation
     */
    public function saccoDashboard()
    {
        // Portfolio at Risk (PAR > 30 days) - CRITICAL FOR SACCOs
        $par30 = Loan::where('days_overdue', '>', 30)
            ->whereIn('status', [Loan::STATUS_ACTIVE, Loan::STATUS_DISBURSED])
            ->sum('balance');

        $totalPortfolio = Loan::whereIn('status', [Loan::STATUS_ACTIVE, Loan::STATUS_DISBURSED])
            ->sum('balance');

        $parRate = $totalPortfolio > 0 ? ($par30 / $totalPortfolio) * 100 : 0;

        // Forced Savings Growth
        $currentMonthForcedSavings = Loan::whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('total_forced_savings');

        $lastMonthForcedSavings = Loan::whereMonth('updated_at', now()->subMonth()->month)
            ->whereYear('updated_at', now()->subMonth()->year)
            ->sum('total_forced_savings');

        $forcedSavingsGrowth = $lastMonthForcedSavings > 0
            ? (($currentMonthForcedSavings - $lastMonthForcedSavings) / $lastMonthForcedSavings) * 100
            : 0;

        // Savings Buffer Usage
        $savingsBufferUsed = SavingsBufferTransaction::sum('amount');
        $savingsBufferUsers = SavingsBufferTransaction::distinct('user_id')->count('user_id');

        // Loan Approvals by Level
        $branchApprovals = Loan::where('approval_level_needed', 'branch')
            ->where('status', 'approved')
            ->count();

        $headOfficeApprovals = Loan::where('approval_level_needed', 'head_office')
            ->where('status', 'approved')
            ->count();

        // Recent Activities
        $recentLoans = Loan::with(['member', 'branch'])
            ->latest()
            ->take(10)
            ->get();

        $recentPenaltyWaivers = PenaltyWaiver::with(['loan.member'])
            ->where('approval_level', 'head_office')
            ->latest()
            ->take(10)
            ->get();

        $pendingHeadOfficeApprovals = Loan::where('status', 'pending_head_office')
            ->where('approval_level_needed', 'head_office')
            ->count();

        return view('head-office.loans.sacco-dashboard', compact(
            'par30', 'parRate', 'totalPortfolio',
            'currentMonthForcedSavings', 'forcedSavingsGrowth',
            'savingsBufferUsed', 'savingsBufferUsers',
            'branchApprovals', 'headOfficeApprovals',
            'recentLoans', 'recentPenaltyWaivers', 'pendingHeadOfficeApprovals'
        ));
    }

    /**
     * Manage guarantor contacts for loans 30+ days overdue
     */
    public function overdueGuarantorContacts(Request $request)
    {
        $query = Guarantor::with(['loan.member', 'loan.branch', 'member'])
            ->whereHas('loan', function($q) {
                $q->where('days_overdue', '>=', 30)
                  ->whereIn('status', [Loan::STATUS_ACTIVE, Loan::STATUS_DISBURSED]);
            })
            ->latest();

        if ($request->has('branch_id')) {
            $query->whereHas('loan', function($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }

        if ($request->has('contact_status')) {
            $query->where('contact_status', $request->contact_status);
        }

        $guarantors = $query->paginate(20);
        $branches = Branch::where('status', 'active')->get();

        return view('head-office.loans.overdue-guarantor-contacts', compact('guarantors', 'branches'));
    }

    /**
     * Update guarantor contact status
     */
    public function updateGuarantorContact(Request $request, Guarantor $guarantor)
    {
        $validator = Validator::make($request->all(), [
            'contact_status' => 'required|in:contacted,unreachable,refused,resolved',
            'contact_notes' => 'required|string|max:500',
            'next_contact_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $guarantor->update([
            'contact_status' => $request->contact_status,
            'contact_notes' => $request->contact_notes,
            'next_contact_date' => $request->next_contact_date,
            'last_contact_date' => now(),
            'contacted_by' => auth()->id(),
        ]);

        // Log activity
        auth()->user()->logActivity(
            'guarantor_contact',
            'Guarantor Contact Updated',
            "Updated contact status for guarantor on loan {$guarantor->loan->loan_number}",
            [
                'guarantor_id' => $guarantor->id,
                'loan_id' => $guarantor->loan_id,
                'loan_number' => $guarantor->loan->loan_number,
                'contact_status' => $request->contact_status,
                'notes' => $request->contact_notes
            ]
        );

        return redirect()->back()
            ->with('success', 'Guarantor contact status updated successfully.');
    }

    /**
     * Forced Savings Report
     */
    public function forcedSavingsReport(Request $request)
    {
        $query = Loan::with(['member', 'branch'])
            ->where('total_forced_savings', '>', 0)
            ->latest();

        if ($request->has('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->has('month')) {
            $month = Carbon::parse($request->month);
            $query->whereMonth('updated_at', $month->month)
                  ->whereYear('updated_at', $month->year);
        }

        $loans = $query->paginate(20);

        // Statistics
        $stats = [
            'total_forced_savings' => Loan::sum('total_forced_savings'),
            'avg_forced_savings_per_loan' => Loan::where('total_forced_savings', '>', 0)->avg('total_forced_savings'),
            'total_members_with_forced_savings' => Loan::where('total_forced_savings', '>', 0)->distinct('member_id')->count('member_id'),
        ];

        $branches = Branch::where('status', 'active')->get();

        return view('head-office.loans.forced-savings-report', compact('loans', 'stats', 'branches'));
    }

    /**
     * Savings Buffer Report
     */
    public function savingsBufferReport(Request $request)
    {
        $query = SavingsBufferTransaction::with(['loan.member', 'loan.branch', 'processor'])
            ->latest();

        if ($request->has('branch_id')) {
            $query->whereHas('loan', function($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            });
        }

        if ($request->has('month')) {
            $month = Carbon::parse($request->month);
            $query->whereMonth('created_at', $month->month)
                  ->whereYear('created_at', $month->year);
        }

        $transactions = $query->paginate(20);

        // Statistics
        $stats = [
            'total_buffer_used' => SavingsBufferTransaction::sum('amount'),
            'avg_buffer_per_loan' => Loan::where('total_forced_savings', '>', 0)->avg('total_forced_savings'),
            'members_using_buffer' => SavingsBufferTransaction::distinct('user_id')->count('user_id'),
        ];

        $branches = Branch::where('status', 'active')->get();

        return view('head-office.loans.savings-buffer-report', compact('transactions', 'stats', 'branches'));
    }

    /**
     * Approve loan with forced savings option
     */
    public function approveWithForcedSavings(Request $request, Loan $loan)
    {
        if (!in_array($loan->status, ['submitted', 'under_review', 'pending_head_office'])) {
            return redirect()->back()
                ->with('error', 'Only submitted or under review loans can be approved.');
        }

        // Check if head office approval is needed
        if ($loan->approval_level_needed !== 'head_office') {
            return redirect()->back()
                ->with('error', 'This loan does not require head office approval.');
        }

        $validator = Validator::make($request->all(), [
            'approval_notes' => 'nullable|string|max:500',
            'approved_amount' => 'required|numeric|min:1000|max:' . $loan->principal_amount,
            'forced_savings_percentage' => 'nullable|numeric|min:0|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Update loan with head office approval
            $loan->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approval_date' => now(),
                'approval_notes' => $request->approval_notes,
                'principal_amount' => $request->approved_amount,
            ]);

            // Recalculate loan details with new amount
            $loan->calculateLoanDetails();

            // If custom forced savings percentage provided, update settings
            if ($request->filled('forced_savings_percentage')) {
                $settings = LoanSetting::getSettings();
                $settings->forced_savings_percentage = $request->forced_savings_percentage;
                $settings->save();
            }

            $loan->save();

            // Log head office approval
            LoanApprovalLog::logAction(
                $loan->id,
                auth()->id(),
                auth()->user()->role,
                LoanApprovalLog::ACTION_APPROVED,
                $request->approval_notes,
                LoanApprovalLog::APPROVAL_HEAD_OFFICE,
                [
                    'approved_amount' => $request->approved_amount,
                    'forced_savings_percentage' => $request->forced_savings_percentage
                ]
            );

            DB::commit();

            // Log activity
            auth()->user()->logActivity(
                'loan_approval',
                'Loan Approved (Head Office)',
                "Loan {$loan->loan_number} was approved by Head Office",
                [
                    'loan_id' => $loan->id,
                    'loan_number' => $loan->loan_number,
                    'member_id' => $loan->member_id,
                    'member_name' => $loan->member->full_name,
                    'amount' => $request->approved_amount,
                    'notes' => $request->approval_notes
                ],
                null,
                null,
                $loan
            );

            return redirect()->back()
                ->with('success', 'Loan approved successfully with forced savings configuration.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error approving loan: ' . $e->getMessage());
        }
    }

    /**
     * Update system configuration with all SACCO settings
     */
    public function updateSaccoSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'grace_period_days' => 'required|integer|min:0|max:60',
            'forced_savings_percentage' => 'required|numeric|min:0|max:20',
            'branch_manager_limit' => 'required|numeric|min:100000',
            'head_office_limit' => 'required|numeric|min:1000000',
            'penalty_percentage' => 'required|numeric|min:0|max:50',
            'min_savings_buffer' => 'required|numeric|min:0',
            'branch_manager_waiver_limit' => 'required|numeric|min:0',
            'guarantor_contact_days' => 'required|integer|min:1|max:90',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $settings = LoanSetting::getSettings();
            $settings->update($request->all());

            // Log activity
            auth()->user()->logActivity(
                'sacco_settings_update',
                'SACCO Settings Updated',
                'SACCO loan settings were updated by Head Office',
                $request->all()
            );

            return redirect()->back()
                ->with('success', 'SACCO settings updated successfully.');

        } catch (\Exception $e) {
            Log::error('SACCO settings update failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error updating SACCO settings: ' . $e->getMessage());
        }
    }

    /**
     * Process bulk penalty waivers for genuine hardship cases
     */
    public function bulkPenaltyWaivers(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'loan_ids' => 'required|array',
            'loan_ids.*' => 'exists:loans,id',
            'waiver_type' => 'required|in:full,partial,percentage',
            'waiver_amount' => 'required_if:waiver_type,partial|nullable|numeric|min:0',
            'waiver_percentage' => 'required_if:waiver_type,percentage|nullable|numeric|min:0|max:100',
            'reason' => 'required|string|max:255',
            'reason_details' => 'nullable|string|max:1000',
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
            $failedLoans = [];

            foreach ($request->loan_ids as $loanId) {
                try {
                    $loan = Loan::findOrFail($loanId);

                    // Calculate waiver amount
                    $waiverAmount = 0;
                    switch ($request->waiver_type) {
                        case 'full':
                            $waiverAmount = $loan->penalty_amount;
                            break;
                        case 'partial':
                            $waiverAmount = min($request->waiver_amount, $loan->penalty_amount);
                            break;
                        case 'percentage':
                            $waiverAmount = $loan->penalty_amount * ($request->waiver_percentage / 100);
                            break;
                    }

                    if ($waiverAmount > 0) {
                        // Create penalty waiver
                        PenaltyWaiver::create([
                            'loan_id' => $loan->id,
                            'original_penalty' => $loan->penalty_amount,
                            'waived_amount' => $waiverAmount,
                            'remaining_penalty' => $loan->penalty_amount - $waiverAmount,
                            'waiver_type' => $request->waiver_type,
                            'reason' => $request->reason,
                            'reason_details' => $request->reason_details,
                            'approved_by' => auth()->id(),
                            'approval_level' => 'head_office',
                            'approval_notes' => $request->approval_notes,
                        ]);

                        // Update loan penalty
                        $loan->penalty_amount -= $waiverAmount;
                        $loan->save();

                        $successCount++;
                    }

                } catch (\Exception $e) {
                    $failedLoans[] = $loan->loan_number . ' (' . $e->getMessage() . ')';
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Processed {$successCount} penalty waivers successfully",
                'failed' => $failedLoans
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Bulk penalty waiver failed: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Export SACCO reports
     */
    public function exportSaccoReport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'report_type' => 'required|in:par,forced_savings,savings_buffer,guarantor_contacts',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $query = null;
        $filename = '';

        switch ($request->report_type) {
            case 'par':
                $query = Loan::with(['member', 'branch'])
                    ->where('days_overdue', '>', 30)
                    ->whereIn('status', [Loan::STATUS_ACTIVE, Loan::STATUS_DISBURSED]);
                $filename = 'par_report_' . now()->format('Ymd_His') . '.csv';
                break;

            case 'forced_savings':
                $query = Loan::with(['member', 'branch'])
                    ->where('total_forced_savings', '>', 0);
                $filename = 'forced_savings_report_' . now()->format('Ymd_His') . '.csv';
                break;

            case 'savings_buffer':
                $query = SavingsBufferTransaction::with(['loan.member', 'loan.branch', 'processor']);
                $filename = 'savings_buffer_report_' . now()->format('Ymd_His') . '.csv';
                break;

            case 'guarantor_contacts':
                $query = Guarantor::with(['loan.member', 'loan.branch', 'member'])
                    ->whereHas('loan', function($q) {
                        $q->where('days_overdue', '>=', 30);
                    });
                $filename = 'guarantor_contacts_report_' . now()->format('Ymd_His') . '.csv';
                break;
        }

        if ($request->filled('branch_id')) {
            if ($request->report_type === 'savings_buffer') {
                $query->whereHas('loan', function($q) use ($request) {
                    $q->where('branch_id', $request->branch_id);
                });
            } else {
                $query->where('branch_id', $request->branch_id);
            }
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $data = $query->get();

        // Return download response (implement based on your export library)
        return response()->json([
            'message' => 'SACCO report export ready',
            'filename' => $filename,
            'count' => $data->count(),
            'type' => $request->report_type
        ]);
    }


    /**
 * Bulk disburse loans
 */
public function bulkDisburse(Request $request)
{
    $validator = Validator::make($request->all(), [
        'loan_ids' => 'required|array',
        'loan_ids.*' => 'exists:loans,id',
        'disbursement_date' => 'required|date',
        'grace_period_days' => 'required|integer|min:0|max:30',
        'disbursement_method' => 'required|in:cash,bank_transfer,mobile_money,check,sacco_account',
        'transaction_reference' => 'nullable|string|max:100',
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

                // Check if loan can be disbursed
                if ($loan->status !== 'approved') {
                    $failedLoans[] = $loan->loan_number . ' (Not approved)';
                    continue;
                }

                // Disburse the loan
                $disbursementDate = Carbon::parse($request->disbursement_date);
                $gracePeriodEndDate = $disbursementDate->copy()->addDays($request->grace_period_days);
                $firstPaymentDate = $gracePeriodEndDate->copy()->addDay();

                $loan->update([
                    'status' => 'disbursed',
                    'disbursed_by' => auth()->id(),
                    'disbursement_date' => $disbursementDate,
                    'grace_period_days' => $request->grace_period_days,
                    'grace_period_end_date' => $gracePeriodEndDate,
                    'first_payment_date' => $firstPaymentDate,
                    'next_payment_date' => $firstPaymentDate,
                    'amount_disbursed' => $loan->principal_amount,
                    'disbursement_method' => $request->disbursement_method,
                    'disbursement_reference' => $request->transaction_reference,
                ]);

                // NEW: Generate installment schedule
                $loan->generateInstallmentSchedule();

                // Log disbursement
                LoanApprovalLog::logAction(
                    $loan->id,
                    auth()->id(),
                    auth()->user()->role,
                    LoanApprovalLog::ACTION_DISBURSED,
                    "Loan disbursed via bulk operation",
                    LoanApprovalLog::APPROVAL_HEAD_OFFICE
                );

                $successCount++;

            } catch (\Exception $e) {
                $failedLoans[] = $loan->loan_number . ' (' . $e->getMessage() . ')';
            }
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => "Successfully disbursed {$successCount} loan(s) with installment schedules",
            'failed' => $failedLoans
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Bulk disbursement failed: ' . $e->getMessage()
        ]);
    }
}
/**
 * Bulk send notifications
 */
public function bulkNotify(Request $request)
{
    $validator = Validator::make($request->all(), [
        'loan_ids' => 'required|array',
        'loan_ids.*' => 'exists:loans,id',
        'notification_type' => 'required|in:approval,disbursement,reminder,overdue',
        'message' => 'required|string|max:500',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ]);
    }

    $successCount = 0;
    $failedLoans = [];

    foreach ($request->loan_ids as $loanId) {
        try {
            $loan = Loan::with('member')->findOrFail($loanId);

            // Log notification (in real system, you'd send SMS/Email here)
            Log::info('Bulk notification sent', [
                'loan_id' => $loan->id,
                'loan_number' => $loan->loan_number,
                'member_id' => $loan->member_id,
                'member_name' => $loan->member->full_name,
                'notification_type' => $request->notification_type,
                'message' => $request->message,
                'sent_by' => auth()->id(),
                'sent_at' => now(),
            ]);

            $successCount++;

        } catch (\Exception $e) {
            $failedLoans[] = $loan->loan_number . ' (' . $e->getMessage() . ')';
        }
    }

    return response()->json([
        'success' => true,
        'message' => "Notifications sent for {$successCount} loan(s)",
        'failed' => $failedLoans
    ]);
}

/**
 * Create repayment (you mentioned this route exists but method might be missing)
 */
public function createRepayment(Loan $loan)
{
    return view('head-office.loans.repayments.create', compact('loan'));
}

/**
 * Store repayment
 */
public function storeRepayment(Request $request, Loan $loan)
{
    $validator = Validator::make($request->all(), [
        'amount' => 'required|numeric|min:1000',
        'payment_date' => 'required|date',
        'payment_method' => 'required|in:cash,bank_transfer,mobile_money,check',
        'receipt_number' => 'required|string|max:50|unique:repayments',
        'reference_number' => 'nullable|string|max:100',
        'notes' => 'nullable|string|max:500',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    try {
        DB::beginTransaction();

        // Create repayment logic here
        // You'll need to create the repayment record

        DB::commit();

        return redirect()->route('head-office.loans.repayments', $loan->id)
            ->with('success', 'Repayment recorded successfully.');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', 'Error recording repayment: ' . $e->getMessage());
    }
}

public function exportApproved(Request $request)
{
    $query = Loan::with(['member', 'branch', 'loanProduct', 'approvedBy'])
        ->where('status', 'approved')
        ->latest();

    // Apply filters from request
    if ($request->has('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('loan_number', 'like', "%{$search}%")
              ->orWhereHas('member', function($q2) use ($search) {
                  $q2->where('first_name', 'like', "%{$search}%")
                     ->orWhere('last_name', 'like', "%{$search}%")
                     ->orWhere('member_number', 'like', "%{$search}%");
              });
        });
    }

    // Apply branch filter
    if ($request->has('branch_id')) {
        $query->where('branch_id', $request->branch_id);
    }

    // Apply approval days filter
    if ($request->has('approval_days')) {
        $daysFilter = $request->approval_days;
        if ($daysFilter === '0-3') {
            $query->whereDate('approval_date', '>=', now()->subDays(3));
        } elseif ($daysFilter === '4-7') {
            $query->whereBetween('approval_date', [now()->subDays(7), now()->subDays(4)]);
        } elseif ($daysFilter === '7+') {
            $query->whereDate('approval_date', '<', now()->subDays(7));
        }
    }

    // Apply loan type filter
    if ($request->has('loan_type')) {
        $query->where('loan_type', $request->loan_type);
    }

    $loans = $query->get();

    // Determine export format
    $format = $request->get('format', 'csv');

    // Return CSV export
    if ($format === 'csv') {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="approved_loans_' . now()->format('Ymd_His') . '.csv"',
        ];

        $callback = function() use ($loans) {
            $file = fopen('php://output', 'w');

            // Add headers
            fputcsv($file, [
                'Loan Number', 'Member Name', 'Member Number', 'Branch',
                'Principal Amount', 'Interest Rate', 'Term (Months)',
                'Monthly Installment', 'Approved By', 'Approval Date',
                'Days Since Approval', 'Loan Type', 'Forced Savings %'
            ]);

            // Add data rows
            foreach ($loans as $loan) {
                fputcsv($file, [
                    $loan->loan_number,
                    $loan->member->full_name,
                    $loan->member->member_number,
                    $loan->branch->name,
                    $loan->principal_amount,
                    $loan->interest_rate,
                    $loan->term_months,
                    $loan->monthly_installment,
                    $loan->approvedBy->full_name ?? 'N/A',
                    $loan->approval_date ? $loan->approval_date->format('Y-m-d') : 'N/A',
                    $loan->approval_date ? now()->diffInDays($loan->approval_date) : 'N/A',
                    $loan->loan_type,
                    $loan->forced_savings_percentage
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // For Excel format - redirect to CSV for now
    if ($format === 'excel') {
        $request->merge(['format' => 'csv']);
        return $this->exportApproved($request);
    }

    // For PDF format - show message
    if ($format === 'pdf') {
        return back()->with('info', 'PDF export feature is coming soon. For now, please use CSV export.');
    }

    // Default fallback
    return back()->with('error', 'Unsupported export format: ' . $format);
}


private function calculateActiveLoanStats($loans)
{
    // Get all active loans for calculations
    $allActiveLoans = Loan::where('status', 'active')->get();

    // Calculate basic stats
    $stats = [
        'total_outstanding' => $allActiveLoans->sum('balance'),
        'due_this_month' => $allActiveLoans->where('next_payment_date', '>=', now()->startOfMonth())
            ->where('next_payment_date', '<=', now()->endOfMonth())
            ->count(),
        'at_risk' => $allActiveLoans->where('days_overdue', '>', 30)->count(),

        // Performance breakdown
        'performing_loans' => $allActiveLoans->where('days_overdue', '<=', 0)->count(),
        'watch_loans' => $allActiveLoans->whereBetween('days_overdue', [1, 30])->count(),
        'risk_loans' => $allActiveLoans->whereBetween('days_overdue', [31, 60])->count(),
        'critical_loans' => $allActiveLoans->where('days_overdue', '>', 60)->count(),

        // Additional portfolio metrics
        'total_portfolio_value' => $allActiveLoans->sum('principal_amount'),
        'collection_efficiency' => $allActiveLoans->sum('principal_amount') > 0 ?
            round(($allActiveLoans->sum('amount_paid') / $allActiveLoans->sum('principal_amount')) * 100, 1) : 0,
        'par_30' => $allActiveLoans->sum('principal_amount') > 0 ?
            round(($allActiveLoans->where('days_overdue', '>', 30)->sum('balance') / $allActiveLoans->sum('principal_amount')) * 100, 1) : 0,
    ];

    return $stats;
}


/**
 * Send notification/reminder for a loan
 */
public function sendNotification(Request $request, Loan $loan)
{
    $validator = Validator::make($request->all(), [
        'notification_type' => 'required|in:reminder,overdue,custom',
        'message' => 'required|string|max:500',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ]);
    }

    try {
        // Log notification (in real app, send SMS/email)
        Log::info('Loan notification sent', [
            'loan_id' => $loan->id,
            'loan_number' => $loan->loan_number,
            'member_id' => $loan->member_id,
            'notification_type' => $request->notification_type,
            'message' => $request->message,
            'sent_by' => auth()->id(),
            'sent_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification sent successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to send notification: ' . $e->getMessage()
        ]);
    }
}

/**
 * Quick send reminder
 */
public function sendReminder(Request $request, Loan $loan)
{
    try {
        // Send reminder logic here

        return response()->json([
            'success' => true,
            'message' => 'Reminder sent successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to send reminder: ' . $e->getMessage()
        ]);
    }
}

/**
 * Store penalty waiver
 */
public function storePenaltyWaiver(Request $request)
{
    $validator = Validator::make($request->all(), [
        'loan_id' => 'required|exists:loans,id',
        'waiver_type' => 'required|in:full,partial,percentage',
        'waived_amount' => 'required|numeric|min:0',
        'reason' => 'required|string|max:500',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    try {
        DB::beginTransaction();

        $loan = Loan::findOrFail($request->loan_id);

        // Check if waiver amount is valid
        if ($request->waived_amount > $loan->penalty_amount) {
            throw new \Exception('Waiver amount cannot exceed penalty amount');
        }

        // Create penalty waiver
        PenaltyWaiver::create([
            'loan_id' => $loan->id,
            'original_penalty' => $loan->penalty_amount,
            'waived_amount' => $request->waived_amount,
            'remaining_penalty' => $loan->penalty_amount - $request->waived_amount,
            'waiver_type' => $request->waiver_type,
            'reason' => $request->reason,
            'approved_by' => auth()->id(),
            'approval_level' => 'head_office',
        ]);

        // Update loan penalty
        $loan->penalty_amount -= $request->waived_amount;
        $loan->save();

        DB::commit();

        return redirect()->back()
            ->with('success', 'Penalty waiver submitted successfully.');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', 'Error submitting penalty waiver: ' . $e->getMessage());
    }
}
}
