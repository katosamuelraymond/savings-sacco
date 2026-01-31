@extends('layouts.app')

@section('title', $branch->name . ' - Users')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.index') }}">Branches</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.show', $branch->id) }}">{{ $branch->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Users</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title mb-0">
                    <i class="fas fa-users me-2"></i>{{ $branch->name }} - Users
                </h1>
                <p class="text-muted mb-0">Total: {{ $users->total() }} users</p>
            </div>
            <a href="{{ route('head-office.branches.show', $branch->id) }}" class="btn btn-light">
                <i class="fas fa-arrow-left me-1"></i> Back to Branch
            </a>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                <form method="GET" action="{{ route('head-office.branches.users', $branch->id) }}">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text"
                                       name="search"
                                       class="form-control"
                                       placeholder="Search users..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="role" class="form-select">
                                <option value="all" {{ request('role') == 'all' ? 'selected' : '' }}>All Roles</option>
                                <option value="branch_manager" {{ request('role') == 'branch_manager' ? 'selected' : '' }}>Branch Manager</option>
                                <option value="branch_secretary" {{ request('role') == 'branch_secretary' ? 'selected' : '' }}>Branch Secretary</option>
                                <option value="branch_treasurer" {{ request('role') == 'branch_treasurer' ? 'selected' : '' }}>Branch Treasurer</option>
                                <option value="mobile_treasurer" {{ request('role') == 'mobile_treasurer' ? 'selected' : '' }}>Mobile Treasurer</option>
                                <option value="member" {{ request('role') == 'member' ? 'selected' : '' }}>Member</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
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
            <div class="card-body">
                @if($users->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h4>No users found</h4>
                    <p class="text-muted">No users match your search criteria.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Joined</th>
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
                                                 style="width: 32px; height: 32px; object-fit: cover;">
                                            @else
                                            <span class="avatar-initials-sm">
                                                {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                                            </span>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $user->full_name }}</div>
                                            <div class="text-muted small">
                                                @if($user->member_number)
                                                {{ $user->member_number }}
                                                @elseif($user->staff_id)
                                                {{ $user->staff_id }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-{{ $user->role == 'member' ? 'user' : 'briefcase' }} me-1"></i>
                                        {{ $user->role_label }}
                                    </span>
                                </td>
                                <td>
                                    <div class="text-muted small">
                                        <div><i class="fas fa-phone me-1"></i>{{ $user->phone ?? 'N/A' }}</div>
                                        <div><i class="fas fa-envelope me-1"></i>{{ $user->email ?? 'N/A' }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $user->status == 'active' ? 'success' : ($user->status == 'pending' ? 'warning' : 'secondary') }}">
                                        <i class="fas fa-{{ $user->status == 'active' ? 'check-circle' : ($user->status == 'pending' ? 'clock' : 'pause-circle') }} me-1"></i>
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>
                                <td>
                                    {{ $user->created_at->format('M d, Y') }}
                                </td>
                                <td>
                                    <a href="{{ route('head-office.users.show', $user->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('head-office.users.edit', $user->id) }}"
                                       class="btn btn-sm btn-outline-secondary"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
                    </div>
                    <div>
                        {{ $users->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
