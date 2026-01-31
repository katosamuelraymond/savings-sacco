@extends('layouts.app')

@section('title', 'Branches Management')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Branches</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-building me-2"></i>Branches Management
            </h1>
            <a href="{{ route('head-office.branches.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add New Branch
            </a>
        </div>
        <p class="text-muted mb-0">Manage all SACCO branches and their operations</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Branches</h6>
                        <h3 class="card-title mb-0">{{ $branches->total() }}</h3>
                    </div>
                    <div class="icon-circle">
                        <i class="fas fa-building fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Active Branches</h6>
                        <h3 class="card-title mb-0">{{ \App\Models\Branch::active()->count() }}</h3>
                    </div>
                    <div class="icon-circle">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Without Manager</h6>
                        <h3 class="card-title mb-0">{{ \App\Models\Branch::getBranchesWithoutManagers()->count() }}</h3>
                    </div>
                    <div class="icon-circle">
                        <i class="fas fa-user-slash fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Main Branches</h6>
                        <h3 class="card-title mb-0">{{ \App\Models\Branch::mainBranches()->count() }}</h3>
                    </div>
                    <div class="icon-circle">
                        <i class="fas fa-landmark fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                <form method="GET" action="{{ route('head-office.branches.index') }}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text"
                                       name="search"
                                       class="form-control"
                                       placeholder="Search by name, code, region, phone, email..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="type" class="form-select">
                                <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>All Types</option>
                                <option value="main_branch" {{ request('type') == 'main_branch' ? 'selected' : '' }}>Main Branch</option>
                                <option value="regional_branch" {{ request('type') == 'regional_branch' ? 'selected' : '' }}>Regional Branch</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="region" class="form-select">
                                <option value="all" {{ request('region') == 'all' ? 'selected' : '' }}>All Regions</option>
                                @foreach($regions as $region)
                                <option value="{{ $region }}" {{ request('region') == $region ? 'selected' : '' }}>
                                    {{ $region }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i> Apply Filters
                            </button>
                            <a href="{{ route('head-office.branches.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo me-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Branches Table -->
<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                @if($branches->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-building fa-4x text-muted mb-3"></i>
                    <h4>No branches found</h4>
                    <p class="text-muted">No branches match your search criteria.</p>
                    <a href="{{ route('head-office.branches.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Create First Branch
                    </a>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Branch Name</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Manager</th>
                                <th>Members</th>
                                <th>Staff</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($branches as $branch)
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-hashtag me-1"></i>
                                        {{ $branch->branch_code }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm bg-light rounded-circle me-2">
                                            <i class="fas fa-building"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $branch->name }}</strong>
                                            <div class="text-muted small">
                                                <i class="fas fa-phone me-1"></i>{{ $branch->branch_phone ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $branch->branch_type == 'main_branch' ? 'primary' : 'info' }}">
                                        <i class="fas fa-{{ $branch->branch_type == 'main_branch' ? 'landmark' : 'map-marker-alt' }} me-1"></i>
                                        {{ $branch->type_label }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-muted small">
                                        <div><i class="fas fa-map-pin me-1"></i>{{ $branch->district }}</div>
                                        <div><i class="fas fa-globe me-1"></i>{{ $branch->region }}</div>
                                    </div>
                                </td>
                                <td>
                                    @if($branch->manager)
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs bg-light rounded-circle me-2">
                                            @if($branch->manager->profile_picture)
                                            <img src="{{ asset('storage/' . $branch->manager->profile_picture) }}"
                                                 class="rounded-circle"
                                                 style="width: 24px; height: 24px; object-fit: cover;">
                                            @else
                                            <span class="avatar-initials">
                                                {{ substr($branch->manager->first_name, 0, 1) }}{{ substr($branch->manager->last_name, 0, 1) }}
                                            </span>
                                            @endif
                                        </div>
                                        <div>
                                            <div>{{ $branch->manager->full_name }}</div>
                                            <div class="text-muted small">{{ $branch->manager->role_label }}</div>
                                        </div>
                                    </div>
                                    @else
                                    <span class="text-muted">
                                        <i class="fas fa-user-slash me-1"></i> Not Assigned
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-center">
                                        <div class="fw-bold">{{ $branch->total_members }}</div>
                                        <div class="text-muted small">Members</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <div class="fw-bold">{{ $branch->total_staff }}</div>
                                        <div class="text-muted small">Staff</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $branch->status == 'active' ? 'success' : 'secondary' }}">
                                        <i class="fas fa-{{ $branch->status == 'active' ? 'check-circle' : 'pause-circle' }} me-1"></i>
                                        {{ $branch->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('head-office.branches.show', $branch->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('head-office.branches.edit', $branch->id) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-info dropdown-toggle"
                                                data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('head-office.branches.users', $branch->id) }}">
                                                    <i class="fas fa-users me-2"></i>View Users
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('head-office.branches.performance', $branch->id) }}">
                                                    <i class="fas fa-chart-line me-2"></i>Performance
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
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $branches->firstItem() }} to {{ $branches->lastItem() }} of {{ $branches->total() }} branches
                    </div>
                    <div>
                        {{ $branches->links() }}
                    </div>
                </div>
                @endif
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

    .icon-circle {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-initials {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 50%;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .avatar-xs {
        width: 24px;
        height: 24px;
    }

    .avatar-sm {
        width: 32px;
        height: 32px;
    }
</style>
@endpush

@push('scripts')
<script>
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
