<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Loan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'loan_product_id',
        'loan_number',
        'principal_amount',
        'interest_rate',
        'tenure_months',
        'monthly_repayment',
        'total_repayment',
        'disbursement_date',
        'due_date',
        'status',
        'purpose',
        'approval_notes',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'principal_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'monthly_repayment' => 'decimal:2',
        'total_repayment' => 'decimal:2',
        'disbursement_date' => 'date',
        'due_date' => 'date',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function loanProduct()
    {
        return $this->belongsTo(LoanProduct::class);
    }

    public function repayments()
    {
        return $this->hasMany(LoanRepayment::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Helpers
    public function getTotalPaidAttribute()
    {
        return $this->repayments->where('status', 'paid')->sum('paid_amount');
    }

    public function getRemainingBalanceAttribute()
    {
        return $this->total_repayment - $this->total_paid;
    }

    public function getDaysOverdueAttribute()
    {
        if ($this->status === 'active') {
            $overdueRepayment = $this->repayments()
                ->where('status', 'overdue')
                ->orderBy('due_date', 'desc')
                ->first();
            
            if ($overdueRepayment) {
                return now()->diffInDays($overdueRepayment->due_date);
            }
        }
        
        return 0;
    }

    public function generateRepaymentSchedule()
    {
        $repayments = [];
        $balance = $this->principal_amount;
        $monthlyRate = ($this->interest_rate / 100) / 12;

        for ($i = 1; $i <= $this->tenure_months; $i++) {
            $interest = $balance * $monthlyRate;
            $principal = $this->monthly_repayment - $interest;
            $balance -= $principal;

            $repayments[] = [
                'installment_number' => $i,
                'due_date' => $this->disbursement_date->copy()->addMonths($i),
                'due_amount' => $this->monthly_repayment,
                'principal_component' => $principal,
                'interest_component' => $interest,
            ];
        }

        return $repayments;
    }
}
