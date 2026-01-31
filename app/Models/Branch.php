<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'branch_code',
        'name',
        'branch_type',
        'parent_branch_id',
        'region',
        'district',
        'physical_address',
        'branch_phone',
        'branch_email',
        'branch_manager_id',
        'secretary_id',
        'opening_date',
        'status',
        'created_by',
    ];

    protected $casts = [
        'opening_date' => 'date',
    ];

    protected $appends = ['status_label', 'type_label', 'total_members', 'total_staff'];

    // ========== RELATIONSHIPS ==========

    public function manager()
    {
        return $this->belongsTo(User::class, 'branch_manager_id');
    }

    public function secretary()
    {
        return $this->belongsTo(User::class, 'secretary_id');
    }

    public function parentBranch()
    {
        return $this->belongsTo(Branch::class, 'parent_branch_id');
    }

    public function childBranches()
    {
        return $this->hasMany(Branch::class, 'parent_branch_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function staff()
    {
        return $this->hasMany(User::class)->whereIn('role', ['branch_manager', 'branch_secretary', 'branch_treasurer', 'mobile_treasurer']);
    }

    public function treasurers()
    {
        return $this->hasMany(User::class)->where('role', 'treasurer');
    }

    public function members()
    {
        return $this->hasMany(User::class)->where('role', 'member');
    }

    public function approvedMembers()
    {
        return $this->members()->where('users.status', 'active');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function savings()
    {
        return $this->hasManyThrough(Saving::class, User::class);
    }



    // ========== SCOPES ==========

    public function scopeActive($query)
    {
        return $query->where('branches.status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('branches.status', 'inactive');
    }

    public function scopeHeadOffice($query)
    {
        return $query->where('branch_type', 'head_office');
    }

    public function scopeMainBranches($query)
    {
        return $query->where('branch_type', 'main_branch');
    }

    public function scopeRegionalBranches($query)
    {
        return $query->where('branch_type', 'regional_branch');
    }

    public function scopeWithManager($query)
    {
        return $query->whereNotNull('branches.branch_manager_id');
    }

    public function scopeWithoutManager($query)
    {
        return $query->whereNull('branches.branch_manager_id');
    }

    // ========== ACCESSORS ==========

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'active' => 'Active',
            'inactive' => 'Inactive',
            default => 'Unknown',
        };
    }

    public function getTypeLabelAttribute()
    {
        return match($this->branch_type) {
            'head_office' => 'Head Office',
            'main_branch' => 'Main Branch',
            'regional_branch' => 'Regional Branch',
            default => ucfirst(str_replace('_', ' ', $this->branch_type)),
        };
    }

    public function getTotalMembersAttribute()
    {
        return $this->approvedMembers()->count();
    }

    public function getTotalStaffAttribute()
    {
        return $this->staff()->count();
    }

    public function getFullAddressAttribute()
    {
        return "{$this->physical_address}, {$this->district}, {$this->region}";
    }

    // ========== HELPER METHODS ==========

    public function isHeadOffice()
    {
        return $this->branch_type === 'head_office';
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function hasManager()
    {
        return !is_null($this->branch_manager_id);
    }

    public function hasSecretary()
    {
        return !is_null($this->secretary_id);
    }

    public function getDailyStats($date = null)
    {
        $date = $date ?? now()->toDateString();

        return [
            'date' => $date,
            'deposits' => $this->getTotalDeposits($date),
            'withdrawals' => $this->getTotalWithdrawals($date),
            'net_cashflow' => $this->getNetCashflow($date),
            'transactions_count' => $this->getTransactionsCount($date),
        ];
    }

    public function getTotalDeposits($date = null)
    {
        $query = $this->savings()
            ->where('savings.transaction_type', 'deposit')
            ->where('savings.status', 'verified');

        if ($date) {
            $query->whereDate('savings.created_at', $date);
        }

        return $query->sum('savings.amount') ?? 0;
    }

    public function getTotalWithdrawals($date = null)
    {
        $query = $this->savings()
            ->where('savings.transaction_type', 'withdrawal')
            ->where('savings.status', 'verified');

        if ($date) {
            $query->whereDate('savings.created_at', $date);
        }

        return $query->sum('savings.amount') ?? 0;
    }

    public function getNetCashflow($date = null)
    {
        return $this->getTotalDeposits($date) - $this->getTotalWithdrawals($date);
    }

    public function getTransactionsCount($date = null)
    {
        $query = $this->savings()->where('savings.status', 'verified');

        if ($date) {
            $query->whereDate('savings.created_at', $date);
        }

        return $query->count();
    }

    public function getMonthlySummary($year = null, $month = null)
    {
        $year = $year ?? now()->year;
        $month = $month ?? now()->month;

        $startDate = now()->setYear($year)->setMonth($month)->startOfMonth();
        $endDate = now()->setYear($year)->setMonth($month)->endOfMonth();

        return [
            'month' => $startDate->format('F Y'),
            'deposits' => $this->savings()
                ->where('savings.transaction_type', 'deposit')
                ->where('savings.status', 'verified')
                ->whereBetween('savings.created_at', [$startDate, $endDate])
                ->sum('savings.amount') ?? 0,
            'withdrawals' => $this->savings()
                ->where('savings.transaction_type', 'withdrawal')
                ->where('savings.status', 'verified')
                ->whereBetween('savings.created_at', [$startDate, $endDate])
                ->sum('savings.amount') ?? 0,
            'expenses' => $this->expenses()
                ->where('expenses.status', 'paid')
                ->whereBetween('expenses.expense_date', [$startDate, $endDate])
                ->sum('expenses.amount') ?? 0,
            'new_members' => $this->members()
                ->whereBetween('users.date_joined', [$startDate, $endDate])
                ->count(),
        ];
    }

    public function activate()
    {
        $this->update(['status' => 'active']);
        return $this;
    }

    public function deactivate()
    {
        $this->update(['status' => 'inactive']);
        return $this;
    }

    public function assignManager($userId)
    {
        $user = User::find($userId);

        if (!$user || !in_array($user->role, ['branch_manager', 'head_office_manager'])) {
            return false;
        }

        $this->update(['branch_manager_id' => $userId]);
        return true;
    }

    public function assignSecretary($userId)
    {
        $user = User::find($userId);

        if (!$user || !in_array($user->role, ['branch_secretary'])) {
            return false;
        }

        $this->update(['secretary_id' => $userId]);
        return true;
    }

    // ========== STATIC METHODS ==========

    public static function getHeadOffice()
    {
        return self::where('branch_type', 'head_office')->first();
    }

    public static function getActiveBranches()
    {
        return self::where('branch_type', '!=', 'head_office')
            ->where('status', 'active')
            ->get();
    }

    public static function getBranchesWithoutManagers()
    {
        return self::where('branch_type', '!=', 'head_office')
            ->where('status', 'active')
            ->whereNull('branch_manager_id')
            ->get();
    }

    public static function generateBranchCode($region, $district)
    {
        $regionCode = strtoupper(substr($region, 0, 3));
        $districtCode = strtoupper(substr($district, 0, 3));
        $count = self::where('region', $region)
            ->where('district', $district)
            ->count() + 1;

        return "BR-{$regionCode}{$districtCode}-" . str_pad($count, 3, '0', STR_PAD_LEFT);
    }



    // In Branch.php model, add these methods:
public function getLoans()
{
    return Loan::whereHas('member', function($query) {
        $query->where('branch_id', $this->id);
    });
}

public function getSavings()
{
    return Saving::whereHas('user', function($query) {
        $query->where('branch_id', $this->id);
    });
}

public function getExpenses()
{
    return Expense::where('branch_id', $this->id);
}
}
