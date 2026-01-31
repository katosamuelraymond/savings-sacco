<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ForcedSaving extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id', 'installment_id', 'member_id',
        'amount', 'buffer_used', 'status',
        'locked_until', 'created_date',
        'source_repayment_id', 'source_type',
        'buffer_transactions'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'buffer_used' => 'decimal:2',
        'created_date' => 'date',
        'locked_until' => 'date',
        'buffer_transactions' => 'array'
    ];

    // Status constants
    const STATUS_ACTIVE = 'active';
    const STATUS_USED = 'used';
    const STATUS_LOCKED = 'locked';
    const STATUS_RELEASED = 'released';
    const STATUS_TRANSFERRED = 'transferred';

    // Relationships
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function installment()
    {
        return $this->belongsTo(LoanInstallment::class);
    }

    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function sourceRepayment()
    {
        return $this->belongsTo(LoanRepayment::class, 'source_repayment_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeAvailableForBuffer($query)
    {
        return $query->where('status', self::STATUS_ACTIVE)
            ->where(function($q) {
                $q->whereNull('locked_until')
                  ->orWhere('locked_until', '<=', now());
            });
    }

    public function scopeForLoan($query, $loanId)
    {
        return $query->where('loan_id', $loanId);
    }

    public function scopeForMember($query, $memberId)
    {
        return $query->where('member_id', $memberId);
    }

    // Business Logic Methods
    public function canUseForBuffer($amount = null)
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        if ($this->locked_until && now()->lt($this->locked_until)) {
            return false;
        }

        $available = $this->amount - $this->buffer_used;

        if ($amount && $amount > $available) {
            return false;
        }

        return true;
    }

    public function getAvailableForBufferAttribute()
    {
        return $this->amount - $this->buffer_used;
    }

    public function useForBuffer($amount, $transactionId, $notes = null)
    {
        if (!$this->canUseForBuffer($amount)) {
            throw new \Exception('Cannot use forced savings for buffer. Available: ' . $this->getAvailableForBufferAttribute());
        }

        return DB::transaction(function () use ($amount, $transactionId, $notes) {
            $this->buffer_used += $amount;

            // Add to buffer transactions history
            $transactions = $this->buffer_transactions ?? [];
            $transactions[] = [
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'date' => now()->toDateTimeString(),
                'notes' => $notes,
                'type' => 'buffer_used'
            ];

            $this->buffer_transactions = $transactions;

            // Update status if fully used
            if (abs($this->amount - $this->buffer_used) < 0.01) {
                $this->status = self::STATUS_USED;
            }

            $this->save();

            return $this;
        });
    }

    public function release($notes = null)
    {
        return DB::transaction(function () use ($notes) {
            $this->status = self::STATUS_RELEASED;

            // Add release transaction
            $transactions = $this->buffer_transactions ?? [];
            $transactions[] = [
                'transaction_id' => 'RELEASE-' . now()->format('YmdHis'),
                'amount' => $this->getAvailableForBufferAttribute(),
                'date' => now()->toDateTimeString(),
                'notes' => $notes,
                'type' => 'released'
            ];

            $this->buffer_transactions = $transactions;
            $this->save();

            return $this;
        });
    }

    public function transferToRegularSavings($processorId, $notes = null)
    {
        return DB::transaction(function () use ($processorId, $notes) {
            // Create a regular savings deposit
            $saving = Saving::create([
                'user_id' => $this->member_id,
                'branch_id' => $this->loan->branch_id,
                'transaction_type' => 'deposit',
                'amount' => $this->getAvailableForBufferAttribute(),
                'transaction_date' => now(),
                'payment_method' => 'forced_savings_transfer',
                'description' => 'Transfer from forced savings: ' . ($notes ?? 'Loan completed'),
                'reference_number' => 'FST-' . now()->format('YmdHis'),
                'recorded_by' => $processorId,
                'recorded_location' => 'head_office',
                'status' => 'verified',
                'verified_by' => $processorId,
                'verified_at' => now(),
            ]);

            // Update forced savings status
            $this->status = self::STATUS_TRANSFERRED;

            // Add transfer transaction
            $transactions = $this->buffer_transactions ?? [];
            $transactions[] = [
                'transaction_id' => $saving->reference_number,
                'amount' => $this->getAvailableForBufferAttribute(),
                'date' => now()->toDateTimeString(),
                'notes' => $notes,
                'type' => 'transferred'
            ];

            $this->buffer_transactions = $transactions;
            $this->save();

            return $saving;
        });
    }

    // Accessors for UI
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            self::STATUS_ACTIVE => '<span class="badge bg-success">Active</span>',
            self::STATUS_USED => '<span class="badge bg-info">Used</span>',
            self::STATUS_LOCKED => '<span class="badge bg-warning">Locked</span>',
            self::STATUS_RELEASED => '<span class="badge bg-secondary">Released</span>',
            self::STATUS_TRANSFERRED => '<span class="badge bg-primary">Transferred</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }
}
