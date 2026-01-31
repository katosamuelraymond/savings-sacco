<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetOverrun extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_id',
        'budget_id',
        'overrun_amount',
        'reason',
        'approved_by',
        'approved_at',
        'status', // 'pending', 'approved', 'rejected'
        'notes',
    ];

    protected $casts = [
        'overrun_amount' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }

    public function budget()
    {
        return $this->belongsTo(Budget::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
    }
}
