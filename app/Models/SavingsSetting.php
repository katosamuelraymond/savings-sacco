<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingsSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'interest_calculation_method',
        'default_interest_rate',
        'minimum_opening_balance',
        'maximum_daily_withdrawal',
        'maximum_monthly_withdrawal',
        'withdrawal_approval_threshold',
        'buffer_transfer_limit',
        'interest_posting_day',
        'interest_calculation_day',
        'auto_buffer_enabled',
        'auto_buffer_percentage',
        'low_balance_alert',
        'inactivity_period_days',
    ];

    protected $casts = [
        'default_interest_rate' => 'decimal:2',
        'minimum_opening_balance' => 'decimal:2',
        'maximum_daily_withdrawal' => 'decimal:2',
        'maximum_monthly_withdrawal' => 'decimal:2',
        'withdrawal_approval_threshold' => 'decimal:2',
        'buffer_transfer_limit' => 'decimal:2',
        'auto_buffer_percentage' => 'decimal:2',
        'low_balance_alert' => 'decimal:2',
        'auto_buffer_enabled' => 'boolean',
    ];

    public static function getSettings()
    {
        return self::firstOrCreate([]);
    }
}
