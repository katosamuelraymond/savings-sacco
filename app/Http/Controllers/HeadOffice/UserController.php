<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Branch;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class UserController extends Controller
{
    // Display list of all users
    public function index(Request $request)
    {
        $query = User::with(['branch', 'approver'])->latest();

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

        // Filter by role
        if ($request->has('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by branch
        if ($request->has('branch_id') && $request->branch_id !== 'all') {
            $query->where('branch_id', $request->branch_id);
        }

        $users = $query->paginate(20);
        $branches = Branch::where('status', 'active')->get();
        $roles = [
            'system_admin' => 'System Admin',
            'head_office_admin' => 'Head Office Admin',
            'head_office_manager' => 'Head Office Manager',
            'branch_manager' => 'Branch Manager',
            'branch_secretary' => 'Branch Secretary',
            'branch_treasurer' => 'Branch Treasurer',
            'mobile_treasurer' => 'Mobile Treasurer',
            'member' => 'Member',
        ];

        return view('head-office.users.index', compact('users', 'branches', 'roles'));
    }

    // Show create user form
    public function create()
    {
        $branches = Branch::where('status', 'active')->get();
        $roles = [
            'head_office_admin' => 'Head Office Admin',
            'head_office_manager' => 'Head Office Manager',
            'branch_manager' => 'Branch Manager',
            'branch_secretary' => 'Branch Secretary',
            'branch_treasurer' => 'Branch Treasurer',
            'mobile_treasurer' => 'Mobile Treasurer',
        ];

        return view('head-office.users.create', compact('branches', 'roles'));
    }

    // Store new user - USING MODEL LOGGING METHOD
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'phone' => 'required|string|unique:users,phone',
            'role' => 'required|in:head_office_admin,head_office_manager,branch_manager,branch_secretary,branch_treasurer,mobile_treasurer',
            'branch_id' => Rule::requiredIf(in_array($request->role, ['branch_manager', 'branch_secretary', 'branch_treasurer', 'mobile_treasurer'])),
            'position' => 'nullable|string|max:255',
            'employment_date' => 'nullable|date',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $userData = $validator->validated();
        $userData['password'] = Hash::make($request->password);
        $userData['status'] = 'active';
        $userData['approved_by'] = auth()->id();
        $userData['approved_at'] = now();
        $userData['created_by'] = auth()->id();

        // Generate staff ID
        if (!$request->staff_id) {
            $userData['staff_id'] = 'STAFF-' . strtoupper(substr($userData['role'], 0, 3)) . '-' . date('Y') . '-' . str_pad(User::count() + 1, 4, '0', STR_PAD_LEFT);
        }

        $user = User::create($userData);

        // LOG USER CREATION - USING MODEL METHOD
        auth()->user()->logActivity(
            'system',
            'User Created',
            "User account was created for {$user->full_name}",
            [
                'user_id' => $user->id,
                'role' => $user->role,
                'status' => $user->status,
                'staff_id' => $user->staff_id,
                'member_number' => $user->member_number
            ],
            null, // ip (auto from request)
            null, // userAgent (auto from request)
            $user // loggable
        );

        return redirect()->route('head-office.users.show', $user->id)
            ->with('success', 'User created successfully. Staff ID: ' . $user->staff_id);
    }

    // Show user details
    public function show(User $user)
    {
        $user->load(['branch', 'approver', 'creator']);
        return view('head-office.users.show', compact('user'));
    }

    // Show edit user form
   public function edit(User $user)
{
    $branches = Branch::where('status', 'active')->get();


    $roles = [
        'system_admin' => 'System Admin',
        'head_office_admin' => 'Head Office Admin',
        'head_office_manager' => 'Head Office Manager',
        'branch_manager' => 'Branch Manager',
        'branch_secretary' => 'Branch Secretary',
        'branch_treasurer' => 'Branch Treasurer',
        'mobile_treasurer' => 'Mobile Treasurer',
        'member' => 'Member', // Add member role
    ];

    return view('head-office.users.edit', compact('user', 'branches', 'roles'));
}

    // Update user - USING MODEL LOGGING METHOD
   // Update user - USING MODEL LOGGING METHOD
public function update(Request $request, User $user)
{
    $oldData = $user->toArray();

    $validator = Validator::make($request->all(), [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'nullable|email|unique:users,email,' . $user->id,
        'phone' => 'required|string|unique:users,phone,' . $user->id,
        'role' => 'required|in:head_office_admin,head_office_manager,branch_manager,branch_secretary,branch_treasurer,mobile_treasurer',
        'branch_id' => Rule::requiredIf(in_array($request->role, ['branch_manager', 'branch_secretary', 'branch_treasurer', 'mobile_treasurer'])),
        'position' => 'nullable|string|max:255',
        'employment_date' => 'nullable|date',
        'password' => 'nullable|string|min:8|confirmed',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    $userData = $validator->validated();

    if ($request->filled('password')) {
        $userData['password'] = Hash::make($request->password);

        // LOG PASSWORD RESET - USING MODEL METHOD
        auth()->user()->logActivity(
            'password_reset',
            'Password Reset',
            "Password was reset for {$user->full_name}",
            null,
            null,
            null,
            $user
        );
    } else {
        unset($userData['password']);
    }

    $user->update($userData);

    // LOG PROFILE UPDATE - Check for changes
    $changes = [];
    foreach ($userData as $key => $value) {
        if (isset($oldData[$key]) && $oldData[$key] != $value) {
            $changes[$key] = [
                'old' => $oldData[$key],
                'new' => $value
            ];
        }
    }

    if (!empty($changes)) {
        auth()->user()->logActivity(
            'profile_update',
            'Profile Updated',
            "User profile was updated for {$user->full_name}",
            ['changes' => $changes],
            null,
            null,
            $user
        );
    }

    // FIX: Use redirect()->route() instead of redirect()->view()
    return redirect()->route('head-office.users.show', $user->id)
        ->with('success', 'User updated successfully');
}

    // Delete user - USING MODEL LOGGING METHOD
    public function destroy(User $user)
    {
        // Prevent deleting self
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'You cannot delete your own account.');
        }

        // LOG USER DELETION - USING MODEL METHOD
        auth()->user()->logActivity(
            'system',
            'User Deleted',
            "User {$user->full_name} was deleted",
            [
                'deleted_user_id' => $user->id,
                'deleted_user_name' => $user->full_name,
                'deleted_user_role' => $user->role
            ],
            null,
            null,
            $user
        );

        $user->delete();

        return redirect()->route('head-office.users.index')
            ->with('success', 'User deleted successfully');
    }

    // Show pending users
    public function pending(Request $request)
    {
        $query = User::where('status', 'pending')
            ->with(['branch', 'registeredAtBranch'])
            ->latest();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('member_number', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20);
        $branches = Branch::where('status', 'active')->get();

        return view('head-office.users.pending', compact('users', 'branches'));
    }



    // Activate user - USING MODEL LOGGING METHOD
    public function activate(User $user)
    {
        if ($user->status !== 'inactive') {
            return redirect()->back()
                ->with('error', 'Only inactive users can be activated.');
        }

        $oldStatus = $user->status;

        $user->update([
            'status' => 'active',
            'suspension_reason' => null,
        ]);

        // LOG STATUS CHANGE - USING MODEL METHOD
        auth()->user()->logActivity(
            'system',
            'User Activated',
            "User {$user->full_name} was activated",
            [
                'old_status' => $oldStatus,
                'new_status' => 'active'
            ],
            null,
            null,
            $user
        );

        return redirect()->back()
            ->with('success', 'User activated successfully.');
    }

    // Deactivate user - USING MODEL LOGGING METHOD
    public function deactivate(Request $request, User $user)
    {
        if ($user->status !== 'active') {
            return redirect()->back()
                ->with('error', 'Only active users can be deactivated.');
        }

        $oldStatus = $user->status;

        $user->update([
            'status' => 'inactive',
            'suspension_reason' => $request->reason,
        ]);

        // LOG STATUS CHANGE - USING MODEL METHOD
        auth()->user()->logActivity(
            'system',
            'User Deactivated',
            "User {$user->full_name} was deactivated",
            [
                'old_status' => $oldStatus,
                'new_status' => 'inactive',
                'reason' => $request->reason
            ],
            null,
            null,
            $user
        );

        return redirect()->back()
            ->with('success', 'User deactivated successfully.');
    }

    // Suspend user - USING MODEL LOGGING METHOD
    public function suspend(Request $request, User $user)
    {
        if ($user->status !== 'active') {
            return redirect()->back()
                ->with('error', 'Only active users can be suspended.');
        }

        $oldStatus = $user->status;

        $user->update([
            'status' => 'suspended',
            'suspension_reason' => $request->reason,
        ]);

        // LOG STATUS CHANGE - USING MODEL METHOD
        auth()->user()->logActivity(
            'user_suspension',
            'User Suspended',
            "User {$user->full_name} was suspended",
            [
                'old_status' => $oldStatus,
                'new_status' => 'suspended',
                'reason' => $request->reason
            ],
            null,
            null,
            $user
        );

        return redirect()->back()
            ->with('success', 'User suspended successfully.');
    }

    // Reset password - USING MODEL LOGGING METHOD
    public function resetPassword(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // LOG PASSWORD RESET - USING MODEL METHOD
        auth()->user()->logActivity(
            'password_reset',
            'Password Reset',
            "Password was reset for {$user->full_name}",
            null,
            null,
            null,
            $user
        );

        return redirect()->back()
            ->with('success', 'Password reset successfully.');
    }

    // Show user activity - FIXED WITH REAL DATA
    public function activity(User $user, Request $request)
    {
        // Get all activities for this user
        $query = ActivityLog::where(function($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('loggable_id', $user->id)
              ->where('loggable_type', User::class);
        })->with('user')->latest();

        // Filter by type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Filter by date range
        if ($request->has('range')) {
            $now = Carbon::now();

            switch ($request->range) {
                case 'today':
                    $query->whereDate('created_at', $now->toDateString());
                    break;
                case 'week':
                    $startOfWeek = $now->startOfWeek()->format('Y-m-d H:i:s');
                    $endOfWeek = $now->endOfWeek()->format('Y-m-d H:i:s');
                    $query->whereBetween('created_at', [$startOfWeek, $endOfWeek]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', $now->month)
                          ->whereYear('created_at', $now->year);
                    break;
                case 'year':
                    $query->whereYear('created_at', $now->year);
                    break;
            }
        }

        // Search activities
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%");
            });
        }

        $activities = $query->paginate(20);

        // Get activity statistics
        $activityStats = [
            'total_logins' => $user->activityLogs()->where('type', 'login')->count(),
            'this_month_activity' => $user->activityLogs()
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'last_login' => $user->activityLogs()->where('type', 'login')->latest()->first(),
            'activity_score' => $this->calculateActivityScore($user)
        ];

        return view('head-office.users.activity', compact('user', 'activities', 'activityStats'));
    }

    // Search users
    public function search(Request $request)
    {
        $query = $request->get('query');

        $users = User::where('first_name', 'like', "%{$query}%")
            ->orWhere('last_name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->orWhere('member_number', 'like', "%{$query}%")
            ->orWhere('staff_id', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        return response()->json($users);
    }

    // Export users
    public function export(Request $request)
    {
        // Export logic would go here
        return response()->json(['message' => 'Export functionality to be implemented']);
    }

    /**
     * Calculate activity score
     */
    private function calculateActivityScore(User $user): float
    {
        $thirtyDaysAgo = now()->subDays(30);

        $activeDays = ActivityLog::where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('loggable_id', $user->id)
                  ->where('loggable_type', User::class);
            })
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->selectRaw('DATE(created_at) as date')
            ->distinct()
            ->count();

        return round(($activeDays / 30) * 100, 1);
    }

    /**
     * Helper method to log user activities consistently
     */
    private function logUserActivity(User $performer, string $type, string $action, ?string $description = null, ?array $data = null, ?User $targetUser = null): void
    {
        $performer->logActivity(
            $type,
            $action,
            $description,
            $data,
            null, // ip (auto from request)
            null, // userAgent (auto from request)
            $targetUser // loggable
        );
    }


    public function approve(Request $request, User $user)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if user is pending
        if ($user->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending users can be approved.'
            ], 400);
        }

        $oldStatus = $user->status;

        // Update user
        $user->update([
            'status' => 'active',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_notes' => $request->notes,
        ]);

        // Generate member number for members
        if ($user->role === 'member' && !$user->member_number) {
            $user->generateMemberNumber();
        }

        // Generate staff ID for staff if not exists
        if (in_array($user->role, ['head_office_admin', 'head_office_manager', 'branch_manager', 'branch_secretary', 'branch_treasurer', 'mobile_treasurer']) && !$user->staff_id) {
            $user->staff_id = 'STAFF-' . strtoupper(substr($user->role, 0, 3)) . '-' . date('Y') . '-' . str_pad(User::whereNotNull('staff_id')->count() + 1, 4, '0', STR_PAD_LEFT);
            $user->save();
        }

        // LOG STATUS CHANGE
        auth()->user()->logActivity(
            'user_approval',
            'User Approved',
            "User {$user->full_name} was approved",
            [
                'old_status' => $oldStatus,
                'new_status' => 'active',
                'notes' => $request->notes
            ],
            null,
            null,
            $user
        );

        return response()->json([
            'success' => true,
            'message' => 'User approved successfully.',
            'data' => [
                'user_id' => $user->id,
                'name' => $user->full_name,
                'status' => $user->status
            ]
        ]);
    }

    /**
     * Reject user - WITH JSON RESPONSE FOR AJAX
     */
    public function reject(Request $request, User $user)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'notes' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if user is pending
        if ($user->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending users can be rejected.'
            ], 400);
        }

        $oldStatus = $user->status;

        // Update user
        $user->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_notes' => $request->notes,
        ]);

        // LOG STATUS CHANGE
        auth()->user()->logActivity(
            'system',
            'User Rejected',
            "User {$user->full_name} was rejected",
            [
                'old_status' => $oldStatus,
                'new_status' => 'rejected',
                'notes' => $request->notes
            ],
            null,
            null,
            $user
        );

        return response()->json([
            'success' => true,
            'message' => 'User rejected successfully.',
            'data' => [
                'user_id' => $user->id,
                'name' => $user->full_name,
                'status' => $user->status
            ]
        ]);
    }
}
