<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'grace_period_days', 'forced_savings_percentage',
        'penalty_percentage', 'min_savings_buffer',
        'branch_manager_limit', 'head_office_limit',
        'max_loan_term_months', 'processing_fee_percentage',
        'insurance_fee_percentage'
    ];

    protected $casts = [
        'grace_period_days' => 'integer',
        'forced_savings_percentage' => 'decimal:2',
        'penalty_percentage' => 'decimal:2',
        'min_savings_buffer' => 'decimal:2',
        'branch_manager_limit' => 'decimal:2',
        'head_office_limit' => 'decimal:2',
        'max_loan_term_months' => 'integer',
        'processing_fee_percentage' => 'decimal:2',
        'insurance_fee_percentage' => 'decimal:2',
    ];

    public static function getSettings()
    {
        $settings = self::first();
        if (!$settings) {
            $settings = self::createDefaultSettings();
        }
        return $settings;
    }

    private static function createDefaultSettings()
    {
        return self::create([
            'grace_period_days' => 14,
            'forced_savings_percentage' => 5.00,
            'penalty_percentage' => 5.00,
            'min_savings_buffer' => 10000,
            'branch_manager_limit' => 5000000,
            'head_office_limit' => 20000000,
            'max_loan_term_months' => 36,
            'processing_fee_percentage' => 1.00,
            'insurance_fee_percentage' => 0.50,
        ]);
    }

    public function getForcedSavingsAmount($paymentAmount)
    {
        return ($paymentAmount * $this->forced_savings_percentage) / 100;
    }

    public function getPenaltyAmount($dueAmount)
    {
        return ($dueAmount * $this->penalty_percentage) / 100;
    }

    public function updateSettings(array $data)
    {
        $this->update($data);
        return $this;
    }
}
