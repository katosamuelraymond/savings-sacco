<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanInstallment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id', 'installment_number',
        'principal_due', 'interest_due', 'forced_savings_due', 'total_due',
        'due_date', 'paid_date', 'status',
        'amount_paid', 'cash_paid', 'forced_savings_applied', 'regular_savings_applied', 'penalty_applied',
        'buffer_used', 'buffer_source', 'buffer_amount',
        'repayment_id', 'notes'
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_date' => 'date',
        'principal_due' => 'decimal:2',
        'interest_due' => 'decimal:2',
        'forced_savings_due' => 'decimal:2',
        'total_due' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'cash_paid' => 'decimal:2',
        'forced_savings_applied' => 'decimal:2',
        'regular_savings_applied' => 'decimal:2',
        'penalty_applied' => 'decimal:2',
        'buffer_amount' => 'decimal:2',
        'buffer_used' => 'boolean',
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_DUE = 'due';
    const STATUS_PAID = 'paid';
    const STATUS_PAID_WITH_BUFFER = 'paid_with_buffer';
    const STATUS_PARTIALLY_PAID = 'partially_paid';
    const STATUS_OVERDUE = 'overdue';
    const STATUS_BUFFER_USED = 'buffer_used';
    const STATUS_WAIVED = 'waived';

    const BUFFER_NONE = 'none';
    const BUFFER_FORCED_ONLY = 'forced_only';
    const BUFFER_REGULAR_ONLY = 'regular_only';
    const BUFFER_BOTH = 'both';

    // Relationships
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function repayment()
    {
        return $this->belongsTo(LoanRepayment::class, 'repayment_id');
    }

    public function forcedSavings()
    {
        return $this->hasOne(ForcedSaving::class, 'installment_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeDue($query)
    {
        return $query->where('status', self::STATUS_DUE);
    }

    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', self::STATUS_OVERDUE);
    }

    public function scopeForLoan($query, $loanId)
    {
        return $query->where('loan_id', $loanId);
    }

    public function scopeCurrentDue($query)
    {
        return $query->where(function($q) {
            $q->where('status', self::STATUS_DUE)
              ->orWhere(function($q2) {
                  $q2->where('status', self::STATUS_PENDING)
                     ->where('due_date', '<=', now());
              });
        });
    }

    // Business Logic Methods
    public function markAsDue()
    {
        if ($this->status === self::STATUS_PENDING && $this->due_date <= now()) {
            $this->update(['status' => self::STATUS_DUE]);
            return true;
        }
        return false;
    }

    public function markAsOverdue()
    {
        if (in_array($this->status, [self::STATUS_PENDING, self::STATUS_DUE]) &&
            $this->due_date < now()->subDay()) {
            $this->update(['status' => self::STATUS_OVERDUE]);
            return true;
        }
        return false;
    }

    public function calculateShortfall()
    {
        return max(0, $this->total_due - $this->amount_paid);
    }

    public function isFullyPaid()
    {
        return abs($this->total_due - $this->amount_paid) < 0.01;
    }

    public function isOverdue()
    {
        return $this->status === self::STATUS_OVERDUE ||
               ($this->due_date < now()->subDay() && !$this->isFullyPaid());
    }

    public function getDaysOverdueAttribute()
    {
        if (!$this->isOverdue() || $this->isFullyPaid()) {
            return 0;
        }

        return now()->diffInDays($this->due_date);
    }

    public function getRemainingAmountAttribute()
    {
        return max(0, $this->total_due - $this->amount_paid);
    }

    public function getPaymentProgressAttribute()
    {
        if ($this->total_due <= 0) {
            return 100;
        }

        return min(100, ($this->amount_paid / $this->total_due) * 100);
    }

    // Accessors for UI
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            self::STATUS_PENDING => '<span class="badge bg-secondary">Pending</span>',
            self::STATUS_DUE => '<span class="badge bg-warning">Due</span>',
            self::STATUS_PAID => '<span class="badge bg-success">Paid</span>',
            self::STATUS_PAID_WITH_BUFFER => '<span class="badge bg-info">Paid with Buffer</span>',
            self::STATUS_PARTIALLY_PAID => '<span class="badge bg-primary">Partially Paid</span>',
            self::STATUS_OVERDUE => '<span class="badge bg-danger">Overdue</span>',
            self::STATUS_BUFFER_USED => '<span class="badge bg-info">Buffer Used</span>',
            self::STATUS_WAIVED => '<span class="badge bg-secondary">Waived</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }

    public function getBufferSourceLabelAttribute()
    {
        return match($this->buffer_source) {
            self::BUFFER_NONE => 'No Buffer',
            self::BUFFER_FORCED_ONLY => 'Forced Savings Only',
            self::BUFFER_REGULAR_ONLY => 'Regular Savings Only',
            self::BUFFER_BOTH => 'Both Sources',
            default => ucfirst(str_replace('_', ' ', $this->buffer_source)),
        };
    }
}
