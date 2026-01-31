<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Loan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'member_id',
        'loan_number',
        'loan_type',
        'principal_amount',
        'interest_rate',
        'loan_product_id',
        'total_amount',
        'amount_disbursed',
        'amount_paid',
        'balance',
        'term_months',
        'monthly_installment',
        'application_date',
        'approval_date',
        'disbursement_date',
        'first_payment_date',
        'maturity_date',
        'status',
        'reviewed_by',
        'approved_by',
        'disbursed_by',
        'review_notes',
        'approval_notes',
        'rejection_reason',
        'branch_id',
        'guarantors',
        'installments_paid',
        'installments_missed',
        'last_payment_date',
        'next_payment_date',
        'penalty_amount',
        'days_overdue',
        'grace_period_days',
        'grace_period_end_date',
        'total_forced_savings',
        'approval_level_needed',
        'branch_manager_id',
        'created_by',
    ];

    protected $casts = [
        'principal_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'amount_disbursed' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'balance' => 'decimal:2',
        'monthly_installment' => 'decimal:2',
        'application_date' => 'date',
        'approval_date' => 'date',
        'disbursement_date' => 'date',
        'first_payment_date' => 'date',
        'maturity_date' => 'date',
        'last_payment_date' => 'date',
        'next_payment_date' => 'date',
        'penalty_amount' => 'decimal:2',
        'guarantors' => 'array',
        'grace_period_end_date' => 'date',
        'total_forced_savings' => 'decimal:2',
    ];

    // Constants
    const TYPE_EMERGENCY = 'emergency';
    const TYPE_EDUCATION = 'education';
    const TYPE_BUSINESS = 'business';
    const TYPE_DEVELOPMENT = 'development';
    const TYPE_AGRICULTURE = 'agriculture';
    const TYPE_PERSONAL = 'personal';

    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_PENDING_HEAD_OFFICE = 'pending_head_office';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_DISBURSED = 'disbursed';
    const STATUS_ACTIVE = 'active';
    const STATUS_COMPLETED = 'completed';
    const STATUS_DEFAULTED = 'defaulted';

    const APPROVAL_BRANCH = 'branch';
    const APPROVAL_HEAD_OFFICE = 'head_office';

    // ========== RELATIONSHIPS ==========
    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function loanProduct()
    {
        return $this->belongsTo(LoanProduct::class);
    }

    public function repayments()
    {
        return $this->hasMany(LoanRepayment::class);
    }

    public function guarantorsList()
    {
        return $this->hasMany(Guarantor::class);
    }

    public function collaterals()
    {
        return $this->hasMany(Collateral::class);
    }

    public function penaltyWaivers()
    {
        return $this->hasMany(PenaltyWaiver::class);
    }

    public function savingsBufferTransactions()
    {
        return $this->hasMany(SavingsBufferTransaction::class);
    }

    public function approvalLogs()
    {
        return $this->hasMany(LoanApprovalLog::class);
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function disbursedBy()
    {
        return $this->belongsTo(User::class, 'disbursed_by');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function branchManager()
    {
        return $this->belongsTo(User::class, 'branch_manager_id');
    }

    // ========== SCOPES ==========
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', [self::STATUS_SUBMITTED, self::STATUS_UNDER_REVIEW, self::STATUS_PENDING_HEAD_OFFICE]);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeDisbursed($query)
    {
        return $query->where('status', self::STATUS_DISBURSED);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', self::STATUS_ACTIVE)
            ->where('next_payment_date', '<', now())
            ->where('balance', '>', 0);
    }

    public function scopeForMember($query, $memberId)
    {
        return $query->where('member_id', $memberId);
    }

    public function scopeForBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeNeedsHeadOfficeApproval($query)
    {
        return $query->where('approval_level_needed', self::APPROVAL_HEAD_OFFICE);
    }

    public function scopeOverdueByDays($query, $days = 30)
    {
        return $query->where('days_overdue', '>=', $days)
            ->whereIn('status', [self::STATUS_ACTIVE, self::STATUS_DISBURSED]);
    }

    // ========== CRITICAL BUSINESS LOGIC METHODS (UPDATED) ==========

    /**
     * Calculate loan details (principal + interest)
     */
    public function calculateLoanDetails()
    {
        // Calculate total amount (principal + interest)
        $interest = ($this->principal_amount * $this->interest_rate * $this->term_months) / (12 * 100);
        $this->total_amount = $this->principal_amount + $interest;

        // Calculate monthly installment
        $this->monthly_installment = $this->total_amount / $this->term_months;

        // Set maturity date
        if ($this->first_payment_date) {
            $this->maturity_date = $this->first_payment_date->copy()->addMonths($this->term_months);
        }

        // Initialize balance
        $this->balance = $this->total_amount;

        return $this;
    }

    /**
     * Submit loan for review
     */
    public function submitForReview()
    {
        // Determine approval level based on amount
        $this->determineApprovalLevel();

        $status = $this->approval_level_needed === self::APPROVAL_HEAD_OFFICE
            ? self::STATUS_PENDING_HEAD_OFFICE
            : self::STATUS_SUBMITTED;

        $this->update([
            'status' => $status,
            'application_date' => now(),
        ]);

        return $this;
    }

    /**
     * Determine approval level needed based on amount
     */
    public function determineApprovalLevel()
    {
        $settings = LoanSetting::getSettings();

        if ($this->principal_amount <= $settings->branch_manager_limit) {
            $this->approval_level_needed = self::APPROVAL_BRANCH;
        } else {
            $this->approval_level_needed = self::APPROVAL_HEAD_OFFICE;
        }

        return $this->approval_level_needed;
    }

    /**
     * Disburse loan with grace period (14 days default from workflow)
     */
    public function disburse($disbursedById, $disbursementDate = null, $gracePeriodDays = null)
    {
        $settings = LoanSetting::getSettings();
        $graceDays = $gracePeriodDays ?? $settings->grace_period_days;

        $disbursementDate = $disbursementDate ?? now();

        $this->update([
            'status' => self::STATUS_DISBURSED,
            'disbursed_by' => $disbursedById,
            'disbursement_date' => $disbursementDate,
            'amount_disbursed' => $this->principal_amount,
            'grace_period_days' => $graceDays,
            'grace_period_end_date' => $disbursementDate->copy()->addDays($graceDays),
        ]);

        // Schedule first payment after grace period (grace period + 1 day)
        $firstPaymentDate = $disbursementDate->copy()->addDays($graceDays + 1);
        $this->update([
            'first_payment_date' => $firstPaymentDate,
            'next_payment_date' => $firstPaymentDate,
            'status' => self::STATUS_ACTIVE,
        ]);

        // Calculate maturity date
        $this->maturity_date = $firstPaymentDate->copy()->addMonths($this->term_months);
        $this->save();

        return $this;
    }

    /**
     * RECORD REPAYMENT WITH FORCED SAVINGS (5% goes to savings)
     * This is the CRITICAL method that implements SACCO workflow
     */
    public function recordRepayment($amount, User $treasurer, $paymentMethod, $referenceNumber = null, $notes = null)
    {
        // Validate treasurer can collect repayments
        if (!$treasurer->canRecordLoanRepayment()) {
            throw new \Exception('Only treasurers can record loan repayments');
        }

        // Validate mobile treasurer branch
        if ($treasurer->isMobileTreasurer() && $treasurer->branch_id !== $this->branch_id) {
            throw new \Exception('Mobile treasurers can only collect payments for loans from their assigned branch');
        }

        // Get SACCO settings
        $settings = LoanSetting::getSettings();

        // Calculate days late
        $dueDate = $this->next_payment_date;
        $daysLate = max(0, now()->diffInDays($dueDate, false) * -1);

        // Calculate penalty if late (5% of due amount as per workflow)
        $penaltyAmount = 0;
        if ($daysLate > 0) {
            $penaltyAmount = $this->monthly_installment * ($settings->penalty_percentage / 100);
        }

        // Calculate forced savings (5% of payment amount as per workflow)
        $forcedSavings = $amount * ($settings->forced_savings_percentage / 100);

        // Calculate interest for this period
        $interestAmount = ($this->balance * $this->interest_rate / 12 / 100);

        // Calculate principal (after removing forced savings, interest, and penalty)
        $principalAmount = $amount - $forcedSavings - $interestAmount - $penaltyAmount;

        if ($principalAmount < 0) {
            throw new \Exception('Payment amount is insufficient to cover interest, penalty, and forced savings');
        }

        // Generate receipt number
        $receiptNumber = 'LR-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

        // Create repayment record WITH FORCED SAVINGS FIELD
        $repayment = LoanRepayment::create([
            'loan_id' => $this->id,
            'member_id' => $this->member_id,
            'receipt_number' => $receiptNumber,
            'amount' => $amount,
            'principal_amount' => $principalAmount,
            'interest_amount' => $interestAmount,
            'penalty_amount' => $penaltyAmount,
            'forced_savings_amount' => $forcedSavings, // NEW: Track forced savings
            'payment_date' => now(),
            'payment_method' => $paymentMethod,
            'reference_number' => $referenceNumber,
            'recorded_by' => $treasurer->id,
            'branch_id' => $treasurer->branch_id,
            'recorded_location' => $treasurer->isMobileTreasurer() ? LoanRepayment::LOCATION_MOBILE : LoanRepayment::LOCATION_BRANCH,
            'installment_number' => $this->installments_paid + 1,
            'due_date' => $dueDate,
            'payment_status' => $daysLate == 0 ? LoanRepayment::PAYMENT_STATUS_ON_TIME :
                               ($daysLate < 0 ? LoanRepayment::PAYMENT_STATUS_EARLY : LoanRepayment::PAYMENT_STATUS_LATE),
            'days_late' => $daysLate,
            'balance_before' => $this->balance,
            'balance_after' => $this->balance - $principalAmount,
            'status' => LoanRepayment::STATUS_VERIFIED,
            'verified_by' => $treasurer->id,
            'verified_at' => now(),
            'notes' => $notes ?? "Recorded by {$treasurer->full_name}",
        ]);

        // Update loan details
        $this->amount_paid += ($principalAmount + $interestAmount); // Exclude forced savings from loan repayment
        $this->balance -= $principalAmount;
        $this->penalty_amount += $penaltyAmount;
        $this->total_forced_savings += $forcedSavings; // Track forced savings
        $this->installments_paid += 1;
        $this->last_payment_date = now();
        $this->next_payment_date = $dueDate->copy()->addMonth();
        $this->days_overdue = max(0, $daysLate);

        // Reset missed installments if payment is made
        if ($daysLate <= 30) {
            $this->installments_missed = max(0, $this->installments_missed - 1);
        }

        // Add forced savings to member's savings account
        $this->member->addForcedSavings($forcedSavings, "Forced savings from loan {$this->loan_number} repayment");

        // Check if loan is completed
        if ($this->balance <= 0.01) { // Account for rounding
            $this->completeLoan();
        }

        $this->save();

        return $repayment;
    }

    /**
     * USE SAVINGS BUFFER to cover missed payment
     */
    public function useSavingsBuffer($amount, $processorId, $notes = null)
    {
        if (!$this->canUseSavingsBuffer($amount)) {
            throw new \Exception('Insufficient savings balance to use as buffer');
        }

        return DB::transaction(function () use ($amount, $processorId, $notes) {
            // Create savings buffer transaction
            SavingsBufferTransaction::createBufferTransaction(
                $this->id,
                $this->member_id,
                $amount,
                $processorId,
                SavingsBufferTransaction::TRANSACTION_PAYMENT_COVER,
                $notes
            );

            // Withdraw from member's savings
            $member = $this->member;
            $memberSavings = $member->savingsBalance;
            if ($memberSavings) {
                $memberSavings->current_balance -= $amount;
                $memberSavings->total_withdrawals += $amount;
                $memberSavings->available_balance = max(0, $memberSavings->current_balance - $memberSavings->hold_amount);
                $memberSavings->save();
            }

            // Apply to loan (treat as principal payment)
            $this->amount_paid += $amount;
            $this->balance = max(0, $this->balance - $amount);

            // Reduce missed installments count
            $this->installments_missed = max(0, $this->installments_missed - 1);

            $this->save();

            return $this;
        });
    }

    /**
     * Check if member can use savings buffer
     */
    public function canUseSavingsBuffer($requiredAmount = null)
    {
        $member = $this->member;
        if (!$member) return false;

        $savingsBalance = $member->getCurrentSavingsBalance();
        $settings = LoanSetting::getSettings();

        // Check minimum savings buffer (₦10,000 default)
        if ($savingsBalance < $settings->min_savings_buffer) {
            return false;
        }

        // Check if enough for required amount
        $availableBalance = $member->getAvailableSavingsBalance();
        if ($requiredAmount && $availableBalance < $requiredAmount) {
            return false;
        }

        // Check if already used buffer this month (prevent abuse)
        $thisMonthBuffer = $this->savingsBufferTransactions()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        $maxMonthlyBuffer = $this->monthly_installment * 2; // Max 2x monthly installment per month
        if (($thisMonthBuffer + ($requiredAmount ?? $this->monthly_installment)) > $maxMonthlyBuffer) {
            return false;
        }

        return true;
    }

    /**
     * Calculate penalty as per SACCO rules (5% of due amount)
     */
    public function calculatePenalty()
    {
        if (!$this->next_payment_date || $this->status !== self::STATUS_ACTIVE) {
            return 0;
        }

        $daysOverdue = now()->diffInDays($this->next_payment_date, false) * -1;
        if ($daysOverdue <= 0) {
            return 0;
        }

        $this->days_overdue = $daysOverdue;

        $settings = LoanSetting::getSettings();
        $penalty = $this->monthly_installment * ($settings->penalty_percentage / 100);

        $this->penalty_amount += $penalty;
        $this->save();

        // Flag guarantors if 30+ days overdue
        if ($daysOverdue >= 30) {
            $this->flagGuarantorsForContact();
        }

        return $penalty;
    }

    /**
     * Flag guarantors for contact when loan is 30+ days overdue
     */
    public function flagGuarantorsForContact()
    {
        if ($this->days_overdue >= 30) {
            foreach ($this->guarantorsList as $guarantor) {
                $guarantor->update([
                    'contact_status' => 'pending',
                    'last_contact_date' => now(),
                    'contact_attempts' => $guarantor->contact_attempts + 1
                ]);
            }
            return true;
        }
        return false;
    }

    /**
     * Mark loan as defaulted (90 days overdue)
     */
    public function markAsDefaulted()
    {
        if ($this->days_overdue > 90) {
            $this->update(['status' => self::STATUS_DEFAULTED]);

            // Log default
            LoanApprovalLog::logAction(
                $this->id,
                auth()->id() ?? $this->member_id,
                'system',
                LoanApprovalLog::ACTION_REJECTED,
                'Loan marked as defaulted (90+ days overdue)',
                $this->approval_level_needed
            );

            return true;
        }
        return false;
    }

    /**
     * Complete loan and release collateral/guarantors
     */
    public function completeLoan()
    {
        return DB::transaction(function () {
            // Update loan status
            $this->update([
                'status' => self::STATUS_COMPLETED,
                'maturity_date' => now(),
            ]);

            // Release collateral
            $this->collaterals()->update(['status' => 'released', 'released_at' => now()]);

            // Release guarantors
            $this->guarantorsList()->update(['status' => 'released', 'released_at' => now()]);

            // Log completion
            LoanApprovalLog::logAction(
                $this->id,
                auth()->id() ?? $this->member_id,
                'system',
                LoanApprovalLog::ACTION_COMPLETED,
                'Loan completed successfully',
                $this->approval_level_needed
            );
        });

        return $this;
    }

    /**
     * Check if member can apply for loan (with SACCO rules)
     */
    public static function canMemberApply($memberId, $amount)
    {
        $member = User::find($memberId);
        if (!$member || !$member->isMember()) {
            return false;
        }

        // Check if member has any active loans (SACCO rule: no multiple active loans)
        $activeLoans = self::where('member_id', $memberId)
            ->whereIn('status', [self::STATUS_ACTIVE, self::STATUS_APPROVED, self::STATUS_DISBURSED])
            ->count();

        if ($activeLoans > 0) {
            return false;
        }

        // Check if member has defaulted on any loan
        $defaultedLoans = self::where('member_id', $memberId)
            ->where('status', self::STATUS_DEFAULTED)
            ->count();

        if ($defaultedLoans > 0) {
            return false;
        }

        // Check savings balance (minimum 20% of requested amount as per workflow)
        $savingsBalance = $member->getCurrentSavingsBalance();
        if ($savingsBalance < ($amount * 0.2)) { // At least 20% of loan amount in savings
            return false;
        }

        // Check membership duration (minimum requirements)
        if ($member->date_joined && $member->date_joined->diffInMonths(now()) < 3) {
            return false;
        }

        return true;
    }

    /**
     * Approve loan (generic)
     */
    public function approve($approvedById, $notes = null, $approvedAmount = null)
    {
        $data = [
            'status' => self::STATUS_APPROVED,
            'approved_by' => $approvedById,
            'approval_date' => now(),
            'approval_notes' => $notes,
        ];

        // If approving with a different amount
        if ($approvedAmount && $approvedAmount !== $this->principal_amount) {
            $data['principal_amount'] = $approvedAmount;
            // Recalculate loan details with new amount
            $this->principal_amount = $approvedAmount;
            $this->calculateLoanDetails();
            $data['total_amount'] = $this->total_amount;
            $data['monthly_installment'] = $this->monthly_installment;
            $data['balance'] = $this->balance;
        }

        $this->update($data);

        return $this;
    }

    /**
     * Approve by Head Office with logging
     */
    public function approveByHeadOffice($approvedById, $notes = null, $approvedAmount = null)
    {
        return DB::transaction(function () use ($approvedById, $notes, $approvedAmount) {
            $this->approve($approvedById, $notes, $approvedAmount);

            // Log the approval
            LoanApprovalLog::logAction(
                $this->id,
                $approvedById,
                auth()->user()->role,
                LoanApprovalLog::ACTION_APPROVED,
                $notes,
                LoanApprovalLog::APPROVAL_HEAD_OFFICE,
                ['approved_amount' => $approvedAmount ?? $this->principal_amount]
            );
        });

        return $this;
    }

    /**
     * Reject by Head Office with logging
     */
    public function rejectByHeadOffice($rejectedById, $reason)
    {
        return DB::transaction(function () use ($rejectedById, $reason) {
            $this->update([
                'status' => self::STATUS_REJECTED,
                'rejection_reason' => $reason,
            ]);

            // Log the rejection
            LoanApprovalLog::logAction(
                $this->id,
                $rejectedById,
                auth()->user()->role,
                LoanApprovalLog::ACTION_REJECTED,
                $reason,
                LoanApprovalLog::APPROVAL_HEAD_OFFICE
            );
        });

        return $this;
    }

    /**
     * Reject loan
     */
    public function reject($reason, $rejectedById = null)
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'rejection_reason' => $reason,
            'reviewed_by' => $rejectedById,
        ]);

        return $this;
    }

    /**
     * Add forced savings (track only)
     */
    public function addForcedSavings($amount)
    {
        $this->total_forced_savings += $amount;
        $this->save();
        return $this;
    }

    /**
     * Calculate grace period end date
     */
    public function calculateGracePeriodEndDate()
    {
        if ($this->disbursement_date && $this->grace_period_days) {
            return $this->disbursement_date->addDays($this->grace_period_days);
        }
        return null;
    }

    /**
     * Check if head office approval is needed
     */
    public function needsHeadOfficeApproval()
    {
        return $this->approval_level_needed === self::APPROVAL_HEAD_OFFICE;
    }

    // ========== ACCESSORS ==========
    public function getTypeLabelAttribute()
    {
        return match($this->loan_type) {
            self::TYPE_EMERGENCY => 'Emergency Loan',
            self::TYPE_EDUCATION => 'Education Loan',
            self::TYPE_BUSINESS => 'Business Loan',
            self::TYPE_DEVELOPMENT => 'Development Loan',
            self::TYPE_AGRICULTURE => 'Agriculture Loan',
            self::TYPE_PERSONAL => 'Personal Loan',
            default => ucfirst($this->loan_type),
        };
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            self::STATUS_DRAFT => '<span class="badge bg-secondary">Draft</span>',
            self::STATUS_SUBMITTED => '<span class="badge bg-info">Submitted</span>',
            self::STATUS_UNDER_REVIEW => '<span class="badge bg-warning">Under Review</span>',
            self::STATUS_PENDING_HEAD_OFFICE => '<span class="badge bg-warning">Pending Head Office</span>',
            self::STATUS_APPROVED => '<span class="badge bg-success">Approved</span>',
            self::STATUS_REJECTED => '<span class="badge bg-danger">Rejected</span>',
            self::STATUS_DISBURSED => '<span class="badge bg-primary">Disbursed</span>',
            self::STATUS_ACTIVE => '<span class="badge bg-success">Active</span>',
            self::STATUS_COMPLETED => '<span class="badge bg-info">Completed</span>',
            self::STATUS_DEFAULTED => '<span class="badge bg-danger">Defaulted</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }

    public function getRemainingInstallmentsAttribute()
    {
        return $this->term_months - $this->installments_paid;
    }

    public function getTotalPaidPercentageAttribute()
    {
        if ($this->total_amount <= 0) {
            return 0;
        }

        return ($this->amount_paid / $this->total_amount) * 100;
    }

    public function getNextPaymentDueAttribute()
    {
        if (!$this->next_payment_date) {
            return null;
        }

        return now()->diffInDays($this->next_payment_date, false);
    }

    public function getIsOverdueAttribute()
    {
        return $this->days_overdue > 0;
    }

    public function getIsInGracePeriodAttribute()
    {
        if (!$this->grace_period_end_date) {
            return false;
        }
        return now()->lte($this->grace_period_end_date);
    }

    public function getForcedSavingsTotalAttribute()
    {
        return $this->total_forced_savings ?? 0;
    }

    public function getGuarantorCountAttribute()
    {
        return $this->guarantorsList()->count();
    }

    // ========== ELOQUENT EVENTS ==========
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($loan) {
            // Generate loan number
            if (!$loan->loan_number) {
                $branchCode = $loan->branch ? substr($loan->branch->branch_code, 0, 3) : 'MAIN';
                $year = date('Y');
                $sequence = str_pad(Loan::whereYear('created_at', $year)->count() + 1, 4, '0', STR_PAD_LEFT);
                $loan->loan_number = "LOAN-{$branchCode}-{$year}-{$sequence}";
            }

            // Set created by if not set
            if (!$loan->created_by && auth()->check()) {
                $loan->created_by = auth()->id();
            }

            // Set branch from member if not set
            if (!$loan->branch_id && $loan->member) {
                $loan->branch_id = $loan->member->branch_id;
            }

            // Set loan_type from loan_product if available
            if ($loan->loanProduct) {
                $loan->loan_type = $loan->loanProduct->category;
            }

            // Determine approval level if not set
            if (!$loan->approval_level_needed) {
                $loan->determineApprovalLevel();
            }

            // Calculate loan details
            $loan->calculateLoanDetails();
        });

        static::updating(function ($loan) {
            // If status changed to active, update next payment date
            if ($loan->isDirty('status') && $loan->status === self::STATUS_ACTIVE) {
                if (!$loan->next_payment_date) {
                    $loan->next_payment_date = $loan->first_payment_date ?? now()->addDays(30);
                }
            }

            // If principal amount changed, recalculate everything
            if ($loan->isDirty('principal_amount')) {
                $loan->calculateLoanDetails();
            }
        });

        static::created(function ($loan) {
            // If amount requires head office approval, set status accordingly
            if ($loan->approval_level_needed === self::APPROVAL_HEAD_OFFICE) {
                $loan->update(['status' => self::STATUS_PENDING_HEAD_OFFICE]);
            }
        });
    }

public function installments()
{
    return $this->hasMany(LoanInstallment::class)->orderBy('installment_number');
}

public function forcedSavings()
{
    return $this->hasMany(ForcedSaving::class);
}

public function currentInstallment()
{
    return $this->hasOne(LoanInstallment::class)->currentDue()->orderBy('due_date');
}

// to generate installment schedule
public function generateInstallmentSchedule()
{
    // Delete existing installments if any
    $this->installments()->delete();

    $settings = LoanSetting::getSettings();
    $firstPaymentDate = $this->first_payment_date ?? now()->addDays($settings->grace_period_days + 1);

    // Calculate per installment amounts
    $monthlyPrincipal = $this->principal_amount / $this->term_months;
    $remainingBalance = $this->principal_amount;

    for ($i = 1; $i <= $this->term_months; $i++) {
        // Calculate interest on reducing balance
        $monthlyInterest = ($remainingBalance * $this->interest_rate) / (12 * 100);

        // Calculate forced savings (5% of principal + interest)
        $monthlyForcedSavings = (($monthlyPrincipal + $monthlyInterest) * $settings->forced_savings_percentage) / 100;

        // Total due for this installment
        $monthlyTotal = $monthlyPrincipal + $monthlyInterest + $monthlyForcedSavings;

        // Calculate due date
        $dueDate = $firstPaymentDate->copy()->addMonths($i - 1);

        // Create installment
        $installment = LoanInstallment::create([
            'loan_id' => $this->id,
            'installment_number' => $i,
            'principal_due' => $monthlyPrincipal,
            'interest_due' => $monthlyInterest,
            'forced_savings_due' => $monthlyForcedSavings,
            'total_due' => $monthlyTotal,
            'due_date' => $dueDate,
            'status' => LoanInstallment::STATUS_PENDING,
        ]);

        // Update remaining balance for next iteration
        $remainingBalance -= $monthlyPrincipal;
    }

    return $this;
}

// to get forced savings available for buffer
public function getForcedSavingsAvailableForBuffer()
{
    return $this->forcedSavings()
        ->availableForBuffer()
        ->sum(DB::raw('amount - buffer_used'));
}

// Add this method to get the next due installment
public function getNextDueInstallment()
{
    return $this->installments()
        ->where(function($q) {
            $q->where('status', LoanInstallment::STATUS_DUE)
              ->orWhere(function($q2) {
                  $q2->where('status', LoanInstallment::STATUS_PENDING)
                     ->where('due_date', '<=', now());
              });
        })
        ->orderBy('due_date')
        ->first();
}

// Add this method to process installment payment
public function processInstallmentPayment(LoanInstallment $installment, $cashAmount, User $treasurer, $paymentMethod, $referenceNumber = null, $notes = null)
{
    return DB::transaction(function () use ($installment, $cashAmount, $treasurer, $paymentMethod, $referenceNumber, $notes) {
        $settings = LoanSetting::getSettings();

        // Calculate forced savings portion (5% of total payment)
        $forcedSavingsAmount = ($cashAmount * $settings->forced_savings_percentage) / 100;
        $loanPaymentAmount = $cashAmount - $forcedSavingsAmount;

        // Calculate how much goes to principal vs interest
        $interestAmount = min($installment->interest_due, $loanPaymentAmount);
        $principalAmount = $loanPaymentAmount - $interestAmount;

        // Generate receipt number
        $receiptNumber = 'LR-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

        // Create repayment record
        $repayment = LoanRepayment::create([
            'loan_id' => $this->id,
            'installment_id' => $installment->id,
            'member_id' => $this->member_id,
            'receipt_number' => $receiptNumber,
            'amount' => $cashAmount,
            'principal_amount' => $principalAmount,
            'interest_amount' => $interestAmount,
            'forced_savings_amount' => $forcedSavingsAmount,
            'penalty_amount' => 0, // Will be calculated if overdue
            'payment_date' => now(),
            'payment_method' => $paymentMethod,
            'reference_number' => $referenceNumber,
            'recorded_by' => $treasurer->id,
            'branch_id' => $treasurer->branch_id,
            'recorded_location' => $treasurer->isMobileTreasurer() ? 'mobile' : 'branch',
            'installment_number' => $installment->installment_number,
            'due_date' => $installment->due_date,
            'payment_status' => 'on_time', // Will be calculated
            'days_late' => 0, // Will be calculated
            'balance_before' => $this->balance,
            'balance_after' => $this->balance - $principalAmount,
            'status' => 'verified',
            'verified_by' => $treasurer->id,
            'verified_at' => now(),
            'notes' => $notes ?? "Installment #{$installment->installment_number} payment",
        ]);

        // Update installment
        $installment->cash_paid += $cashAmount;
        $installment->amount_paid += $cashAmount;

        if ($installment->isFullyPaid()) {
            $installment->status = LoanInstallment::STATUS_PAID;
            $installment->paid_date = now();
        } else {
            $installment->status = LoanInstallment::STATUS_PARTIALLY_PAID;
        }

        $installment->repayment_id = $repayment->id;
        $installment->save();

        // Create forced savings record
        if ($forcedSavingsAmount > 0) {
            ForcedSaving::create([
                'loan_id' => $this->id,
                'installment_id' => $installment->id,
                'member_id' => $this->member_id,
                'amount' => $forcedSavingsAmount,
                'created_date' => now(),
                'source_repayment_id' => $repayment->id,
                'source_type' => 'loan_repayment',
                'status' => ForcedSaving::STATUS_ACTIVE,
            ]);

            // Update loan's forced savings total
            $this->total_forced_savings += $forcedSavingsAmount;
        }

        // Update loan balances
        $this->amount_paid += $loanPaymentAmount;
        $this->balance -= $principalAmount;
        $this->installments_paid = $this->installments()->where('status', LoanInstallment::STATUS_PAID)->count();
        $this->last_payment_date = now();

        // Set next payment date
        $nextInstallment = $this->installments()
            ->where('status', '!=', LoanInstallment::STATUS_PAID)
            ->orderBy('due_date')
            ->first();

        if ($nextInstallment) {
            $this->next_payment_date = $nextInstallment->due_date;
        }

        $this->save();

        return $repayment;
    });
}

// Add a method to update all installment statuses (for cron job)
public function updateInstallmentStatuses()
{
    foreach ($this->installments as $installment) {
        $installment->markAsDue();
        $installment->markAsOverdue();
    }

    return $this;
}

}
