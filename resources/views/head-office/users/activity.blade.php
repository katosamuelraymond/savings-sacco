{{-- resources/views/head-office/users/activity.blade.php --}}
@extends('layouts.app')

@section('title', $user->full_name . ' - Activity Log')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.users.index') }}">Users</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.users.show', $user->id) }}">{{ $user->full_name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Activity Log</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Header Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center">
                <div class="avatar avatar-sm bg-light rounded-circle me-3">
                    @if($user->profile_picture)
                    <img src="{{ asset('storage/' . $user->profile_picture) }}"
                         class="rounded-circle"
                         alt="{{ $user->full_name }}"
                         style="width: 40px; height: 40px; object-fit: cover;">
                    @else
                    <span class="avatar-initials">
                        {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                    </span>
                    @endif
                </div>
                <div>
                    <h1 class="page-title mb-0">Activity Log</h1>
                    <div class="d-flex align-items-center mt-1">
                        <span class="text-muted">
                            <i class="fas fa-user me-1"></i>{{ $user->full_name }}
                        </span>
                        <span class="badge bg-{{ getRoleColor($user->role) }} ms-2">
                            <i class="fas fa-{{ getRoleIcon($user->role) }} me-1"></i>
                            {{ $user->role_label }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="d-flex">
                <a href="{{ route('head-office.users.show', $user->id) }}" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i> Back to Profile
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filters Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body-custom">
                <form method="GET" action="{{ route('head-office.users.activity', $user->id) }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Activity Type</label>
                            <select class="form-select" name="type" onchange="document.getElementById('filterForm').submit()">
                                <option value="all">All Activities</option>
                                @php
                                    $activityTypes = \App\Models\ActivityLog::select('type')->distinct()->get();
                                @endphp
                                @foreach($activityTypes as $type)
                                <option value="{{ $type->type }}" {{ request('type') == $type->type ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $type->type)) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Date Range</label>
                            <select class="form-select" name="range" onchange="document.getElementById('filterForm').submit()">
                                <option value="all">All Time</option>
                                <option value="today" {{ request('range') == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="week" {{ request('range') == 'week' ? 'selected' : '' }}>This Week</option>
                                <option value="month" {{ request('range') == 'month' ? 'selected' : '' }}>This Month</option>
                                <option value="year" {{ request('range') == 'year' ? 'selected' : '' }}>This Year</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted">Search Activities</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text"
                                       class="form-control"
                                       name="search"
                                       placeholder="Search activities..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="btn-group w-100">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                                <a href="{{ route('head-office.users.activity', $user->id) }}" class="btn btn-outline-secondary">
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

<!-- Activity Timeline -->
<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>Activity Timeline
                </h5>
                <span class="badge bg-primary">
                    <i class="fas fa-clock me-1"></i>
                    {{ $activities->total() }} Activities
                </span>
            </div>
            <div class="card-body-custom">
                @if($activities->count() > 0)
                <div class="activity-timeline">
                    @foreach($activities as $activity)
                    <div class="activity-item">
                        <div class="activity-icon bg-{{ $activity->color }}">
                            <i class="fas fa-{{ $activity->icon }}"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-header">
                                <h6 class="mb-0">{{ $activity->action }}</h6>
                                <small class="text-muted">
                                    {{ $activity->time_ago }}
                                </small>
                            </div>
                            @if($activity->description)
                            <p class="mb-1">{{ $activity->description }}</p>
                            @endif

                            @if($activity->data && is_array($activity->data))
                                @if(isset($activity->data['changes']) && is_array($activity->data['changes']))
                                <div class="activity-details">
                                    <ul class="list-unstyled mb-0">
                                        @foreach($activity->data['changes'] as $field => $change)
                                        <li><small>• {{ ucfirst(str_replace('_', ' ', $field)) }}:
                                            "{{ $change['old'] ?? 'Empty' }}" →
                                            "{{ $change['new'] ?? 'Empty' }}"</small></li>
                                        @endforeach
                                    </ul>
                                </div>
                                @elseif(isset($activity->data['old_status']) && isset($activity->data['new_status']))
                                <div class="activity-details">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-{{ getStatusColor($activity->data['old_status']) }} me-2">
                                            {{ ucfirst($activity->data['old_status']) }}
                                        </span>
                                        <i class="fas fa-arrow-right text-muted me-2"></i>
                                        <span class="badge bg-{{ getStatusColor($activity->data['new_status']) }}">
                                            {{ ucfirst($activity->data['new_status']) }}
                                        </span>
                                        @if(isset($activity->data['reason']))
                                        <span class="ms-2 text-muted">
                                            <i class="fas fa-comment me-1"></i> {{ $activity->data['reason'] }}
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                @endif
                            @endif

                            <div class="activity-meta mt-2">
                                @if($activity->ip_address)
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-network-wired me-1"></i> {{ $activity->ip_address }}
                                </span>
                                @endif

                                @if($activity->user)
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-user me-1"></i>
                                    @if($activity->user_id == $user->id)
                                    Self
                                    @else
                                    {{ $activity->user->first_name ?? 'System' }}
                                    @endif
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted small">
                        Showing {{ $activities->firstItem() }} to {{ $activities->lastItem() }} of {{ $activities->total() }} activities
                    </div>
                    <div>
                        {{ $activities->links() }}
                    </div>
                </div>
                @else
                <div class="text-center py-5">
                    <div class="avatar avatar-lg bg-light rounded-circle p-4 mb-3">
                        <i class="fas fa-history fa-2x text-muted"></i>
                    </div>
                    <h5 class="text-muted">No Activities Found</h5>
                    <p class="text-muted small mb-4">No activity logs available for this user</p>
                    <a href="{{ route('head-office.users.show', $user->id) }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Profile
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Activity Summary -->
<div class="row mt-4">
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">Total Logins</div>
                <h4 class="mb-0">{{ $activityStats['total_logins'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">This Month</div>
                <h4 class="mb-0">{{ $activityStats['this_month_activity'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">Last Login</div>
                <h6 class="mb-0">
                    @if($activityStats['last_login'])
                        {{ $activityStats['last_login']->created_at->diffForHumans() }}
                    @else
                        Never
                    @endif
                </h6>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">Activity Score</div>
                <h4 class="mb-0">{{ $activityStats['activity_score'] }}%</h4>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Keep your existing styles */
    .activity-timeline {
        position: relative;
        padding-left: 40px;
    }

    .activity-timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e0e0e0;
    }

    .activity-item {
        position: relative;
        margin-bottom: 2rem;
        padding-left: 20px;
    }

    .activity-item:last-child {
        margin-bottom: 0;
    }

    .activity-icon {
        position: absolute;
        left: -40px;
        top: 0;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        z-index: 1;
    }

    .activity-content {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 1rem;
        border-left: 3px solid #667eea;
    }

    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.5rem;
    }

    .activity-header h6 {
        color: #2c3e50;
        font-weight: 600;
    }

    .activity-meta {
        margin-top: 0.75rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .activity-details {
        background: white;
        border-radius: 4px;
        padding: 0.75rem;
        margin-top: 0.75rem;
        border-left: 2px solid #dee2e6;
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-refresh timestamps every minute
    setInterval(function() {
        document.querySelectorAll('.activity-timestamp').forEach(el => {
            const timestamp = el.getAttribute('data-timestamp');
            if (timestamp) {
                const date = new Date(timestamp);
                const now = new Date();
                const diff = Math.floor((now - date) / 1000);

                if (diff < 60) {
                    el.textContent = 'Just now';
                } else if (diff < 3600) {
                    el.textContent = Math.floor(diff / 60) + ' minutes ago';
                } else if (diff < 86400) {
                    el.textContent = Math.floor(diff / 3600) + ' hours ago';
                } else {
                    el.textContent = Math.floor(diff / 86400) + ' days ago';
                }
            }
        });
    }, 60000);
</script>
@endpush
