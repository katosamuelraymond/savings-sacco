<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'parent_id',
        'name',
        'code',
        'description',
        'gl_account',
        'budget_required',
        'approval_required',
        'max_amount',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'budget_required' => 'boolean',
        'approval_required' => 'boolean',
        'max_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function parent()
    {
        return $this->belongsTo(ExpenseCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ExpenseCategory::class, 'parent_id');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function budget()
    {
        return $this->hasOne(Budget::class, 'category_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeParentCategories($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeWithBudget($query)
    {
        return $query->where('budget_required', true);
    }

    // Helpers
    public function getTotalSpent($startDate = null, $endDate = null)
    {
        $query = $this->expenses()->where('status', Expense::STATUS_PAID);

        if ($startDate) {
            $query->where('expense_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('expense_date', '<=', $endDate);
        }

        return $query->sum('amount');
    }

    public function getBudgetUtilization($startDate = null, $endDate = null)
    {
        if (!$this->budget) return 0;

        $spent = $this->getTotalSpent($startDate, $endDate);

        return $this->budget->amount > 0
            ? ($spent / $this->budget->amount) * 100
            : 0;
    }

    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    public function isOverBudget($startDate = null, $endDate = null)
    {
        if (!$this->budget) return false;

        $spent = $this->getTotalSpent($startDate, $endDate);

        return $spent > $this->budget->amount;
    }
}
