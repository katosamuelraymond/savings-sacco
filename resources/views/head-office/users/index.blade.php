{{-- resources/views/head-office/users/index.blade.php --}}
@extends('layouts.app')

@section('title', 'User Management - Head Office')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">User Management</h1>
                <p class="page-subtitle mb-0">Manage all system users and staff</p>
                <div class="d-flex align-items-center mt-2">
                    <span class="badge bg-primary me-2">
                        <i class="fas fa-users me-1"></i> Total Users: {{ $users->total() }}
                    </span>
                    <small class="text-muted">
                        <i class="fas fa-calendar-alt me-1"></i> {{ now()->format('F j, Y') }}
                    </small>
                </div>
            </div>
            <div class="d-none d-md-block">
                <div class="dropdown">
                    <button class="btn btn-primary-custom dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-cog me-2"></i> Quick Actions
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('head-office.users.create') }}">
                            <i class="fas fa-user-plus me-2"></i>Add New User
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('head-office.users.pending') }}">
                            <i class="fas fa-user-clock me-2"></i>Pending Approvals
                            @php
                                $pendingCount = \App\Models\User::where('status', 'pending')->count();
                            @endphp
                            @if($pendingCount > 0)
                                <span class="badge bg-warning float-end">{{ $pendingCount }}</span>
                            @endif
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-file-export me-2"></i>Export Users
                        </a></li>
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-chart-bar me-2"></i>User Reports
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Alerts -->
@if(session('success'))
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>
@endif

@if(session('error'))
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>
@endif

<!-- Filters Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body-custom">
                <form method="GET" action="{{ route('head-office.users.index') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Search</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text"
                                       class="form-control"
                                       name="search"
                                       placeholder="Search users..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Role</label>
                            <select class="form-select" name="role" onchange="document.getElementById('filterForm').submit()">
                                <option value="all">All Roles</option>
                                @foreach($roles as $key => $label)
                                <option value="{{ $key }}" {{ request('role') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Status</label>
                            <select class="form-select" name="status" onchange="document.getElementById('filterForm').submit()">
                                <option value="all">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Branch</label>
                            <select class="form-select" name="branch_id" onchange="document.getElementById('filterForm').submit()">
                                <option value="all">All Branches</option>
                                @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="btn-group w-100">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                                <a href="{{ route('head-office.users.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Users Table -->
<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Users</h5>
                <div class="d-flex">
                    <a href="{{ route('head-office.users.create') }}" class="btn btn-sm btn-success me-2">
                        <i class="fas fa-user-plus me-1"></i> Add User
                    </a>
                    <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                        <i class="fas fa-print"></i>
                    </button>
                </div>
            </div>
            <div class="card-body-custom">
                @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Contact</th>
                                <th>Role</th>
                                <th>Branch</th>
                                <th>Status</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm bg-light rounded-circle me-2">
                                            @if($user->profile_picture)
                                            <img src="{{ asset('storage/' . $user->profile_picture) }}"
                                                 class="rounded-circle"
                                                 alt="{{ $user->full_name }}"
                                                 style="width: 36px; height: 36px; object-fit: cover;">
                                            @else
                                            <span class="avatar-initials">
                                                {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                                            </span>
                                            @endif
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $user->full_name }}</h6>
                                            <small class="text-muted">
                                                @if($user->member_number)
                                                ID: {{ $user->member_number }}
                                                @elseif($user->staff_id)
                                                Staff ID: {{ $user->staff_id }}
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($user->email)
                                    <div class="small">
                                        <i class="fas fa-envelope me-1 text-muted"></i>
                                        <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                    </div>
                                    @endif
                                    @if($user->phone)
                                    <div class="small">
                                        <i class="fas fa-phone me-1 text-muted"></i>
                                        <a href="tel:{{ $user->phone }}">{{ $user->phone }}</a>
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ getRoleColor($user->role) }}">
                                        <i class="fas fa-{{ getRoleIcon($user->role) }} me-1"></i>
                                        {{ $user->role_label }}
                                    </span>
                                </td>
                                <td>
                                    @if($user->branch)
                                    <div class="small">
                                        <i class="fas fa-building me-1 text-muted"></i>
                                        {{ $user->branch->name }}
                                    </div>
                                    @else
                                    <span class="text-muted small">No Branch</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ getStatusColor($user->status) }}">
                                        <i class="fas fa-{{ getStatusIcon($user->status) }} me-1"></i>
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="small">
                                        {{ $user->created_at->format('M d, Y') }}
                                    </div>
                                    <div class="text-muted smaller">
                                        {{ $user->created_at->diffForHumans() }}
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('head-office.users.show', $user->id) }}"
                                           class="btn btn-outline-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('head-office.users.edit', $user->id) }}"
                                           class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button"
                                                class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split"
                                                data-bs-toggle="dropdown"
                                                title="More Actions">
                                        </button>
                                        <ul class="dropdown-menu">
                                            @if($user->status === 'pending')
                                            <li>
                                                <a class="dropdown-item text-success" href="#"
                                                   onclick="approveUser({{ $user->id }})">
                                                    <i class="fas fa-check-circle me-2"></i>Approve
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="#"
                                                   onclick="rejectUser({{ $user->id }})">
                                                    <i class="fas fa-times-circle me-2"></i>Reject
                                                </a>
                                            </li>
                                            @endif

                                            @if($user->status === 'active')
                                            <li>
                                                <a class="dropdown-item text-warning" href="#"
                                                   onclick="suspendUser({{ $user->id }})">
                                                    <i class="fas fa-pause-circle me-2"></i>Suspend
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-secondary" href="#"
                                                   onclick="deactivateUser({{ $user->id }})">
                                                    <i class="fas fa-ban me-2"></i>Deactivate
                                                </a>
                                            </li>
                                            @endif

                                            @if($user->status === 'suspended' || $user->status === 'inactive')
                                            <li>
                                                <a class="dropdown-item text-success" href="#"
                                                   onclick="activateUser({{ $user->id }})">
                                                    <i class="fas fa-play-circle me-2"></i>Activate
                                                </a>
                                            </li>
                                            @endif

                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-info" href="#"
                                                   onclick="resetPassword({{ $user->id }})">
                                                    <i class="fas fa-key me-2"></i>Reset Password
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('head-office.users.activity', $user->id) }}">
                                                    <i class="fas fa-history me-2"></i>Activity Log
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="#"
                                                   onclick="deleteUser({{ $user->id }})">
                                                    <i class="fas fa-trash me-2"></i>Delete
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
                    </div>
                    <div>
                        {{ $users->links() }}
                    </div>
                </div>
                @else
                <div class="text-center py-5">
                    <div class="avatar avatar-lg bg-light rounded-circle p-4 mb-3">
                        <i class="fas fa-users fa-2x text-muted"></i>
                    </div>
                    <h5 class="text-muted">No Users Found</h5>
                    <p class="text-muted small mb-4">Try adjusting your search filters or add new users</p>
                    <a href="{{ route('head-office.users.create') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i> Add First User
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row mt-4">
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">Active Users</div>
                <h4 class="mb-0">{{ \App\Models\User::where('status', 'active')->count() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">Pending Approval</div>
                <h4 class="mb-0">{{ \App\Models\User::where('status', 'pending')->count() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">Staff Members</div>
                <h4 class="mb-0">{{ \App\Models\User::where('role', '!=', 'member')->count() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">Total Members</div>
                <h4 class="mb-0">{{ \App\Models\User::where('role', 'member')->count() }}</h4>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .page-title {
        color: #2c3e50;
        font-weight: 600;
    }

    .page-subtitle {
        color: #7f8c8d;
        font-size: 0.9rem;
    }

    .card-custom {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        background: white;
        transition: all 0.3s ease;
    }

    .card-custom:hover {
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .card-custom-sm {
        padding: 0.75rem;
    }

    .card-header-custom {
        background: #f8f9fa;
        border-bottom: 1px solid #e0e0e0;
        padding: 1rem 1.25rem;
        border-radius: 10px 10px 0 0;
    }

    .card-body-custom {
        padding: 1.25rem;
    }

    .avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-sm {
        width: 36px;
        height: 36px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .avatar-initials {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        background: #667eea;
        color: white;
        border-radius: 50%;
    }

    .table-custom th {
        font-weight: 600;
            background: #07380f;

        border-bottom: 2px solid #dee2e6;
        color: #2c3e50;
    }

    .table-custom td {
        vertical-align: middle;
        padding: 1rem 0.65rem;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 0.5rem 1.5rem;
        border-radius: 6px;
    }

    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
    }

    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }

    .smaller {
        font-size: 0.7rem;
    }

    .pagination .page-link {
        border: 1px solid #dee2e6;
        color: #667eea;
    }

    .pagination .page-item.active .page-link {
        background-color: #667eea;
        border-color: #667eea;
    }

    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.85rem;
        }

        .btn-group-sm .btn {
            padding: 0.15rem 0.3rem;
            font-size: 0.7rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Helper functions for dynamic icons and colors
    function getRoleColor(role) {
        const colors = {
            'system_admin': 'danger',
            'head_office_admin': 'primary',
            'head_office_manager': 'primary',
            'branch_manager': 'success',
            'branch_secretary': 'info',
            'branch_treasurer': 'warning',
            'mobile_treasurer': 'warning',
            'member': 'secondary'
        };
        return colors[role] || 'secondary';
    }

    function getRoleIcon(role) {
        const icons = {
            'system_admin': 'user-shield',
            'head_office_admin': 'user-tie',
            'head_office_manager': 'user-tie',
            'branch_manager': 'user-cog',
            'branch_secretary': 'user-edit',
            'branch_treasurer': 'cash-register',
            'mobile_treasurer': 'mobile-alt',
            'member': 'user'
        };
        return icons[role] || 'user';
    }

    function getStatusColor(status) {
        const colors = {
            'active': 'success',
            'pending': 'warning',
            'suspended': 'danger',
            'inactive': 'secondary'
        };
        return colors[status] || 'secondary';
    }

    function getStatusIcon(status) {
        const icons = {
            'active': 'check-circle',
            'pending': 'clock',
            'suspended': 'pause-circle',
            'inactive': 'ban'
        };
        return icons[status] || 'question-circle';
    }

    // Action functions
    function approveUser(userId) {
        if (confirm('Are you sure you want to approve this user?')) {
            // AJAX call to approve user
            fetch(`/head-office/users/${userId}/approve`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    notes: prompt('Enter approval notes (optional):', '')
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error approving user');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while approving the user');
            });
        }
    }

    function rejectUser(userId) {
        if (confirm('Are you sure you want to reject this user?')) {
            // AJAX call to reject user
            fetch(`/head-office/users/${userId}/reject`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    notes: prompt('Enter rejection notes (optional):', '')
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error rejecting user');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while rejecting the user');
            });
        }
    }

    function suspendUser(userId) {
        const reason = prompt('Enter suspension reason:', '');
        if (reason !== null) {
            if (confirm('Are you sure you want to suspend this user?')) {
                // AJAX call to suspend user
                fetch(`/head-office/users/${userId}/suspend`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ reason })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error suspending user');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while suspending the user');
                });
            }
        }
    }

    function deactivateUser(userId) {
        const reason = prompt('Enter deactivation reason:', '');
        if (reason !== null) {
            if (confirm('Are you sure you want to deactivate this user?')) {
                // AJAX call to deactivate user
                fetch(`/head-office/users/${userId}/deactivate`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ reason })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.message || 'Error deactivating user');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deactivating the user');
                });
            }
        }
    }

    function activateUser(userId) {
        if (confirm('Are you sure you want to activate this user?')) {
            // AJAX call to activate user
            fetch(`/head-office/users/${userId}/activate`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error activating user');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while activating the user');
            });
        }
    }

    function resetPassword(userId) {
        const password = prompt('Enter new password (min 8 characters):', '');
        if (password && password.length >= 8) {
            const confirmPassword = prompt('Confirm new password:', '');
            if (confirmPassword === password) {
                // AJAX call to reset password
                fetch(`/head-office/users/${userId}/reset-password`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        password: password,
                        password_confirmation: confirmPassword
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Password reset successfully');
                    } else {
                        alert(data.message || 'Error resetting password');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while resetting password');
                });
            } else {
                alert('Passwords do not match');
            }
        } else if (password !== null) {
            alert('Password must be at least 8 characters long');
        }
    }

    function deleteUser(userId) {
        if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
            // AJAX call to delete user
            fetch(`/head-office/users/${userId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error deleting user');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while deleting the user');
            });
        }
    }
</script>
@endpush
