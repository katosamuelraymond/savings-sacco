<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        // Basic Information
        'first_name',
        'last_name',
        'middle_name',
        'gender',
        'date_of_birth',

        // Contact Information
        'email',
        'phone',
        'address',

        // Authentication
        'password',

        // Branch Information
        'branch_id',
        'registered_at_branch_id',

        // Role & Access
        'role',

        // Employment
        'occupation',
        'employment_status',

        // Member Information
        'member_number',
        'date_joined',

        // Staff Information
        'staff_id',
        'position',
        'employment_date',
        'treasurer_type',
        'operational_area',

        // Status
        'status',
        'suspension_reason',

        // Documents
        'national_id_path',
        'profile_picture',

        // Next of Kin
        'next_of_kin_name',
        'next_of_kin_relationship',
        'next_of_kin_contact',

        // Identification
        'id_number',
        'id_type',

        // Terms
        'has_agreed_to_terms',
        'terms_agreed_at',

        // Audit
        'approved_by',
        'approved_at',
        'approval_notes',
        'last_login_at',
        'last_login_ip',
        'created_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
        'date_joined' => 'date',
        'employment_date' => 'date',
        'approved_at' => 'datetime',
        'terms_agreed_at' => 'datetime',
        'last_login_at' => 'datetime',
        'has_agreed_to_terms' => 'boolean',
        'branch_id' => 'integer',
        'registered_at_branch_id' => 'integer',
    ];

    // Add computed attributes
    protected $appends = ['is_approved', 'name', 'full_name', 'branch_name', 'role_label'];

    // ========== ROLE CONSTANTS ==========
    const ROLE_SYSTEM_ADMIN = 'system_admin';
    const ROLE_HEAD_OFFICE_ADMIN = 'head_office_admin';
    const ROLE_HEAD_OFFICE_MANAGER = 'head_office_manager';
    const ROLE_BRANCH_MANAGER = 'branch_manager';
    const ROLE_BRANCH_SECRETARY = 'branch_secretary';
    const ROLE_BRANCH_TREASURER = 'branch_treasurer';
    const ROLE_MOBILE_TREASURER = 'mobile_treasurer';
    const ROLE_MEMBER = 'member';

    // ========== RELATIONSHIPS ==========

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function registeredAtBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'registered_at_branch_id');
    }

    public function savings(): HasMany
    {
        return $this->hasMany(Saving::class);
    }

    public function savingsBalance()
    {
        return $this->hasOne(SavingsBalance::class, 'user_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'member_id');
    }

    public function loanRepayments(): HasMany
    {
        return $this->hasMany(LoanRepayment::class, 'member_id');
    }

    public function recordedTransactions(): HasMany
    {
        return $this->hasMany(Saving::class, 'recorded_by');
    }

    public function approvedLoans(): HasMany
    {
        return $this->hasMany(Loan::class, 'approved_by');
    }

    public function treasurerAssignments(): HasMany
    {
        return $this->hasMany(TreasurerAssignment::class, 'treasurer_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user's activity logs
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }

    /**
     * Get logs where this user was the target
     */
    public function targetedActivityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'loggable');
    }

    // ========== SCOPES ==========

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeSystemAdmins($query)
    {
        return $query->where('role', 'system_admin');
    }

    public function scopeMembers($query)
    {
        return $query->where('role', 'member');
    }

    public function scopeHeadOfficeAdmins($query)
    {
        return $query->where('role', 'head_office_admin');
    }

    public function scopeHeadOfficeManagers($query)
    {
        return $query->where('role', 'head_office_manager');
    }

    public function scopeBranchManagers($query)
    {
        return $query->where('role', 'branch_manager');
    }

    public function scopeBranchSecretaries($query)
    {
        return $query->where('role', 'branch_secretary');
    }

    public function scopeBranchTreasurers($query)
    {
        return $query->where('role', 'branch_treasurer');
    }

    public function scopeMobileTreasurers($query)
    {
        return $query->where('role', 'mobile_treasurer');
    }

    public function scopeAllTreasurers($query)
    {
        return $query->whereIn('role', ['branch_treasurer', 'mobile_treasurer']);
    }

    public function scopeHeadOfficeStaff($query)
    {
        return $query->whereIn('role', ['head_office_admin', 'head_office_manager']);
    }

    public function scopeAllStaff($query)
    {
        return $query->whereIn('role', [
            'system_admin',
            'head_office_admin',
            'head_office_manager',
            'branch_manager',
            'branch_secretary',
            'branch_treasurer',
            'mobile_treasurer'
        ]);
    }

    // ========== ATTRIBUTE ACCESSORS ==========

    public function getIsApprovedAttribute(): bool
    {
        return $this->status === 'active';
    }

    public function getNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getFullNameAttribute(): string
    {
        $name = $this->first_name;
        if ($this->middle_name) {
            $name .= ' ' . $this->middle_name;
        }
        $name .= ' ' . $this->last_name;
        return trim($name);
    }

    public function getBranchNameAttribute(): string
    {
        return $this->branch ? $this->branch->name : 'No Branch Assigned';
    }

    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'system_admin' => 'System Administrator',
            'head_office_admin' => 'Head Office Admin',
            'head_office_manager' => 'Head Office Manager',
            'branch_manager' => 'Branch Manager',
            'branch_secretary' => 'Branch Secretary',
            'branch_treasurer' => 'Branch Treasurer',
            'mobile_treasurer' => 'Mobile Treasurer',
            'member' => 'Member',
            default => ucfirst(str_replace('_', ' ', $this->role)),
        };
    }

    public function getLoginCountAttribute(): int
    {
        return $this->activityLogs()->where('type', 'login')->count();
    }

    public function getLastLoginAttribute(): ?ActivityLog
    {
        return $this->activityLogs()->where('type', 'login')->latest()->first();
    }

    public function getThisMonthActivityCountAttribute(): int
    {
        return $this->activityLogs()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
    }

    public function getActivityScoreAttribute(): float
    {
        $thirtyDaysAgo = now()->subDays(30);
        $activeDays = $this->activityLogs()
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->distinct()
            ->count(DB::raw('DATE(created_at)'));

        return round(($activeDays / 30) * 100, 1);
    }

    // ========== STATUS CHECK METHODS ==========

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    // ========== ROLE CHECK METHODS ==========

    public function isSystemAdmin(): bool
    {
        return $this->role === 'system_admin';
    }

    public function isHeadOfficeAdmin(): bool
    {
        return $this->role === 'head_office_admin';
    }

    public function isHeadOfficeManager(): bool
    {
        return $this->role === 'head_office_manager';
    }

    public function isBranchManager(): bool
    {
        return $this->role === 'branch_manager';
    }

    public function isBranchSecretary(): bool
    {
        return $this->role === 'branch_secretary';
    }

    public function isBranchTreasurer(): bool
    {
        return $this->role === 'branch_treasurer';
    }

    public function isMobileTreasurer(): bool
    {
        return $this->role === 'mobile_treasurer';
    }

    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    public function isTreasurer(): bool
    {
        return $this->isBranchTreasurer() || $this->isMobileTreasurer();
    }

    public function isStaff(): bool
    {
        return !$this->isMember();
    }

    // ========== PERMISSION CHECK METHODS ==========

    public function canRecordDeposit(): bool
    {
        return $this->isTreasurer();
    }

    public function canRecordWithdrawal(): bool
    {
        return $this->isBranchTreasurer();
    }

    public function canRecordLoanRepayment(): bool
    {
        return $this->isTreasurer();
    }

    public function canAccessBranch($branchId): bool
    {
        if ($this->isSystemAdmin() || $this->isHeadOfficeAdmin() || $this->isHeadOfficeManager()) {
            return true;
        }

        return $this->branch_id == $branchId;
    }

    // ========== BUSINESS LOGIC METHODS ==========

    public function canLogin(): bool
    {
        return $this->isActive() && ($this->email || $this->phone) && $this->password;
    }

    public function recordLogin($ipAddress = null): void
    {
        $this->update([
            'last_login_at' => now(),
            'last_login_ip' => $ipAddress ?? request()->ip(),
        ]);
    }

    public function approve($approvedById, $notes = null): void
    {
        $this->update([
            'status' => 'active',
            'approved_by' => $approvedById,
            'approved_at' => now(),
            'approval_notes' => $notes,
        ]);

        // Generate member number if not exists
        if ($this->isMember() && !$this->member_number) {
            $this->generateMemberNumber();
        }
    }

    public function suspend($reason): void
    {
        $this->update([
            'status' => 'suspended',
            'suspension_reason' => $reason,
        ]);
    }

    public function activate(): void
    {
        $this->update([
            'status' => 'active',
            'suspension_reason' => null,
        ]);
    }

    public function generateMemberNumber(): string
    {
        if (!$this->isMember()) {
            return '';
        }

        if (!$this->member_number) {
            $branchCode = $this->branch ? substr($this->branch->branch_code, 0, 3) : 'MAIN';
            $year = date('Y');
            $sequence = str_pad(User::whereYear('created_at', $year)->count() + 1, 4, '0', STR_PAD_LEFT);
            $memberNumber = "{$branchCode}-{$year}-{$sequence}";

            $this->update(['member_number' => $memberNumber]);
            return $memberNumber;
        }

        return $this->member_number;
    }

    /**
     * Log user activity
     */
    public function logActivity(string $type, string $action, ?string $description = null, ?array $data = null, ?string $ip = null, ?string $userAgent = null, ?Model $loggable = null, ?string $reference = null): ActivityLog
    {
        $location = null;
        if ($ip) {
            // You can implement IP to location conversion here
            // For example using a service like ipinfo.io
        }

        return ActivityLog::create([
            'user_id' => $this->id,
            'type' => $type,
            'action' => $action,
            'description' => $description,
            'data' => $data,
            'ip_address' => $ip ?? request()->ip(),
            'user_agent' => $userAgent ?? request()->userAgent(),
            'location' => $location,
            'loggable_id' => $loggable ? $loggable->id : null,
            'loggable_type' => $loggable ? get_class($loggable) : null,
            'reference_number' => $reference
        ]);
    }

    // ========== SAVINGS BALANCE METHODS ==========

    public function getCurrentSavingsBalance(): float
    {
        if (!$this->isMember()) {
            return 0;
        }

        return $this->savingsBalance()->latest()->first()->current_balance ?? 0;
    }

    public function getAvailableSavingsBalance(): float
    {
        if (!$this->isMember()) {
            return 0;
        }

        return $this->savingsBalance()->latest()->first()->available_balance ?? 0;
    }

    // ========== LOAN METHODS ==========

    /**
     * Check if user can apply for a loan
     */
    public function canApplyForLoan($amount): bool
    {
        if (!$this->isMember()) {
            return false;
        }

        // Check if member has active loans
        $activeLoans = $this->loans()
            ->whereIn('status', [Loan::STATUS_ACTIVE, Loan::STATUS_APPROVED, Loan::STATUS_DISBURSED])
            ->count();

        if ($activeLoans > 0) {
            return false;
        }

        // Check if member has defaulted loans
        $defaultedLoans = $this->loans()
            ->where('status', Loan::STATUS_DEFAULTED)
            ->count();

        if ($defaultedLoans > 0) {
            return false;
        }

        // Check membership duration (minimum 3 months)
        if ($this->date_joined && $this->date_joined->diffInMonths(now()) < 3) {
            return false;
        }

        // Check savings history
        $savingsBalance = $this->getCurrentSavingsBalance();
        $minimumSavings = $amount * 0.1; // 10% of loan amount

        return $savingsBalance >= $minimumSavings;
    }

    /**
     * Get maximum loan amount user can apply for
     */
    public function getMaxLoanAmount(): float
    {
        if (!$this->isMember()) {
            return 0;
        }

        $savingsBalance = $this->getCurrentSavingsBalance();

        // Maximum loan is 3x savings balance (typical SACCO rule)
        $maxLoan = $savingsBalance * 3;

        // Cap at 1,000,000 (adjust as needed)
        return min($maxLoan, 1000000);
    }

    /**
     * Get active loans
     */
    public function getActiveLoans()
    {
        return $this->loans()
            ->whereIn('status', [Loan::STATUS_ACTIVE, Loan::STATUS_DISBURSED])
            ->get();
    }

    /**
     * Get total loan balance
     */
    public function getTotalLoanBalance(): float
    {
        return $this->loans()
            ->whereIn('status', [Loan::STATUS_ACTIVE, Loan::STATUS_DISBURSED])
            ->sum('balance');
    }

    // For branch manager
    /**
 * Get the branch this user manages (for branch managers)
 */
public function managedBranch(): HasOne
{
    return $this->hasOne(Branch::class, 'branch_manager_id');
}

    // ========== ELOQUENT EVENTS ==========

    protected static function boot()
    {
        parent::boot();

        static::created(function ($user) {
            if ($user->isMember()) {
                // Create savings balance record
                SavingsBalance::create([
                    'user_id' => $user->id,
                    'branch_id' => $user->branch_id,
                    'current_balance' => 0,
                    'available_balance' => 0,
                ]);
            }
        });
    }





    /**
     * Get all activities for this user (both as actor and target)
     */
    public function getAllActivitiesAttribute()
    {
        return ActivityLog::where(function($query) {
            $query->where('user_id', $this->id)
                  ->orWhere(function($q) {
                      $q->where('loggable_id', $this->id)
                        ->where('loggable_type', User::class);
                  });
        })->orderBy('created_at', 'desc');
    }

    /**
     * Create an activity log
     */
    public function createActivityLog($type, $action, $description = null, $data = null, $loggable = null, $reference = null)
    {
        return ActivityLog::create([
            'user_id' => $this->id,
            'type' => $type,
            'action' => $action,
            'description' => $description,
            'data' => $data,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'loggable_id' => $loggable ? $loggable->id : null,
            'loggable_type' => $loggable ? get_class($loggable) : null,
            'reference_number' => $reference
        ]);
    }



    /**
     * Get last login log
     */
    public function getLastLoginLogAttribute()
    {
        return $this->activityLogs()->where('type', 'login')->latest()->first();
    }

// Add these methods to your existing User model:

/**
 * Add forced savings to member's account
 */
public function addForcedSavings($amount, $description = null)
{
    if (!$this->isMember()) {
        throw new \Exception('Only members can have forced savings');
    }

    return DB::transaction(function () use ($amount, $description) {
        // Create savings transaction
        $transaction = Saving::createTransaction([
            'user_id' => $this->id,
            'amount' => $amount,
            'transaction_type' => Saving::TYPE_DEPOSIT,
            'payment_method' => 'forced_savings',
            'description' => $description ?? 'Forced savings from loan repayment',
            'category_id' => $this->getForcedSavingsCategoryId(),
        ], auth()->user());

        return $transaction;
    });
}

/**
 * Withdraw from savings for buffer use
 */
public function withdrawFromSavings($amount, $description = null)
{
    if (!$this->isMember()) {
        throw new \Exception('Only members can withdraw from savings');
    }

    // Check minimum savings buffer
    $settings = LoanSetting::getSettings();
    $currentBalance = $this->getCurrentSavingsBalance();

    if (($currentBalance - $amount) < $settings->min_savings_buffer) {
        throw new \Exception('Withdrawal would drop savings below minimum buffer');
    }

    return DB::transaction(function () use ($amount, $description) {
        // Create savings transaction
        $transaction = Saving::createTransaction([
            'user_id' => $this->id,
            'amount' => $amount,
            'transaction_type' => Saving::TYPE_WITHDRAWAL,
            'payment_method' => 'savings_buffer',
            'description' => $description ?? 'Savings buffer for loan payment',
            'category_id' => $this->getSavingsBufferCategoryId(),
            'withdrawal_purpose' => 'loan_buffer',
        ], auth()->user());

        return $transaction;
    });
}

/**
 * Get category ID for forced savings (create if doesn't exist)
 */
private function getForcedSavingsCategoryId()
{
    $category = TransactionCategory::firstOrCreate(
        ['code' => 'FORCED_SAVINGS'],
        [
            'name' => 'Forced Savings',
            'type' => 'income',
            'sub_type' => 'savings_deposit',
            'description' => 'Forced savings from loan repayments',
            'allow_member_use' => false,
            'is_system_category' => true,
            'is_active' => true,
        ]
    );

    return $category->id;
}

/**
 * Get category ID for savings buffer withdrawals
 */
private function getSavingsBufferCategoryId()
{
    $category = TransactionCategory::firstOrCreate(
        ['code' => 'SAVINGS_BUFFER'],
        [
            'name' => 'Savings Buffer Withdrawal',
            'type' => 'expense',
            'sub_type' => 'savings_withdrawal',
            'description' => 'Withdrawal for loan payment buffer',
            'allow_member_use' => false,
            'is_system_category' => true,
            'is_active' => true,
        ]
    );

    return $category->id;
}



/**
 * Check if user has Head Office authority
 */
public function isHeadOffice(): bool
{
    return $this->isHeadOfficeAdmin() || $this->isHeadOfficeManager() || $this->isSystemAdmin();
}


}

