<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanProduct extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'category',
        'description',
        'min_amount',
        'max_amount',
        'interest_rate',
        'interest_type',
        'min_term_months',
        'max_term_months',
        'min_membership_months',
        'savings_requirement_percentage',
        'requires_guarantors',
        'min_guarantors',
        'max_guarantors',
        'processing_fee_percentage',
        'insurance_fee_percentage',
        'late_payment_penalty_percentage',
        'status',
        'created_by',
    ];

    protected $casts = [
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'savings_requirement_percentage' => 'decimal:2',
        'processing_fee_percentage' => 'decimal:2',
        'insurance_fee_percentage' => 'decimal:2',
        'late_payment_penalty_percentage' => 'decimal:2',
        'requires_guarantors' => 'boolean',
    ];

    // Constants for categories
    const CATEGORY_GENERAL = 'general';
    const CATEGORY_EMERGENCY = 'emergency';
    const CATEGORY_EDUCATION = 'education';
    const CATEGORY_BUSINESS = 'business';
    const CATEGORY_AGRICULTURE = 'agriculture';
    const CATEGORY_DEVELOPMENT = 'development';
    const CATEGORY_PERSONAL = 'personal';

    // Relationships
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // Business Logic Methods
    public function calculateProcessingFee($amount)
    {
        return ($amount * $this->processing_fee_percentage) / 100;
    }

    public function calculateInsuranceFee($amount)
    {
        return ($amount * $this->insurance_fee_percentage) / 100;
    }

    public function calculateTotalFees($amount)
    {
        return $this->calculateProcessingFee($amount) + $this->calculateInsuranceFee($amount);
    }

    public function calculateMonthlyInstallment($amount, $termMonths)
    {
        if ($this->interest_type === 'flat') {
            $totalInterest = ($amount * $this->interest_rate * $termMonths) / (12 * 100);
            $totalAmount = $amount + $totalInterest;
            return $totalAmount / $termMonths;
        } else {
            // Reducing balance calculation
            $monthlyRate = $this->interest_rate / 12 / 100;
            $installment = ($amount * $monthlyRate * pow(1 + $monthlyRate, $termMonths))
                          / (pow(1 + $monthlyRate, $termMonths) - 1);
            return $installment;
        }
    }

    public function validateLoanApplication($member, $amount, $termMonths)
    {
        // Check amount limits
        if ($amount < $this->min_amount || $amount > $this->max_amount) {
            return [
                'valid' => false,
                'message' => "Loan amount must be between {$this->min_amount} and {$this->max_amount}"
            ];
        }

        // Check term limits
        if ($termMonths < $this->min_term_months || $termMonths > $this->max_term_months) {
            return [
                'valid' => false,
                'message' => "Loan term must be between {$this->min_term_months} and {$this->max_term_months} months"
            ];
        }

        // Check membership duration
        if ($member->date_joined) {
            $membershipMonths = $member->date_joined->diffInMonths(now());
            if ($membershipMonths < $this->min_membership_months) {
                return [
                    'valid' => false,
                    'message' => "Minimum membership of {$this->min_membership_months} months required"
                ];
            }
        }

        // Check savings requirement
        $savingsBalance = $member->getCurrentSavingsBalance();
        $requiredSavings = ($amount * $this->savings_requirement_percentage) / 100;
        if ($savingsBalance < $requiredSavings) {
            return [
                'valid' => false,
                'message' => "Minimum savings balance of {$requiredSavings} required"
            ];
        }

        return ['valid' => true, 'message' => 'Application valid'];
    }

    // Accessors
    public function getCategoryLabelAttribute()
    {
        return match($this->category) {
            self::CATEGORY_EMERGENCY => 'Emergency Loan',
            self::CATEGORY_EDUCATION => 'Education Loan',
            self::CATEGORY_BUSINESS => 'Business Loan',
            self::CATEGORY_AGRICULTURE => 'Agriculture Loan',
            self::CATEGORY_DEVELOPMENT => 'Development Loan',
            self::CATEGORY_PERSONAL => 'Personal Loan',
            default => ucfirst($this->category),
        };
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'active' => '<span class="badge bg-success">Active</span>',
            'inactive' => '<span class="badge bg-secondary">Inactive</span>',
            'archived' => '<span class="badge bg-info">Archived</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }

    // Static Methods
    public static function getDefaultProducts()
    {
        return [
            [
                'name' => 'Emergency Loan',
                'code' => 'EMERG-001',
                'category' => self::CATEGORY_EMERGENCY,
                'description' => 'Short-term emergency funding for urgent needs',
                'min_amount' => 1000,
                'max_amount' => 50000,
                'interest_rate' => 15.0,
                'interest_type' => 'flat',
                'min_term_months' => 1,
                'max_term_months' => 12,
                'min_membership_months' => 3,
                'savings_requirement_percentage' => 10,
                'requires_guarantors' => true,
                'min_guarantors' => 1,
                'max_guarantors' => 2,
            ],
            [
                'name' => 'Business Loan',
                'code' => 'BUSI-001',
                'category' => self::CATEGORY_BUSINESS,
                'description' => 'Funding for business expansion and capital',
                'min_amount' => 10000,
                'max_amount' => 500000,
                'interest_rate' => 12.5,
                'interest_type' => 'reducing',
                'min_term_months' => 6,
                'max_term_months' => 36,
                'min_membership_months' => 6,
                'savings_requirement_percentage' => 20,
                'requires_guarantors' => true,
                'min_guarantors' => 2,
                'max_guarantors' => 4,
            ],
            [
                'name' => 'Education Loan',
                'code' => 'EDU-001',
                'category' => self::CATEGORY_EDUCATION,
                'description' => 'Funding for education expenses',
                'min_amount' => 5000,
                'max_amount' => 200000,
                'interest_rate' => 10.0,
                'interest_type' => 'reducing',
                'min_term_months' => 12,
                'max_term_months' => 48,
                'min_membership_months' => 12,
                'savings_requirement_percentage' => 15,
                'requires_guarantors' => true,
                'min_guarantors' => 2,
                'max_guarantors' => 3,
            ],
        ];
    }
}
