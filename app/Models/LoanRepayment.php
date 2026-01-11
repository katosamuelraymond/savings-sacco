<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanRepayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'installment_number',
        'due_date',
        'payment_date',
        'due_amount',
        'paid_amount',
        'principal_component',
        'interest_component',
        'status',
        'payment_method',
        'received_by',
        'notes',
    ];

    protected $casts = [
        'due_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'principal_component' => 'decimal:2',
        'interest_component' => 'decimal:2',
        'due_date' => 'date',
        'payment_date' => 'date',
    ];

    // Relationships
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    // Helpers
    public function markAsPaid($amount, $paymentMethod, $receivedBy, $paymentDate = null)
    {
        $this->paid_amount = $amount;
        $this->payment_method = $paymentMethod;
        $this->received_by = $receivedBy;
        $this->payment_date = $paymentDate ?? now();
        $this->status = $amount >= $this->due_amount ? 'paid' : 'partial';
        $this->save();
    }

    public function isOverdue()
    {
        return $this->due_date < now() && $this->status === 'pending';
    }
}