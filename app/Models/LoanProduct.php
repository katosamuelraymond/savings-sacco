<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanProduct extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'minimum_amount',
        'maximum_amount',
        'interest_rate',
        'interest_type',
        'minimum_tenure',
        'maximum_tenure',
        'processing_fee_rate',
        'insurance_fee_rate',
        'penalty_rate',
        'minimum_savings_months',
        'minimum_savings_balance',
        'eligibility_type',
        'requirements',
        'terms_and_conditions',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'minimum_amount' => 'decimal:2',
        'maximum_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'processing_fee_rate' => 'decimal:2',
        'insurance_fee_rate' => 'decimal:2',
        'penalty_rate' => 'decimal:2',
        'minimum_savings_balance' => 'decimal:2',
        'is_active' => 'boolean',
        'requirements' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'deleted_at',
        'created_at', 
        'updated_at',
    ];

    /**
     * Default attribute values
     *
     * @var array
     */
    protected $attributes = [
        'is_active' => true,
        'processing_fee_rate' => 0,
        'insurance_fee_rate' => 0,
        'penalty_rate' => 0,
        'minimum_savings_months' => 3,
        'minimum_savings_balance' => 0,
        'sort_order' => 0,
        'eligibility_type' => 'all',
        'interest_type' => 'reducing',
    ];

    // Relationships
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function loanApplications(): HasMany
    {
        return $this->hasMany(LoanApplication::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeBySortOrder($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // Helpers
    public function calculateMonthlyRepayment($principal, $tenure): float
    {
        // Validate inputs
        if ($principal <= 0 || $tenure <= 0) {
            return 0;
        }

        $monthlyRate = ($this->interest_rate / 100) / 12;
        
        // Avoid division by zero for 0% interest
        if ($monthlyRate == 0) {
            return $principal / $tenure;
        }
        
        $factor = pow(1 + $monthlyRate, $tenure);
        
        return ($principal * $monthlyRate * $factor) / ($factor - 1);
    }

    public function getInterestTypeTextAttribute(): string
{
    switch ($this->interest_type) {
        case 'flat':
            return 'Flat Rate';
        case 'reducing':
            return 'Reducing Balance';
        default:
            return 'Unknown';
    }
}

    /**
     * Check if loan amount is within product range
     */
    public function isAmountInRange($amount): bool
    {
        return $amount >= $this->minimum_amount && $amount <= $this->maximum_amount;
    }

    /**
     * Check if tenure is within product range
     */
    public function isTenureInRange($tenure): bool
    {
        return $tenure >= $this->minimum_tenure && $tenure <= $this->maximum_tenure;
    }
}