<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanRepayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'member_id',
        'receipt_number',
        'amount',
        'principal_amount',
        'interest_amount',
        'penalty_amount',
        'payment_date',
        'payment_method',
        'reference_number',
        'recorded_by',
        'branch_id',
        'recorded_location',
        'installment_number',
        'forced_savings_amount',
        'due_date',
        'payment_status',
        'days_late',
        'balance_before',
        'balance_after',
        'status',
        'verified_by',
        'verified_at',
        'notes',
        'buffer_transaction_id',
        'is_buffer_used',
        'buffer_amount',
        'cash_amount',
        'buffer_type',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'principal_amount' => 'decimal:2',
        'interest_amount' => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'payment_date' => 'date',
        'due_date' => 'date',
        'balance_before' => 'decimal:2',
        'forced_savings_amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'verified_at' => 'datetime',
        'days_late' => 'integer',
        'installment_number' => 'integer',
        'buffer_amount' => 'decimal:2',
        'cash_amount' => 'decimal:2',
        'is_buffer_used' => 'boolean',
    ];

    // Constants
    const STATUS_PENDING = 'pending';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REVERSED = 'reversed';

    const PAYMENT_STATUS_ON_TIME = 'on_time';
    const PAYMENT_STATUS_LATE = 'late';
    const PAYMENT_STATUS_EARLY = 'early';

    const LOCATION_BRANCH = 'branch';
    const LOCATION_MOBILE = 'mobile';

    // NEW: Buffer Types
    const BUFFER_NONE = 'none';
    const BUFFER_PARTIAL = 'partial';
    const BUFFER_FULL = 'full';

    // Relationships
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // NEW RELATIONSHIPS
    public function bufferTransaction()
    {
        return $this->belongsTo(SavingsBufferTransaction::class, 'buffer_transaction_id');
    }

    // Scopes
    public function scopeOnTime($query)
    {
        return $query->where('payment_status', self::PAYMENT_STATUS_ON_TIME);
    }

    public function scopeLate($query)
    {
        return $query->where('payment_status', self::PAYMENT_STATUS_LATE);
    }

    public function scopeAtBranch($query)
    {
        return $query->where('recorded_location', self::LOCATION_BRANCH);
    }

    public function scopeMobile($query)
    {
        return $query->where('recorded_location', self::LOCATION_MOBILE);
    }

    public function scopeVerified($query)
    {
        return $query->where('status', self::STATUS_VERIFIED);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('payment_date', today());
    }

    // NEW: Buffer-related scopes
    public function scopeWithBuffer($query)
    {
        return $query->where('is_buffer_used', true);
    }

    public function scopePartialBuffer($query)
    {
        return $query->where('buffer_type', self::BUFFER_PARTIAL);
    }

    public function scopeFullBuffer($query)
    {
        return $query->where('buffer_type', self::BUFFER_FULL);
    }

    // UPDATED Business Logic Method with Buffer Support
    public static function recordPayment(array $data, User $treasurer, $useBuffer = false, $bufferAmount = 0)
    {
        $loan = Loan::findOrFail($data['loan_id']);
        $member = User::findOrFail($loan->member_id);

        // Validate: Only mobile treasurers from same branch OR any branch treasurer
        if ($treasurer->isMobileTreasurer() && $treasurer->branch_id !== $loan->branch_id) {
            throw new \Exception('Mobile treasurers can only collect payments for loans from their assigned branch');
        }

        // Calculate days late
        $dueDate = $loan->next_payment_date;
        $daysLate = max(0, now()->diffInDays($dueDate, false) * -1);

        // Calculate penalty if late
        $penaltyAmount = 0;
        if ($daysLate > 0) {
            // Penalty: 5% of overdue amount or 1000, whichever is higher
            $penaltyAmount = max(1000, ($loan->monthly_installment * 0.05));
        }

        // Calculate principal and interest
        $cashAmount = $data['amount'];
        $totalPayment = $cashAmount;

        // Check if buffer should be used
        $bufferTransactionId = null;
        $actualBufferAmount = 0;
        $bufferType = self::BUFFER_NONE;

        if ($useBuffer && $bufferAmount > 0) {
            // Check if member has sufficient savings
            $savingsBalance = $member->savingsBalance()->first();
            if (!$savingsBalance || $savingsBalance->available_balance < $bufferAmount) {
                throw new \Exception('Insufficient savings balance for buffer transaction');
            }

            // Determine buffer type
            if ($bufferAmount >= $cashAmount) {
                $bufferType = self::BUFFER_FULL;
                $actualBufferAmount = $cashAmount;
                $cashAmount = 0;
            } else {
                $bufferType = self::BUFFER_PARTIAL;
                $actualBufferAmount = $bufferAmount;
                $cashAmount = $cashAmount - $bufferAmount;
            }

            $totalPayment = $cashAmount + $actualBufferAmount;

            // Create buffer transaction
            $bufferTransaction = SavingsBufferTransaction::create([
                'loan_id' => $loan->id,
                'user_id' => $member->id,
                'amount' => $actualBufferAmount,
                'transaction_type' => $bufferType == self::BUFFER_FULL ?
                    SavingsBufferTransaction::TRANSACTION_PAYMENT_COVER :
                    SavingsBufferTransaction::TRANSACTION_PARTIAL_COVER,
                'status' => SavingsBufferTransaction::STATUS_COMPLETED,
                'notes' => "Buffer payment for loan {$loan->loan_number}",
                'processed_by' => $treasurer->id,
            ]);

            $bufferTransactionId = $bufferTransaction->id;

            // Create savings withdrawal
            Saving::createBufferWithdrawal($member->id, $treasurer->branch_id, $actualBufferAmount, $bufferTransaction->id, $treasurer->id);
        }

        // Calculate payment components
        $interestAmount = ($loan->balance * $loan->interest_rate / 12 / 100);
        $principalAmount = $totalPayment - $interestAmount - $penaltyAmount;

        if ($principalAmount < 0) {
            throw new \Exception('Payment amount is insufficient to cover interest and penalty');
        }

        // Generate receipt number
        $receiptNumber = 'LR-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

        $repaymentData = [
            'loan_id' => $loan->id,
            'member_id' => $loan->member_id,
            'receipt_number' => $receiptNumber,
            'amount' => $totalPayment,
            'principal_amount' => $principalAmount,
            'interest_amount' => $interestAmount,
            'penalty_amount' => $penaltyAmount,
            'payment_date' => now(),
            'payment_method' => $data['payment_method'],
            'reference_number' => $data['reference_number'] ?? null,
            'recorded_by' => $treasurer->id,
            'branch_id' => $treasurer->branch_id,
            'recorded_location' => $treasurer->isMobileTreasurer() ? self::LOCATION_MOBILE : self::LOCATION_BRANCH,
            'installment_number' => $loan->installments_paid + 1,
            'due_date' => $dueDate,
            'payment_status' => $daysLate == 0 ? self::PAYMENT_STATUS_ON_TIME :
                               ($daysLate < 0 ? self::PAYMENT_STATUS_EARLY : self::PAYMENT_STATUS_LATE),
            'days_late' => $daysLate,
            'balance_before' => $loan->balance,
            'balance_after' => $loan->balance - $principalAmount,
            'status' => self::STATUS_VERIFIED,
            'verified_by' => $treasurer->id,
            'verified_at' => now(),
            'notes' => $data['notes'] ?? null,
            // NEW: Buffer fields
            'buffer_transaction_id' => $bufferTransactionId,
            'is_buffer_used' => $useBuffer && $actualBufferAmount > 0,
            'buffer_amount' => $actualBufferAmount,
            'cash_amount' => $cashAmount,
            'buffer_type' => $bufferType,
        ];

        $repayment = self::create($repaymentData);

        // Update loan
        $loan->amount_paid += $totalPayment;
        $loan->balance -= $principalAmount;
        $loan->penalty_amount += $penaltyAmount;
        $loan->installments_paid += 1;
        $loan->last_payment_date = now();
        $loan->next_payment_date = $dueDate->addMonth();
        $loan->days_overdue = max(0, $loan->days_overdue - $daysLate);

        // Check if loan is completed
        if ($loan->balance <= 0) {
            $loan->status = Loan::STATUS_COMPLETED;
        }

        $loan->save();

        return $repayment;
    }

    // NEW: Method to create a buffer-only payment
    public static function createBufferPayment($loanId, $memberId, $bufferAmount, $processorId)
    {
        $loan = Loan::findOrFail($loanId);
        $member = User::findOrFail($memberId);
        $processor = User::findOrFail($processorId);

        // Check if member has sufficient savings
        $savingsBalance = $member->savingsBalance()->first();
        if (!$savingsBalance || $savingsBalance->available_balance < $bufferAmount) {
            throw new \Exception('Insufficient savings balance');
        }

        // Calculate days late
        $dueDate = $loan->next_payment_date;
        $daysLate = max(0, now()->diffInDays($dueDate, false) * -1);

        // Create buffer transaction
        $bufferTransaction = SavingsBufferTransaction::create([
            'loan_id' => $loan->id,
            'user_id' => $member->id,
            'amount' => $bufferAmount,
            'transaction_type' => SavingsBufferTransaction::TRANSACTION_PAYMENT_COVER,
            'status' => SavingsBufferTransaction::STATUS_COMPLETED,
            'notes' => 'Full payment cover from savings',
            'processed_by' => $processor->id,
        ]);

        // Create savings withdrawal
        Saving::createBufferWithdrawal($member->id, $loan->branch_id, $bufferAmount, $bufferTransaction->id, $processor->id);

        // Calculate payment components
        $interestAmount = ($loan->balance * $loan->interest_rate / 12 / 100);
        $principalAmount = $bufferAmount - $interestAmount;

        if ($principalAmount < 0) {
            throw new \Exception('Buffer amount is insufficient to cover interest');
        }

        // Generate receipt number
        $receiptNumber = 'LR-BUF-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

        $repaymentData = [
            'loan_id' => $loan->id,
            'member_id' => $member->id,
            'receipt_number' => $receiptNumber,
            'amount' => $bufferAmount,
            'principal_amount' => $principalAmount,
            'interest_amount' => $interestAmount,
            'penalty_amount' => 0,
            'payment_date' => now(),
            'payment_method' => 'savings_buffer',
            'recorded_by' => $processor->id,
            'branch_id' => $loan->branch_id,
            'recorded_location' => 'head_office',
            'installment_number' => $loan->installments_paid + 1,
            'due_date' => $dueDate,
            'payment_status' => $daysLate == 0 ? self::PAYMENT_STATUS_ON_TIME :
                               ($daysLate < 0 ? self::PAYMENT_STATUS_EARLY : self::PAYMENT_STATUS_LATE),
            'days_late' => $daysLate,
            'balance_before' => $loan->balance,
            'balance_after' => $loan->balance - $principalAmount,
            'status' => self::STATUS_VERIFIED,
            'verified_by' => $processor->id,
            'verified_at' => now(),
            'notes' => 'Full payment from savings buffer',
            'buffer_transaction_id' => $bufferTransaction->id,
            'is_buffer_used' => true,
            'buffer_amount' => $bufferAmount,
            'cash_amount' => 0,
            'buffer_type' => self::BUFFER_FULL,
        ];

        $repayment = self::create($repaymentData);

        // Update loan
        $loan->amount_paid += $bufferAmount;
        $loan->balance -= $principalAmount;
        $loan->installments_paid += 1;
        $loan->last_payment_date = now();
        $loan->next_payment_date = $dueDate->addMonth();
        $loan->days_overdue = max(0, $loan->days_overdue - $daysLate);

        if ($loan->balance <= 0) {
            $loan->status = Loan::STATUS_COMPLETED;
        }

        $loan->save();

        return $repayment;
    }

    // NEW: Helper method to check buffer eligibility
    public static function checkBufferEligibility($memberId, $amount)
    {
        $member = User::findOrFail($memberId);
        $savingsBalance = $member->savingsBalance()->first();

        if (!$savingsBalance) {
            return [
                'eligible' => false,
                'message' => 'No savings account found',
                'available_balance' => 0,
            ];
        }

        // Get buffer settings
        $bufferSettings = \App\Models\SavingsSetting::first();
        $minBalance = $bufferSettings->min_savings_buffer ?? 1000;
        $maxBufferPercent = $bufferSettings->buffer_transfer_limit ?? 50;

        // Check minimum balance
        if ($savingsBalance->current_balance - $amount < $minBalance) {
            return [
                'eligible' => false,
                'message' => "Cannot go below minimum balance of {$minBalance}",
                'available_balance' => $savingsBalance->available_balance,
                'current_balance' => $savingsBalance->current_balance,
                'min_balance' => $minBalance,
            ];
        }

        // Check maximum buffer percentage
        $maxBufferAmount = $savingsBalance->current_balance * ($maxBufferPercent / 100);
        if ($amount > $maxBufferAmount) {
            return [
                'eligible' => false,
                'message' => "Cannot use more than {$maxBufferPercent}% of savings balance",
                'available_balance' => $savingsBalance->available_balance,
                'max_allowed' => $maxBufferAmount,
            ];
        }

        // Check monthly limit
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $monthlyBufferUsed = SavingsBufferTransaction::where('user_id', $memberId)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('amount');

        $monthlyLimit = $bufferSettings->maximum_monthly_withdrawal ?? 50000;
        if (($monthlyBufferUsed + $amount) > $monthlyLimit) {
            return [
                'eligible' => false,
                'message' => "Exceeds monthly buffer limit of {$monthlyLimit}",
                'monthly_used' => $monthlyBufferUsed,
                'monthly_limit' => $monthlyLimit,
            ];
        }

        return [
            'eligible' => true,
            'message' => 'Eligible for buffer transaction',
            'available_balance' => $savingsBalance->available_balance,
            'current_balance' => $savingsBalance->current_balance,
            'max_buffer_amount' => $maxBufferAmount,
            'monthly_buffer_used' => $monthlyBufferUsed,
            'monthly_limit' => $monthlyLimit,
        ];
    }

    // Accessors
    public function getPaymentStatusBadgeAttribute()
    {
        return match($this->payment_status) {
            self::PAYMENT_STATUS_ON_TIME => '<span class="badge bg-success">On Time</span>',
            self::PAYMENT_STATUS_LATE => '<span class="badge bg-danger">Late</span>',
            self::PAYMENT_STATUS_EARLY => '<span class="badge bg-info">Early</span>',
            default => '<span class="badge bg-secondary">' . $this->payment_status . '</span>',
        };
    }

    public function getLocationBadgeAttribute()
    {
        return $this->recorded_location === self::LOCATION_BRANCH
            ? '<span class="badge bg-primary">Branch</span>'
            : '<span class="badge bg-info">Mobile</span>';
    }

    // NEW: Buffer-related accessors
    public function getBufferBadgeAttribute()
    {
        if (!$this->is_buffer_used) {
            return '<span class="badge bg-secondary">No Buffer</span>';
        }

        return match($this->buffer_type) {
            self::BUFFER_FULL => '<span class="badge bg-warning">Full Buffer</span>',
            self::BUFFER_PARTIAL => '<span class="badge bg-info">Partial Buffer</span>',
            default => '<span class="badge bg-secondary">' . $this->buffer_type . '</span>',
        };
    }

    public function getPaymentCompositionAttribute()
    {
        if ($this->is_buffer_used) {
            return "Cash: " . number_format($this->cash_amount) .
                   " | Buffer: " . number_format($this->buffer_amount);
        }

        return "Cash: " . number_format($this->amount);
    }
}
