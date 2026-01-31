@extends('layouts.app')

@section('title', $branch->name . ' - Branch Details')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.index') }}">Branches</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $branch->name }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Header Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center">
                <div class="avatar avatar-lg bg-primary rounded-circle me-3">
                    <i class="fas fa-building fa-2x text-white"></i>
                </div>
                <div>
                    <h1 class="page-title mb-0">{{ $branch->name }}</h1>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge bg-{{ $branch->branch_type == 'main_branch' ? 'primary' : 'info' }} me-2">
                            <i class="fas fa-{{ $branch->branch_type == 'main_branch' ? 'landmark' : 'map-marker-alt' }} me-1"></i>
                            {{ $branch->type_label }}
                        </span>
                        <span class="badge bg-{{ $branch->status == 'active' ? 'success' : 'secondary' }}">
                            <i class="fas fa-{{ $branch->status == 'active' ? 'check-circle' : 'pause-circle' }} me-1"></i>
                            {{ $branch->status_label }}
                        </span>
                        <span class="badge bg-light text-dark ms-2">
                            <i class="fas fa-hashtag me-1"></i> {{ $branch->branch_code }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="d-flex">
                <div class="btn-group">
                    <a href="{{ route('head-office.branches.edit', $branch->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="{{ route('head-office.branches.users', $branch->id) }}">
                                <i class="fas fa-users me-2"></i>View Users
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('head-office.branches.performance', $branch->id) }}">
                                <i class="fas fa-chart-line me-2"></i>Performance Report
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('head-office.branches.statistics', $branch->id) }}">
                                <i class="fas fa-chart-bar me-2"></i>Statistics
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        @if($branch->status == 'active')
                        <li>
                            <a class="dropdown-item text-warning" href="#"
                               onclick="deactivateBranch({{ $branch->id }})">
                                <i class="fas fa-pause-circle me-2"></i>Deactivate
                            </a>
                        </li>
                        @else
                        <li>
                            <a class="dropdown-item text-success" href="#"
                               onclick="activateBranch({{ $branch->id }})">
                                <i class="fas fa-play-circle me-2"></i>Activate
                            </a>
                        </li>
                        @endif
                        <li>
                            <a class="dropdown-item text-danger" href="#"
                               onclick="deleteBranch({{ $branch->id }})">
                                <i class="fas fa-trash me-2"></i>Delete
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle text-muted mb-2">Total Members</h6>
                        <h3 class="card-title mb-0">{{ $branch->total_members }}</h3>
                    </div>
                    <div class="icon-circle bg-primary-light">
                        <i class="fas fa-users text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle text-muted mb-2">Total Staff</h6>
                        <h3 class="card-title mb-0">{{ $branch->total_staff }}</h3>
                    </div>
                    <div class="icon-circle bg-success-light">
                        <i class="fas fa-user-tie text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle text-muted mb-2">Today's Deposits</h6>
                        <h3 class="card-title mb-0">{{ number_format($dailyStats['deposits']) }}</h3>
                    </div>
                    <div class="icon-circle bg-info-light">
                        <i class="fas fa-arrow-down text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle text-muted mb-2">Today's Withdrawals</h6>
                        <h3 class="card-title mb-0">{{ number_format($dailyStats['withdrawals']) }}</h3>
                    </div>
                    <div class="icon-circle bg-warning-light">
                        <i class="fas fa-arrow-up text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="row">
    <!-- Left Column - Branch Details -->
    <div class="col-md-6">
        <!-- Branch Information Card -->
        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Branch Information
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Branch Code</label>
                            <div class="form-control-static">
                                <i class="fas fa-hashtag me-1"></i>{{ $branch->branch_code }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Branch Type</label>
                            <div class="form-control-static">
                                <i class="fas fa-{{ $branch->branch_type == 'main_branch' ? 'landmark' : 'map-marker-alt' }} me-1"></i>
                                {{ $branch->type_label }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Opening Date</label>
                            <div class="form-control-static">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ $branch->opening_date->format('M d, Y') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Region</label>
                            <div class="form-control-static">
                                <i class="fas fa-globe me-1"></i>{{ $branch->region }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">District</label>
                            <div class="form-control-static">
                                <i class="fas fa-map-pin me-1"></i>{{ $branch->district }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Status</label>
                            <div>
                                <span class="badge bg-{{ $branch->status == 'active' ? 'success' : 'secondary' }}">
                                    <i class="fas fa-{{ $branch->status == 'active' ? 'check-circle' : 'pause-circle' }} me-1"></i>
                                    {{ $branch->status_label }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Physical Address</label>
                    <div class="form-control-static">
                        <i class="fas fa-map-marker-alt me-1"></i>{{ $branch->physical_address }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information Card -->
        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-address-book me-2"></i>Contact Information
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Phone Number</label>
                    <div class="form-control-static">
                        @if($branch->branch_phone)
                        <a href="tel:{{ $branch->branch_phone }}">
                            <i class="fas fa-phone me-1"></i>{{ $branch->branch_phone }}
                        </a>
                        @else
                        N/A
                        @endif
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Email Address</label>
                    <div class="form-control-static">
                        @if($branch->branch_email)
                        <a href="mailto:{{ $branch->branch_email }}">
                            <i class="fas fa-envelope me-1"></i>{{ $branch->branch_email }}
                        </a>
                        @else
                        N/A
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column - Management & Stats -->
    <div class="col-md-6">
        <!-- Management Card -->
        <div class="card-custom mb-4">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-user-tie me-2"></i>Management
                </h5>
                @if(!$branch->hasManager())
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#assignManagerModal">
                    <i class="fas fa-user-plus me-1"></i> Assign Manager
                </button>
                @endif
            </div>
            <div class="card-body-custom">
                @if($branch->manager)
                <div class="mb-4">
                    <label class="form-label small text-muted mb-1">Branch Manager</label>
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-md bg-light rounded-circle me-3">
                            @if($branch->manager->profile_picture)
                            <img src="{{ asset('storage/' . $branch->manager->profile_picture) }}"
                                 class="rounded-circle"
                                 alt="{{ $branch->manager->full_name }}"
                                 style="width: 48px; height: 48px; object-fit: cover;">
                            @else
                            <span class="avatar-initials-md">
                                {{ substr($branch->manager->first_name, 0, 1) }}{{ substr($branch->manager->last_name, 0, 1) }}
                            </span>
                            @endif
                        </div>
                        <div>
                            <div class="fw-bold">{{ $branch->manager->full_name }}</div>
                            <div class="text-muted small">
                                <i class="fas fa-briefcase me-1"></i>{{ $branch->manager->role_label }}
                            </div>
                            <div class="text-muted small">
                                <i class="fas fa-phone me-1"></i>{{ $branch->manager->phone ?? 'N/A' }}
                            </div>
                            <div class="mt-2">
                                <a href="{{ route('head-office.users.show', $branch->manager->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i> View Profile
                                </a>
                                <button class="btn btn-sm btn-outline-danger"
                                        onclick="unassignManager({{ $branch->id }})">
                                    <i class="fas fa-user-minus me-1"></i> Unassign
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                    <h5>No Manager Assigned</h5>
                    <p class="text-muted mb-3">This branch doesn't have a manager assigned yet.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignManagerModal">
                        <i class="fas fa-user-plus me-1"></i> Assign Manager
                    </button>
                </div>
                @endif

                @if($branch->secretary)
                <div>
                    <label class="form-label small text-muted mb-1">Branch Secretary</label>
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm bg-light rounded-circle me-2">
                            @if($branch->secretary->profile_picture)
                            <img src="{{ asset('storage/' . $branch->secretary->profile_picture) }}"
                                 class="rounded-circle"
                                 alt="{{ $branch->secretary->full_name }}"
                                 style="width: 32px; height: 32px; object-fit: cover;">
                            @else
                            <span class="avatar-initials-sm">
                                {{ substr($branch->secretary->first_name, 0, 1) }}{{ substr($branch->secretary->last_name, 0, 1) }}
                            </span>
                            @endif
                        </div>
                        <div>
                            <div>{{ $branch->secretary->full_name }}</div>
                            <div class="text-muted small">
                                <i class="fas fa-briefcase me-1"></i>{{ $branch->secretary->role_label }}
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Quick Stats Card -->
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Quick Statistics
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="row">
                    <div class="col-6 mb-3">
                        <div class="text-center">
                            <div class="fw-bold text-primary fs-4">{{ $dailyStats['transactions_count'] }}</div>
                            <div class="text-muted small">Today's Transactions</div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="text-center">
                            <div class="fw-bold text-{{ $dailyStats['net_cashflow'] >= 0 ? 'success' : 'danger' }} fs-4">
                                {{ number_format($dailyStats['net_cashflow']) }}
                            </div>
                            <div class="text-muted small">Net Cashflow</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="fw-bold text-info fs-4">{{ number_format($monthlySummary['deposits']) }}</div>
                            <div class="text-muted small">Monthly Deposits</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="fw-bold text-success fs-4">{{ $monthlySummary['new_members'] }}</div>
                            <div class="text-muted small">New Members This Month</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Staff & Members -->
<div class="row mt-4">
    <!-- Recent Staff -->
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-user-tie me-2"></i>Recent Staff
                </h5>
                <a href="{{ route('head-office.branches.users', $branch->id) }}?role=staff" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body-custom">
                @if($staff->isEmpty())
                <div class="text-center py-3">
                    <i class="fas fa-user-tie fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No staff members found</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($staff as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs bg-light rounded-circle me-2">
                                            @if($user->profile_picture)
                                            <img src="{{ asset('storage/' . $user->profile_picture) }}"
                                                 class="rounded-circle"
                                                 style="width: 24px; height: 24px; object-fit: cover;">
                                            @else
                                            <span class="avatar-initials">
                                                {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                                            </span>
                                            @endif
                                        </div>
                                        <div>
                                            <div>{{ $user->full_name }}</div>
                                            <div class="text-muted small">{{ $user->staff_id ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $user->role_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $user->status == 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('head-office.users.show', $user->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $staff->links() }}
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Members -->
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>Recent Members
                </h5>
                <a href="{{ route('head-office.branches.users', $branch->id) }}?role=member" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body-custom">
                @if($recentMembers->isEmpty())
                <div class="text-center py-3">
                    <i class="fas fa-users fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No members found</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Member #</th>
                                <th>Date Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentMembers as $member)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs bg-light rounded-circle me-2">
                                            @if($member->profile_picture)
                                            <img src="{{ asset('storage/' . $member->profile_picture) }}"
                                                 class="rounded-circle"
                                                 style="width: 24px; height: 24px; object-fit: cover;">
                                            @else
                                            <span class="avatar-initials">
                                                {{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}
                                            </span>
                                            @endif
                                        </div>
                                        <div>{{ $member->full_name }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $member->member_number ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    {{ $member->date_joined ? $member->date_joined->format('M d, Y') : 'N/A' }}
                                </td>
                                <td>
                                    <a href="{{ route('head-office.users.show', $member->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Assign Manager Modal -->
<!-- Assign Manager Modal -->
<div class="modal fade" id="assignManagerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('head-office.branches.assign-manager', $branch->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Assign Branch Manager</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="manager_id" class="form-label">Select Manager</label>
                        <select name="manager_id" id="manager_id" class="form-select" required>
                            <option value="">Select a manager...</option>
                            @foreach($availableManagers as $manager)
                            <option value="{{ $manager->id }}" {{ $branch->branch_manager_id == $manager->id ? 'selected' : '' }}>
                                {{ $manager->full_name }} - {{ $manager->role_label }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign Manager</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .avatar-initials-md {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 50%;
        font-size: 1rem;
        font-weight: 600;
    }

    .avatar-md {
        width: 48px;
        height: 48px;
    }

    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bg-primary-light {
        background-color: rgba(102, 126, 234, 0.1);
    }

    .bg-success-light {
        background-color: rgba(40, 167, 69, 0.1);
    }

    .bg-info-light {
        background-color: rgba(23, 162, 184, 0.1);
    }

    .bg-warning-light {
        background-color: rgba(255, 193, 7, 0.1);
    }
</style>
@endpush

@push('scripts')
<script>
    function unassignManager(branchId) {
        if (confirm('Are you sure you want to unassign the manager from this branch?')) {
            fetch(`/head-office/branches/${branchId}/unassign-manager`, {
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
                    alert(data.message || 'Error unassigning manager');
                }
            });
        }
    }

    function activateBranch(branchId) {
        if (confirm('Are you sure you want to activate this branch?')) {
            fetch(`/head-office/branches/${branchId}/activate`, {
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
                    alert(data.message || 'Error activating branch');
                }
            });
        }
    }

    function deactivateBranch(branchId) {
        if (confirm('Are you sure you want to deactivate this branch?')) {
            fetch(`/head-office/branches/${branchId}/deactivate`, {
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
                    alert(data.message || 'Error deactivating branch');
                }
            });
        }
    }

    function deleteBranch(branchId) {
        if (confirm('Are you sure you want to delete this branch? This action cannot be undone.')) {
            fetch(`/head-office/branches/${branchId}`, {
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
                    alert(data.message || 'Error deleting branch');
                }
            });
        }
    }
</script>
@endpush
