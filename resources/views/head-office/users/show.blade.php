{{-- resources/views/head-office/users/show.blade.php --}}
@extends('layouts.app')

@section('title', $user->full_name . ' - User Details')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.users.index') }}">Users</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $user->full_name }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Header Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center">
                <div class="avatar avatar-lg bg-light rounded-circle me-3">
                    @if($user->profile_picture)
                    <img src="{{ asset('storage/' . $user->profile_picture) }}"
                         class="rounded-circle"
                         alt="{{ $user->full_name }}"
                         style="width: 80px; height: 80px; object-fit: cover;">
                    @else
                    <span class="avatar-initials-lg">
                        {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                    </span>
                    @endif
                </div>
                <div>
                    <h1 class="page-title mb-0">{{ $user->full_name }}</h1>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge bg-{{ getRoleColor($user->role) }} me-2">
                            <i class="fas fa-{{ getRoleIcon($user->role) }} me-1"></i>
                            {{ $user->role_label }}
                        </span>
                        <span class="badge bg-{{ getStatusColor($user->status) }}">
                            <i class="fas fa-{{ getStatusIcon($user->status) }} me-1"></i>
                            {{ ucfirst($user->status) }}
                        </span>
                        @if($user->member_number)
                        <span class="badge bg-info ms-2">
                            <i class="fas fa-id-card me-1"></i> {{ $user->member_number }}
                        </span>
                        @elseif($user->staff_id)
                        <span class="badge bg-primary ms-2">
                            <i class="fas fa-briefcase me-1"></i> {{ $user->staff_id }}
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="d-flex">
                <div class="btn-group">
                    <a href="{{ route('head-office.users.edit', $user->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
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
            </div>
        </div>
    </div>
</div>



<!-- User Information Cards -->
<div class="row">
    <!-- Basic Information Card -->
    <div class="col-md-6 mb-4">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>Basic Information
                </h5>
                <span class="badge bg-light text-dark">
                    <i class="fas fa-calendar me-1"></i>
                    Joined: {{ $user->created_at->format('M d, Y') }}
                </span>
            </div>
            <div class="card-body-custom">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">First Name</label>
                            <div class="form-control-static">{{ $user->first_name }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Middle Name</label>
                            <div class="form-control-static">{{ $user->middle_name ?? 'N/A' }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Gender</label>
                            <div class="form-control-static">
                                @if($user->gender)
                                <i class="fas fa-{{ $user->gender == 'male' ? 'mars' : 'venus' }} me-1"></i>
                                {{ ucfirst($user->gender) }}
                                @else
                                N/A
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Last Name</label>
                            <div class="form-control-static">{{ $user->last_name }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Date of Birth</label>
                            <div class="form-control-static">
                                {{ $user->date_of_birth ? $user->date_of_birth->format('M d, Y') : 'N/A' }}
                                @if($user->date_of_birth)
                                <span class="text-muted ms-2">
                                    (Age: {{ $user->date_of_birth->age }})
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">ID Type/Number</label>
                            <div class="form-control-static">
                                @if($user->id_type && $user->id_number)
                                {{ ucfirst(str_replace('_', ' ', $user->id_type)) }}: {{ $user->id_number }}
                                @else
                                N/A
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Information Card -->
    <div class="col-md-6 mb-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-address-card me-2"></i>Contact Information
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Email Address</label>
                    <div class="form-control-static">
                        @if($user->email)
                        <a href="mailto:{{ $user->email }}">
                            <i class="fas fa-envelope me-1"></i>{{ $user->email }}
                        </a>
                        @else
                        N/A
                        @endif
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Phone Number</label>
                    <div class="form-control-static">
                        @if($user->phone)
                        <a href="tel:{{ $user->phone }}">
                            <i class="fas fa-phone me-1"></i>{{ $user->phone }}
                        </a>
                        @else
                        N/A
                        @endif
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Physical Address</label>
                    <div class="form-control-static">
                        @if($user->address)
                        <i class="fas fa-map-marker-alt me-1"></i>{{ $user->address }}
                        @else
                        N/A
                        @endif
                    </div>
                </div>
                @if($user->branch)
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Branch</label>
                    <div class="form-control-static">
                        <i class="fas fa-building me-1"></i>{{ $user->branch->name }}
                        <span class="text-muted ms-2">({{ $user->branch->branch_code }})</span>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Status & Approval Card -->
    <div class="col-md-6 mb-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-clipboard-check me-2"></i>Status & Approval
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Account Status</label>
                    <div>
                        <span class="badge bg-{{ getStatusColor($user->status) }}">
                            <i class="fas fa-{{ getStatusIcon($user->status) }} me-1"></i>
                            {{ ucfirst($user->status) }}
                        </span>
                        @if($user->suspension_reason && $user->status == 'suspended')
                        <div class="mt-2">
                            <small class="text-muted">Reason:</small>
                            <div class="alert alert-warning py-2 mb-0">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                {{ $user->suspension_reason }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @if($user->approved_by)
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Approved By</label>
                    <div class="form-control-static">
                        <i class="fas fa-user-check me-1"></i>
                        {{ $user->approver->full_name ?? 'N/A' }}
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Approval Date</label>
                    <div class="form-control-static">
                        <i class="fas fa-calendar-check me-1"></i>
                        {{ $user->approved_at->format('M d, Y h:i A') }}
                    </div>
                </div>
                @if($user->approval_notes)
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Approval Notes</label>
                    <div class="form-control-static">
                        <i class="fas fa-sticky-note me-1"></i>
                        {{ $user->approval_notes }}
                    </div>
                </div>
                @endif
                @else
                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    This account is pending approval.
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- System Information Card -->
    <div class="col-md-6 mb-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-cog me-2"></i>System Information
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Role</label>
                    <div>
                        <span class="badge bg-{{ getRoleColor($user->role) }}">
                            <i class="fas fa-{{ getRoleIcon($user->role) }} me-1"></i>
                            {{ $user->role_label }}
                        </span>
                    </div>
                </div>
                @if(in_array($user->role, ['branch_manager', 'branch_secretary', 'branch_treasurer', 'mobile_treasurer']))
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Position</label>
                    <div class="form-control-static">
                        <i class="fas fa-briefcase me-1"></i>
                        {{ $user->position ?? 'N/A' }}
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Employment Date</label>
                    <div class="form-control-static">
                        <i class="fas fa-calendar-alt me-1"></i>
                        {{ $user->employment_date ? $user->employment_date->format('M d, Y') : 'N/A' }}
                    </div>
                </div>
                @endif
                @if($user->role == 'member')
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Date Joined</label>
                    <div class="form-control-static">
                        <i class="fas fa-calendar-plus me-1"></i>
                        {{ $user->date_joined ? $user->date_joined->format('M d, Y') : 'N/A' }}
                    </div>
                </div>
                @endif
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Last Login</label>
                    <div class="form-control-static">
                        <i class="fas fa-sign-in-alt me-1"></i>
                        {{ $user->last_login_at ? $user->last_login_at->format('M d, Y h:i A') : 'Never logged in' }}
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label small text-muted mb-1">Account Created</label>
                    <div class="form-control-static">
                        <i class="fas fa-user-plus me-1"></i>
                        {{ $user->created_at->format('M d, Y h:i A') }}
                        @if($user->created_by)
                        <span class="text-muted ms-2">by {{ $user->creator->full_name ?? 'System' }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Next of Kin Card -->
    @if($user->next_of_kin_name || $user->next_of_kin_contact)
    <div class="col-12 mb-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>Next of Kin Information
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Name</label>
                            <div class="form-control-static">
                                <i class="fas fa-user me-1"></i>
                                {{ $user->next_of_kin_name ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Relationship</label>
                            <div class="form-control-static">
                                <i class="fas fa-heart me-1"></i>
                                {{ $user->next_of_kin_relationship ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Contact</label>
                            <div class="form-control-static">
                                <i class="fas fa-phone me-1"></i>
                                {{ $user->next_of_kin_contact ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Quick Links -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-external-link-alt me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('head-office.users.activity', $user->id) }}" class="btn btn-outline-info">
                        <i class="fas fa-history me-1"></i> View Activity Log
                    </a>
                    @if($user->role == 'member')
                    <a href="#" class="btn btn-outline-success">
                        <i class="fas fa-wallet me-1"></i> View Savings
                    </a>
                    <a href="#" class="btn btn-outline-warning">
                        <i class="fas fa-hand-holding-usd me-1"></i> View Loans
                    </a>
                    @endif
                    @if(in_array($user->role, ['branch_manager', 'branch_treasurer', 'mobile_treasurer']))
                    <a href="#" class="btn btn-outline-primary">
                        <i class="fas fa-chart-line me-1"></i> Performance Report
                    </a>
                    @endif
                    <a href="{{ route('head-office.users.edit', $user->id) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-edit me-1"></i> Edit Profile
                    </a>
                </div>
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

    .card-custom {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        background: white;
        transition: all 0.3s ease;
        height: 100%;
    }

    .card-custom:hover {
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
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

    .avatar-lg {
        width: 80px;
        height: 80px;
    }

    .avatar-initials-lg {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 50%;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .form-control-static {
        padding: 0.375rem 0.75rem;
        background-color: #f8f9fa;
        border-radius: 0.25rem;
        border: 1px solid #e9ecef;
        min-height: 38px;
        display: flex;
        align-items: center;
    }

    .breadcrumb {
        background-color: #f8f9fa;
        border-radius: 0.25rem;
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
    }

    .breadcrumb-item a {
        color: #667eea;
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: #6c757d;
    }
</style>
@endpush

@push('scripts')
<script>
    // Action functions (same as in index.blade.php)
    function approveUser(userId) {
        if (confirm('Are you sure you want to approve this user?')) {
            const notes = prompt('Enter approval notes (optional):', '');
            fetch(`/head-office/users/${userId}/approve`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ notes })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error approving user');
                }
            });
        }
    }

    function rejectUser(userId) {
        if (confirm('Are you sure you want to reject this user?')) {
            const notes = prompt('Enter rejection notes (optional):', '');
            fetch(`/head-office/users/${userId}/reject`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ notes })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error rejecting user');
                }
            });
        }
    }

    function suspendUser(userId) {
        const reason = prompt('Enter suspension reason:', '');
        if (reason !== null) {
            if (confirm('Are you sure you want to suspend this user?')) {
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
                });
            }
        }
    }

    function deactivateUser(userId) {
        const reason = prompt('Enter deactivation reason:', '');
        if (reason !== null) {
            if (confirm('Are you sure you want to deactivate this user?')) {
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
                });
            }
        }
    }

    function activateUser(userId) {
        if (confirm('Are you sure you want to activate this user?')) {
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
            });
        }
    }

    function resetPassword(userId) {
        const password = prompt('Enter new password (min 8 characters):', '');
        if (password && password.length >= 8) {
            const confirmPassword = prompt('Confirm new password:', '');
            if (confirmPassword === password) {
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
            fetch(`/head-office/users/${userId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = '/head-office/users';
                } else {
                    alert(data.message || 'Error deleting user');
                }
            });
        }
    }
</script>
@endpush
