<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Saving extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'amount',
        'transaction_type',
        'transaction_date',
        'reference_number',
        'description',
        'payment_method',
        'recorded_by',
        'recorded_location',
        'branch_id',
        'verified_by',
        'verified_at',
        'requires_approval',
        'approved_by',
        'approved_at',
        'approval_notes',
        'status',
        'rejection_reason',
        'receipt_number',
        'receipt_issued',
        'withdrawal_purpose',
        'reversed_by',
        'reversed_at',
        'reversal_reason',
         'interest_batch_id',        // For interest transactions
    'buffer_transaction_id',    // For buffer transactions
    'reversal_of_id',           // For reversal tracking
    'correction_reason',        // For corrections
    'corrected_by',             // Who made the correction
    'corrected_at',             // When correction was made
    'deletion_reason',          // For deletion tracking
    'deleted_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
        'verified_at' => 'datetime',
        'approved_at' => 'datetime',
        'reversed_at' => 'datetime',
        'requires_approval' => 'boolean',
        'receipt_issued' => 'boolean',
    ];

    // Constants
    const STATUS_PENDING = 'pending';
    const STATUS_VERIFIED = 'verified';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_REVERSED = 'reversed';

    const TYPE_DEPOSIT = 'deposit';
    const TYPE_WITHDRAWAL = 'withdrawal';

    const LOCATION_BRANCH = 'branch';
    const LOCATION_MOBILE = 'mobile';

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(TransactionCategory::class, 'category_id');
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function reversedBy()
    {
        return $this->belongsTo(User::class, 'reversed_by');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // Scopes
    public function scopeDeposits($query)
    {
        return $query->where('transaction_type', self::TYPE_DEPOSIT);
    }

    public function scopeWithdrawals($query)
    {
        return $query->where('transaction_type', self::TYPE_WITHDRAWAL);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeVerified($query)
    {
        return $query->where('status', self::STATUS_VERIFIED);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    public function scopeAtBranch($query)
    {
        return $query->where('recorded_location', self::LOCATION_BRANCH);
    }

    public function scopeMobile($query)
    {
        return $query->where('recorded_location', self::LOCATION_MOBILE);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('transaction_date', now());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year);
    }

    // Business Logic Methods
    public function isDeposit()
    {
        return $this->transaction_type === self::TYPE_DEPOSIT;
    }

    public function isWithdrawal()
    {
        return $this->transaction_type === self::TYPE_WITHDRAWAL;
    }

    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isVerified()
    {
        return $this->status === self::STATUS_VERIFIED;
    }

    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isReversed()
    {
        return $this->status === self::STATUS_REVERSED;
    }

    public function isAtBranch()
    {
        return $this->recorded_location === self::LOCATION_BRANCH;
    }

    public function isMobile()
    {
        return $this->recorded_location === self::LOCATION_MOBILE;
    }

    // Create new transaction
    public static function createTransaction(array $data, User $treasurer)
    {
        return DB::transaction(function () use ($data, $treasurer) {
            // Validate treasurer permissions
            if ($data['transaction_type'] === self::TYPE_WITHDRAWAL && !$treasurer->canRecordWithdrawal()) {
                throw new \Exception('Mobile treasurers cannot record withdrawals');
            }

            // Generate reference number
            $referenceNumber = 'SAV-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

            $transactionData = [
                'user_id' => $data['user_id'],
                'category_id' => $data['category_id'] ?? null,
                'amount' => $data['amount'],
                'transaction_type' => $data['transaction_type'],
                'transaction_date' => $data['transaction_date'] ?? now(),
                'reference_number' => $referenceNumber,
                'description' => $data['description'] ?? null,
                'payment_method' => $data['payment_method'],
                'recorded_by' => $treasurer->id,
                'recorded_location' => $treasurer->isMobileTreasurer() ? self::LOCATION_MOBILE : self::LOCATION_BRANCH,
                'branch_id' => $treasurer->branch_id,
                'status' => self::STATUS_VERIFIED,
                'verified_by' => $treasurer->id,
                'verified_at' => now(),
            ];

            // Add receipt info for cash transactions
            if ($data['payment_method'] === 'cash') {
                $transactionData['receipt_number'] = 'RCT-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
                $transactionData['receipt_issued'] = true;
            }

            // For withdrawals
            if ($data['transaction_type'] === self::TYPE_WITHDRAWAL) {
                $transactionData['withdrawal_purpose'] = $data['withdrawal_purpose'] ?? 'personal';
                $transactionData['requires_approval'] = $data['amount'] > 100000; // Require approval for > 100,000
            }

            $transaction = self::create($transactionData);

            // Update savings balance
            $transaction->updateSavingsBalance();

            return $transaction;
        });
    }

    public function updateSavingsBalance()
    {
        $savingsBalance = $this->user->savingsBalance()->firstOrCreate([
            'user_id' => $this->user_id,
            'branch_id' => $this->branch_id,
        ]);

        $savingsBalance->updateBalance();
    }

    public function approve($approvedById, $notes = null)
    {
        if (!$this->requires_approval) {
            throw new \Exception('This transaction does not require approval');
        }

        $this->update([
            'status' => self::STATUS_APPROVED,
            'approved_by' => $approvedById,
            'approved_at' => now(),
            'approval_notes' => $notes,
        ]);

        // Update savings balance
        $this->updateSavingsBalance();
    }

    public function reject($rejectionReason, $rejectedById = null)
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'rejection_reason' => $rejectionReason,
            'verified_by' => $rejectedById ?? $this->verified_by,
            'verified_at' => now(),
        ]);
    }

    // Accessors for UI
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            self::STATUS_PENDING => '<span class="badge bg-warning">Pending</span>',
            self::STATUS_VERIFIED => '<span class="badge bg-info">Verified</span>',
            self::STATUS_APPROVED => '<span class="badge bg-success">Approved</span>',
            self::STATUS_REJECTED => '<span class="badge bg-danger">Rejected</span>',
            self::STATUS_REVERSED => '<span class="badge bg-secondary">Reversed</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }

    public function getTypeBadgeAttribute()
    {
        return $this->isDeposit()
            ? '<span class="badge bg-success">Deposit</span>'
            : '<span class="badge bg-warning">Withdrawal</span>';
    }

    public function getLocationBadgeAttribute()
    {
        return $this->isAtBranch()
            ? '<span class="badge bg-primary">Branch</span>'
            : '<span class="badge bg-info">Mobile</span>';
    }

    // Add to relationships section
public function interestBatch()
{
    return $this->belongsTo(SavingsInterest::class, 'interest_batch_id');
}

public function bufferTransaction()
{
    return $this->belongsTo(SavingsBufferTransaction::class, 'buffer_transaction_id');
}

public function reversalOf()
{
    return $this->belongsTo(Saving::class, 'reversal_of_id');
}

public function reversal()
{
    return $this->hasOne(Saving::class, 'reversal_of_id');
}

public function correctedBy()
{
    return $this->belongsTo(User::class, 'corrected_by');
}

public function deletedBy()
{
    return $this->belongsTo(User::class, 'deleted_by');
}

// Add this to your Saving model's methods
public static function createBufferWithdrawal($userId, $branchId, $amount, $bufferTransactionId, $processorId)
{
    return DB::transaction(function () use ($userId, $branchId, $amount, $bufferTransactionId, $processorId) {
        // Generate reference number
        $referenceNumber = 'BUF-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

        $transactionData = [
            'user_id' => $userId,
            'branch_id' => $branchId,
            'transaction_type' => 'withdrawal',
            'amount' => $amount,
            'transaction_date' => now(),
            'payment_method' => 'buffer_transfer',
            'description' => 'Savings buffer transfer for loan payment',
            'reference_number' => $referenceNumber,
            'recorded_by' => $processorId,
            'recorded_location' => 'head_office',
            'status' => 'verified',
            'verified_by' => $processorId,
            'verified_at' => now(),
            'buffer_transaction_id' => $bufferTransactionId,
            'withdrawal_purpose' => 'loan_payment',
            'receipt_issued' => false,
        ];

        $transaction = self::create($transactionData);

        // Update savings balance
        $transaction->updateSavingsBalance();

        return $transaction;
    });
}

// Add this method to your Saving model
public static function createBufferReversal($userId, $branchId, $amount, $bufferTransactionId, $processorId, $reason)
{
    return DB::transaction(function () use ($userId, $branchId, $amount, $bufferTransactionId, $processorId, $reason) {
        // Generate reference number
        $referenceNumber = 'REV-BUF-' . now()->format('YmdHis') . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

        $transactionData = [
            'user_id' => $userId,
            'branch_id' => $branchId,
            'transaction_type' => 'deposit', // Reversal is a deposit
            'amount' => $amount,
            'transaction_date' => now(),
            'payment_method' => 'buffer_reversal',
            'description' => 'Reversal of buffer transaction: ' . $reason,
            'reference_number' => $referenceNumber,
            'recorded_by' => $processorId,
            'recorded_location' => 'head_office',
            'status' => 'verified',
            'verified_by' => $processorId,
            'verified_at' => now(),
            'buffer_transaction_id' => $bufferTransactionId,
            'reversal_of_id' => null, // This is not a reversal of a saving, but of buffer
            'reversal_reason' => $reason,
            'receipt_issued' => false,
        ];

        $transaction = self::create($transactionData);

        // Update savings balance
        $transaction->updateSavingsBalance();

        return $transaction;
    });
}
}
