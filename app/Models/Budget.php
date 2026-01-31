<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'fiscal_year',
        'amount',
        'actual_spent',
        'remaining_amount',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'actual_spent' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function overruns()
    {
        return $this->hasMany(BudgetOverrun::class);
    }

    // Helpers
    public function updateSpent($amount)
    {
        $this->increment('actual_spent', $amount);
        $this->decrement('remaining_amount', $amount);
    }

    public function getUtilizationPercentage()
    {
        return $this->amount > 0
            ? ($this->actual_spent / $this->amount) * 100
            : 0;
    }

    public function isOverutilized()
    {
        return $this->actual_spent > $this->amount;
    }

    public function getOverrunAmount()
    {
        return max(0, $this->actual_spent - $this->amount);
    }
}
