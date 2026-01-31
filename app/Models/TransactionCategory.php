<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'code', 'type', 'sub_type', 'description', 'gl_code', 'account_number',
        'requires_approval', 'default_amount', 'default_payment_method',
        'allow_member_use', 'allow_staff_use', 'is_system_category',
        'is_active', 'sort_order', 'created_by', 'updated_by'
    ];

    protected $casts = [
        'requires_approval' => 'boolean',
        'allow_member_use' => 'boolean',
        'allow_staff_use' => 'boolean',
        'is_system_category' => 'boolean',
        'is_active' => 'boolean',
        'default_amount' => 'decimal:2',
    ];

    // Scopes for savings transactions
    public function scopeForSavingsDeposits($query)
    {
        return $query->where('is_active', true)
            ->where('allow_member_use', true)
            ->where(function($q) {
                $q->where('sub_type', 'savings_deposit')
                  ->orWhere(function($sq) {
                      $sq->where('type', 'income')
                         ->whereIn('sub_type', ['savings_deposit', 'other_income']);
                  });
            });
    }

    public function scopeForSavingsWithdrawals($query)
    {
        return $query->where('is_active', true)
            ->where('allow_member_use', true)
            ->where(function($q) {
                $q->where('sub_type', 'savings_withdrawal')
                  ->orWhere(function($sq) {
                      $sq->where('type', 'expense')
                         ->whereIn('sub_type', ['savings_withdrawal', 'other_expenses']);
                  });
            });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // Helper methods
    public function isForSavingsDeposit()
    {
        return in_array($this->sub_type, ['savings_deposit']) ||
               ($this->type === 'income' && in_array($this->sub_type, ['savings_deposit', 'other_income']));
    }

    public function isForSavingsWithdrawal()
    {
        return in_array($this->sub_type, ['savings_withdrawal']) ||
               ($this->type === 'expense' && in_array($this->sub_type, ['savings_withdrawal', 'other_expenses']));
    }

    public function isForMembers()
    {
        return $this->allow_member_use;
    }
    public static function getSavingsCategories()
{
    return self::where('is_active', true)
        ->where(function($query) {
            $query->where('sub_type', 'savings_deposit')
                  ->orWhere('sub_type', 'savings_withdrawal')
                  ->orWhere('sub_type', 'other_income')
                  ->orWhere('sub_type', 'other_expense'); // Note: singular 'expense' not 'expenses'
        })
        ->orderBy('name')
        ->get();
}
}
