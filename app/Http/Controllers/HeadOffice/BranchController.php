<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class BranchController extends Controller
{
    // Display list of all branches
    public function index(Request $request)
    {
        $query = Branch::with(['manager', 'secretary', 'parentBranch'])
            ->where('branch_type', '!=', 'head_office')
            ->latest();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('branch_code', 'like', "%{$search}%")
                  ->orWhere('region', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%")
                  ->orWhere('branch_phone', 'like', "%{$search}%")
                  ->orWhere('branch_email', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by branch type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('branch_type', $request->type);
        }

        // Filter by region
        if ($request->has('region') && $request->region !== 'all') {
            $query->where('region', $request->region);
        }

        $branches = $query->paginate(20);

        // Get unique regions for filter
        $regions = Branch::where('branch_type', '!=', 'head_office')
            ->distinct()
            ->pluck('region')
            ->filter()
            ->sort();

        return view('head-office.branches.index', compact('branches', 'regions'));
    }

    // Show create branch form
    public function create()
    {
        $parentBranches = Branch::where('branch_type', 'main_branch')
            ->where('status', 'active')
            ->get();

        $managers = User::whereIn('role', ['head_office_manager', 'branch_manager'])
            ->where('status', 'active')
            ->get();

        $secretaries = User::where('role', 'branch_secretary')
            ->where('status', 'active')
            ->get();

        $regions = Branch::distinct()->pluck('region')->filter()->sort();

        return view('head-office.branches.create', compact(
            'parentBranches',
            'managers',
            'secretaries',
            'regions'
        ));
    }

    // Store new branch
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:branches,name',
            'branch_type' => 'required|in:main_branch,regional_branch',
            'parent_branch_id' => [
                'nullable',
                Rule::requiredIf($request->branch_type === 'regional_branch'),
                'exists:branches,id'
            ],
            'region' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'physical_address' => 'required|string',
            'branch_phone' => 'nullable|string|max:20',
            'branch_email' => 'nullable|email|max:255',
            'branch_manager_id' => 'nullable|exists:users,id',
            'secretary_id' => 'nullable|exists:users,id',
            'opening_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $branchData = $validator->validated();

        // Generate branch code
        $branchData['branch_code'] = Branch::generateBranchCode(
            $branchData['region'],
            $branchData['district']
        );

        $branchData['status'] = 'active';
        $branchData['created_by'] = auth()->id();

        $branch = Branch::create($branchData);

        // Log activity
        auth()->user()->logActivity(
            'branch_management',
            'Branch Created',
            "Branch {$branch->name} was created",
            [
                'branch_id' => $branch->id,
                'branch_code' => $branch->branch_code,
                'branch_type' => $branch->branch_type,
                'region' => $branch->region,
                'district' => $branch->district
            ],
            null,
            null,
            $branch
        );

        return redirect()->route('head-office.branches.show', $branch->id)
            ->with('success', 'Branch created successfully. Branch Code: ' . $branch->branch_code);
    }

    // Show branch details
   public function show(Branch $branch)
{
    $branch->load(['manager', 'secretary', 'parentBranch', 'childBranches']);

    // Get recent statistics
    $dailyStats = $branch->getDailyStats();
    $monthlySummary = $branch->getMonthlySummary();

    // Get staff members
    $staff = $branch->staff()->with(['branch'])->paginate(10, ['*'], 'staff_page');

    // Get recent members
    $recentMembers = $branch->members()
        ->where('status', 'active')
        ->latest()
        ->limit(10)
        ->get();

    // Get available managers for assignment
    $availableManagers = User::whereIn('role', ['branch_manager', 'head_office_manager'])
        ->where('status', 'active')
        ->where(function($query) use ($branch) {
            $query->whereDoesntHave('managedBranch')
                  ->orWhere('id', $branch->branch_manager_id);
        })
        ->get();

    return view('head-office.branches.show', compact(
        'branch',
        'dailyStats',
        'monthlySummary',
        'staff',
        'recentMembers',
        'availableManagers'
    ));
}

    // Show edit branch form
    public function edit(Branch $branch)
    {
        if ($branch->isHeadOffice()) {
            return redirect()->route('head-office.branches.index')
                ->with('error', 'Cannot edit head office branch.');
        }

        $parentBranches = Branch::where('branch_type', 'main_branch')
            ->where('status', 'active')
            ->where('id', '!=', $branch->id)
            ->get();

        $managers = User::whereIn('role', ['head_office_manager', 'branch_manager'])
            ->where('status', 'active')
            ->get();

        $secretaries = User::where('role', 'branch_secretary')
            ->where('status', 'active')
            ->get();

        $regions = Branch::distinct()->pluck('region')->filter()->sort();

        return view('head-office.branches.edit', compact(
            'branch',
            'parentBranches',
            'managers',
            'secretaries',
            'regions'
        ));
    }

    // Update branch
    public function update(Request $request, Branch $branch)
    {
        if ($branch->isHeadOffice()) {
            return redirect()->back()
                ->with('error', 'Cannot update head office branch.');
        }

        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('branches')->ignore($branch->id)
            ],
            'branch_type' => 'required|in:main_branch,regional_branch',
            'parent_branch_id' => [
                'nullable',
                Rule::requiredIf($request->branch_type === 'regional_branch'),
                'exists:branches,id'
            ],
            'region' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'physical_address' => 'required|string',
            'branch_phone' => 'nullable|string|max:20',
            'branch_email' => 'nullable|email|max:255',
            'branch_manager_id' => 'nullable|exists:users,id',
            'secretary_id' => 'nullable|exists:users,id',
            'opening_date' => 'required|date',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $oldData = $branch->toArray();
        $branch->update($validator->validated());

        // Log changes
        $changes = [];
        foreach ($validator->validated() as $key => $value) {
            if (isset($oldData[$key]) && $oldData[$key] != $value) {
                $changes[$key] = [
                    'old' => $oldData[$key],
                    'new' => $value
                ];
            }
        }

        if (!empty($changes)) {
            auth()->user()->logActivity(
                'branch_management',
                'Branch Updated',
                "Branch {$branch->name} was updated",
                ['changes' => $changes],
                null,
                null,
                $branch
            );
        }

        return redirect()->route('head-office.branches.show', $branch->id)
            ->with('success', 'Branch updated successfully.');
    }

    // Delete branch
    public function destroy(Branch $branch)
    {
        if ($branch->isHeadOffice()) {
            return redirect()->back()
                ->with('error', 'Cannot delete head office branch.');
        }

        // Check if branch has users
        if ($branch->users()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete branch with associated users. Please reassign users first.');
        }

        // Check if branch has child branches
        if ($branch->childBranches()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete branch with child branches. Please reassign child branches first.');
        }

        $branchName = $branch->name;
        $branchCode = $branch->branch_code;

        // Log before deletion
        auth()->user()->logActivity(
            'branch_management',
            'Branch Deleted',
            "Branch {$branchName} was deleted",
            [
                'deleted_branch_id' => $branch->id,
                'deleted_branch_name' => $branchName,
                'deleted_branch_code' => $branchCode
            ],
            null,
            null,
            $branch
        );

        $branch->delete();

        return redirect()->route('head-office.branches.index')
            ->with('success', 'Branch deleted successfully.');
    }

    // Activate branch
    public function activate(Branch $branch)
    {
        if ($branch->isHeadOffice()) {
            return redirect()->back()
                ->with('error', 'Head office branch is always active.');
        }

        if ($branch->isActive()) {
            return redirect()->back()
                ->with('error', 'Branch is already active.');
        }

        $oldStatus = $branch->status;
        $branch->activate();

        // Log status change
        auth()->user()->logActivity(
            'branch_management',
            'Branch Activated',
            "Branch {$branch->name} was activated",
            [
                'old_status' => $oldStatus,
                'new_status' => 'active'
            ],
            null,
            null,
            $branch
        );

        return redirect()->back()
            ->with('success', 'Branch activated successfully.');
    }

    // Deactivate branch
    public function deactivate(Branch $branch)
    {
        if ($branch->isHeadOffice()) {
            return redirect()->back()
                ->with('error', 'Cannot deactivate head office branch.');
        }

        if (!$branch->isActive()) {
            return redirect()->back()
                ->with('error', 'Branch is already inactive.');
        }

        $oldStatus = $branch->status;
        $branch->deactivate();

        // Log status change
        auth()->user()->logActivity(
            'branch_management',
            'Branch Deactivated',
            "Branch {$branch->name} was deactivated",
            [
                'old_status' => $oldStatus,
                'new_status' => 'inactive'
            ],
            null,
            null,
            $branch
        );

        return redirect()->back()
            ->with('success', 'Branch deactivated successfully.');
    }

    // Show branch performance
    public function performance(Branch $branch)
    {
        $branch->load(['manager', 'secretary']);

        // Get performance data for last 6 months
        $performanceData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $month = $date->format('Y-m');
            $summary = $branch->getMonthlySummary($date->year, $date->month);

            $performanceData[] = [
                'month' => $date->format('M Y'),
                'month_key' => $month,
                'deposits' => $summary['deposits'],
                'withdrawals' => $summary['withdrawals'],
                'expenses' => $summary['expenses'],
                'new_members' => $summary['new_members'],
                'net_cashflow' => $summary['deposits'] - $summary['withdrawals']
            ];
        }

        // Get daily performance for last 30 days
        $dailyPerformance = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $stats = $branch->getDailyStats($date->toDateString());

            $dailyPerformance[] = [
                'date' => $date->format('M d'),
                'deposits' => $stats['deposits'],
                'withdrawals' => $stats['withdrawals'],
                'net_cashflow' => $stats['net_cashflow'],
                'transactions_count' => $stats['transactions_count']
            ];
        }

        // Get member growth data
        $memberGrowth = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = $branch->members()
                ->where('status', 'active')
                ->where('created_at', '<=', $date->endOfMonth())
                ->count();

            $memberGrowth[] = [
                'month' => $date->format('M Y'),
                'members' => $count
            ];
        }

        return view('head-office.branches.performance', compact(
            'branch',
            'performanceData',
            'dailyPerformance',
            'memberGrowth'
        ));
    }

    // Show branch statistics
   // Show branch statistics
public function statistics(Branch $branch)
{
    $branch->load(['manager', 'secretary']);

    // Get current statistics using the new helper methods
    $stats = [
        'total_members' => $branch->total_members,
        'total_staff' => $branch->total_staff,
        'active_loans' => $branch->getLoans()
            ->whereIn('loans.status', ['active', 'disbursed'])
            ->count(),
        'total_savings' => $branch->getSavings()
            ->where('savings.status', 'verified')
            ->sum('savings.amount'),
        'total_loan_balance' => $branch->getLoans()
            ->whereIn('loans.status', ['active', 'disbursed'])
            ->sum('loans.balance'),
        'total_expenses' => $branch->getExpenses()
            ->where('expenses.status', 'paid')
            ->sum('expenses.amount'),
        'member_growth_rate' => $this->calculateGrowthRate($branch, 'members'),
        'savings_growth_rate' => $this->calculateGrowthRate($branch, 'savings'),
    ];

    // Get top members by savings
    $topSavers = $branch->members()
        ->where('users.status', 'active')
        ->with(['savingsBalance'])
        ->get()
        ->map(function($user) {
            return [
                'user' => $user,
                'savings_balance' => $user->getCurrentSavingsBalance()
            ];
        })
        ->sortByDesc('savings_balance')
        ->take(10);

    // Get loan statistics
   // Get loan statistics
$loanStats = [
    'by_status' => $branch->getLoans()
        ->selectRaw('loans.status, count(*) as count, sum(loans.principal_amount) as total_amount')
        ->groupBy('loans.status')
        ->get(),
    'by_product' => $branch->getLoans()
        ->selectRaw('loan_product_id, count(*) as count, sum(loans.principal_amount) as total_amount')
        ->groupBy('loan_product_id')
        ->with('loanProduct')
        ->get(),
];

    return view('head-office.branches.statistics', compact(
        'branch',
        'stats',
        'topSavers',
        'loanStats'
    ));
}

    // Show branch users
    public function users(Branch $branch, Request $request)
{
    $query = $branch->users()->with(['branch'])->latest();

    // Filter by role
    if ($request->has('role') && $request->role !== 'all') {
        if ($request->role === 'staff') {
            // Filter for all staff roles
            $query->whereIn('role', [
                'branch_manager',
                'branch_secretary',
                'branch_treasurer',
                'mobile_treasurer'
            ]);
        } else {
            $query->where('role', $request->role);
        }
    }

    // Filter by status
    if ($request->has('status') && $request->status !== 'all') {
        $query->where('status', $request->status);
    }

    // Search functionality
    if ($request->has('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('member_number', 'like', "%{$search}%")
              ->orWhere('staff_id', 'like', "%{$search}%");
        });
    }

    $users = $query->paginate(20);

    return view('head-office.branches.users', compact('branch', 'users'));
}

    // Assign manager to branch
    public function assignManager(Request $request, Branch $branch)
    {
        $validator = Validator::make($request->all(), [
            'manager_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::find($request->manager_id);

        if (!$user || !in_array($user->role, ['branch_manager', 'head_office_manager'])) {
            return redirect()->back()
                ->with('error', 'Selected user must be a branch manager or head office manager.');
        }

        if (!$user->isActive()) {
            return redirect()->back()
                ->with('error', 'Selected user is not active.');
        }

        $oldManager = $branch->manager;
        $branch->assignManager($user->id);

        // Log assignment
        auth()->user()->logActivity(
            'branch_management',
            'Manager Assigned',
            "Manager {$user->full_name} was assigned to branch {$branch->name}",
            [
                'branch_id' => $branch->id,
                'branch_name' => $branch->name,
                'new_manager_id' => $user->id,
                'new_manager_name' => $user->full_name,
                'old_manager_id' => $oldManager ? $oldManager->id : null,
                'old_manager_name' => $oldManager ? $oldManager->full_name : null
            ],
            null,
            null,
            $branch
        );

        return redirect()->back()
            ->with('success', 'Manager assigned successfully.');
    }

    // Unassign manager from branch
    public function unassignManager(Branch $branch)
    {
        if (!$branch->hasManager()) {
            return redirect()->back()
                ->with('error', 'Branch has no manager assigned.');
        }

        $oldManager = $branch->manager;
        $branch->unassignManager();

        // Log unassignment
        auth()->user()->logActivity(
            'branch_management',
            'Manager Unassigned',
            "Manager {$oldManager->full_name} was unassigned from branch {$branch->name}",
            [
                'branch_id' => $branch->id,
                'branch_name' => $branch->name,
                'old_manager_id' => $oldManager->id,
                'old_manager_name' => $oldManager->full_name
            ],
            null,
            null,
            $branch
        );

        return redirect()->back()
            ->with('success', 'Manager unassigned successfully.');
    }

    // Show daily stats
    public function dailyStats(Branch $branch, $date = null)
    {
        $date = $date ? Carbon::parse($date) : now();
        $stats = $branch->getDailyStats($date->toDateString());

        // Get transactions for the day
        $transactions = $branch->savings()
            ->where('status', 'verified')
            ->whereDate('created_at', $date->toDateString())
            ->with(['user'])
            ->latest()
            ->paginate(20);

        // Get previous and next days
        $prevDate = $date->copy()->subDay();
        $nextDate = $date->copy()->addDay();

        return view('head-office.branches.daily-stats', compact(
            'branch',
            'stats',
            'transactions',
            'date',
            'prevDate',
            'nextDate'
        ));
    }

    // Show monthly summary
    public function monthlySummary(Branch $branch, $year = null, $month = null)
    {
        $year = $year ?? now()->year;
        $month = $month ?? now()->month;

        $date = Carbon::createFromDate($year, $month, 1);
        $summary = $branch->getMonthlySummary($year, $month);

        // Get daily breakdown for the month
        $dailyBreakdown = [];
        $daysInMonth = $date->daysInMonth;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = $date->copy()->day($day);
            $dailyStats = $branch->getDailyStats($currentDate->toDateString());

            $dailyBreakdown[] = [
                'date' => $currentDate->format('Y-m-d'),
                'day' => $currentDate->format('d'),
                'deposits' => $dailyStats['deposits'],
                'withdrawals' => $dailyStats['withdrawals'],
                'net_cashflow' => $dailyStats['net_cashflow'],
                'transactions_count' => $dailyStats['transactions_count']
            ];
        }

        // Get previous and next months
        $prevMonth = $date->copy()->subMonth();
        $nextMonth = $date->copy()->addMonth();

        return view('head-office.branches.monthly-summary', compact(
            'branch',
            'summary',
            'dailyBreakdown',
            'date',
            'prevMonth',
            'nextMonth'
        ));
    }

    // Helper method to calculate growth rate
    private function calculateGrowthRate(Branch $branch, $type)
{
    $currentMonth = now()->startOfMonth();
    $previousMonth = now()->subMonth()->startOfMonth();

    if ($type === 'members') {
        $currentCount = $branch->members()
            ->where('users.status', 'active')
            ->where('users.created_at', '<=', $currentMonth->endOfMonth())
            ->count();

        $previousCount = $branch->members()
            ->where('users.status', 'active')
            ->where('users.created_at', '<=', $previousMonth->endOfMonth())
            ->count();
    } else {
        $currentCount = $branch->getSavings()
            ->where('savings.status', 'verified')
            ->where('savings.created_at', '<=', $currentMonth->endOfMonth())
            ->sum('savings.amount');

        $previousCount = $branch->getSavings()
            ->where('savings.status', 'verified')
            ->where('savings.created_at', '<=', $previousMonth->endOfMonth())
            ->sum('savings.amount');
    }

    if ($previousCount == 0) {
        return $currentCount > 0 ? 100 : 0;
    }

    return (($currentCount - $previousCount) / $previousCount) * 100;
}
}
