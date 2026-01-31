{{-- resources/views/head-office/dashboard/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Head Office Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">Head Office Dashboard</h1>
                <p class="page-subtitle mb-0">System Overview & Performance Monitoring</p>
                <div class="d-flex align-items-center mt-2">
                    <span class="badge bg-primary me-2">
                        <i class="fas fa-building me-1"></i> Head Office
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
                        <li><a class="dropdown-item" href="{{ route('head-office.branches.create') }}">
                            <i class="fas fa-plus-circle me-2"></i>Add New Branch
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('head-office.reports.financial') }}">
                            <i class="fas fa-chart-bar me-2"></i>Generate Reports
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('head-office.users.create') }}">
                            <i class="fas fa-user-plus me-2"></i>Add New User
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('head-office.settings.system') }}">
                            <i class="fas fa-sliders-h me-2"></i>System Settings
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('head-office.audit.logs') }}">
                            <i class="fas fa-shield-alt me-2"></i>Audit Logs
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

<!-- Key Performance Indicators -->
<div class="row mb-4">
    <!-- Total Members -->
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Members</h6>
                        <h3 class="mb-0">{{ number_format($totalMembers) }}</h3>
                        <small class="{{ $membershipGrowthRate >= 0 ? 'text-success' : 'text-danger' }}">
                            <i class="fas fa-arrow-{{ $membershipGrowthRate >= 0 ? 'up' : 'down' }} me-1"></i>
                            {{ abs($membershipGrowthRate) }}% this month
                        </small>
                    </div>
                    <div class="avatar avatar-lg bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-users text-primary" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('head-office.reports.membership') }}" class="btn btn-sm btn-outline-primary w-100">
                        <i class="fas fa-chart-line me-1"></i> View Growth
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Savings -->
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Savings</h6>
                        <h3 class="mb-0">UGX {{ number_format($totalSavings, 0) }}</h3>
                        <small class="text-success">
                            <i class="fas fa-arrow-up me-1"></i> UGX {{ number_format($savingsGrowth, 0) }} this month
                        </small>
                    </div>
                    <div class="avatar avatar-lg bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-piggy-bank text-success" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('head-office.reports.savings') }}" class="btn btn-sm btn-outline-success-custom w-100">
                        <i class="fas fa-chart-pie me-1"></i> View Breakdown
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Loans -->
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Active Loans</h6>
                        <h3 class="mb-0">UGX {{ number_format($totalLoans, 0) }}</h3>
                        <div class="small">
                            <span class="text-success me-2">
                                <i class="fas fa-check-circle me-1"></i> {{ $loanPortfolio['active'] ?? 0 }} active
                            </span>
                            <span class="text-danger">
                                <i class="fas fa-exclamation-triangle me-1"></i> {{ $loanPortfolio['defaulted'] ?? 0 }} defaulted
                            </span>
                        </div>
                    </div>
                    <div class="avatar avatar-lg bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-hand-holding-usd text-warning" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('head-office.reports.loans') }}" class="btn btn-sm btn-outline-warning w-100">
                        <i class="fas fa-file-alt me-1"></i> Loan Portfolio
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Branch Performance -->
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Active Branches</h6>
                        <h3 class="mb-0">{{ $totalBranches }}</h3>
                        <div class="small">
                            <span class="text-info me-2">
                                <i class="fas fa-building me-1"></i> {{ $branchPerformance->where('status', 'active')->count() }} active
                            </span>
                            <span class="text-warning">
                                <i class="fas fa-exclamation me-1"></i> {{ $branchPerformance->where('manager_id', null)->count() }} no manager
                            </span>
                        </div>
                    </div>
                    <div class="avatar avatar-lg bg-info bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-sitemap text-info" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('head-office.branches.index') }}" class="btn btn-sm btn-outline-info w-100">
                        <i class="fas fa-eye me-1"></i> Manage Branches
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Financial Overview Chart -->
    <div class="col-lg-8 mb-4">
        <div class="card-custom h-100">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Financial Performance (Last 12 Months)</h5>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" data-chart-type="savings">Savings Only</a></li>
                        <li><a class="dropdown-item" href="#" data-chart-type="loans">Loans Only</a></li>
                        <li><a class="dropdown-item" href="#" data-chart-type="all">All Data</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body-custom">
                <div class="chart-container" style="height: 350px;">
                    <canvas id="financialChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Branch Performance Summary -->
    <div class="col-lg-4 mb-4">
        <div class="card-custom h-100">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Top Performing Branches</h5>
                <a href="{{ route('head-office.reports.branch-performance') }}" class="btn btn-sm btn-outline-primary">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body-custom">
                @if($topBranches && count($topBranches) > 0)
                <div class="list-group list-group-flush">
                    @foreach($topBranches as $branch)
                    @php
                        $savings = $branch->total_savings ?? 0;
                        $members = $branch->members_count ?? 0;
                        $performance = $members > 0 ? $savings / $members : 0;
                    @endphp
                    <div class="list-group-item list-group-item-action px-0 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="d-flex align-items-center mb-1">
                                    <span class="badge bg-{{ $loop->iteration <= 3 ? 'primary' : 'secondary' }} me-2">
                                        #{{ $loop->iteration }}
                                    </span>
                                    <h6 class="mb-0">{{ $branch->name }}</h6>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i> {{ $members }} members
                                </small>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success">
                                    UGX {{ number_format($savings, 0) }}
                                </div>
                                <small class="text-muted">
                                    UGX {{ number_format($performance, 0) }}/member
                                </small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-building fa-2x text-muted mb-3"></i>
                    <h6 class="text-muted">No branch data available</h6>
                    <p class="text-muted small">Add branches to see performance</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Loan Portfolio Health -->
<div class="row mt-4">
    <div class="col-lg-6 mb-4">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <h5 class="mb-0">Loan Portfolio Status</h5>
            </div>
            <div class="card-body-custom">
                <div class="row">
                    @foreach($loanPortfolio as $status => $count)
                    @if(in_array($status, ['active', 'approved', 'pending', 'defaulted', 'completed']))
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-center p-3 border rounded">
                            <div class="me-3">
                                <div class="avatar avatar-sm bg-{{ getLoanStatusColor($status) }}-subtle rounded-circle p-2">
                                    <i class="fas fa-{{ getLoanStatusIcon($status) }} text-{{ getLoanStatusColor($status) }}"></i>
                                </div>
                            </div>
                            <div>
                                <h6 class="mb-1">{{ ucfirst($status) }}</h6>
                                <h4 class="mb-0">{{ $count }}</h4>
                                <small class="text-muted">Loans</small>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 10px;">
                        @php
                            $totalLoans = array_sum($loanPortfolio);
                            $activePercentage = $totalLoans > 0 ? ($loanPortfolio['active'] / $totalLoans) * 100 : 0;
                            $defaultedPercentage = $totalLoans > 0 ? ($loanPortfolio['defaulted'] / $totalLoans) * 100 : 0;
                        @endphp
                        <div class="progress-bar bg-success" style="width: {{ $activePercentage }}%"
                             title="Active: {{ $activePercentage }}%"></div>
                        <div class="progress-bar bg-warning" style="width: {{ $defaultedPercentage }}%"
                             title="Defaulted: {{ $defaultedPercentage }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <small class="text-muted">Repayment Rate: {{ number_format($repaymentRate, 1) }}%</small>
                        <small class="text-muted">PAR: {{ number_format($defaultedPercentage, 1) }}%</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="col-lg-6 mb-4">
        <div class="card-custom h-100">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent System Activities</h5>
                <button id="refreshActivities" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            <div class="card-body-custom">
                <div id="activitiesContainer" class="activities-container">
                    @if($recentActivities && count($recentActivities) > 0)
                    <div class="timeline">
                        @foreach($recentActivities as $activity)
                        <div class="timeline-item {{ getActivityColor($activity->transaction_type) }}">
                            <div class="d-flex">
                                <div class="timeline-icon me-3">
                                    <i class="fas fa-{{ getActivityIcon($activity->transaction_type) }}"></i>
                                </div>
                                <div class="timeline-content flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="mb-1">{{ $activity->user->full_name ?? 'User' }}</h6>
                                        <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1 small">
                                        {{ $activity->transaction_type == 'deposit' ? 'Deposited' : 'Withdrew' }}
                                        <strong class="text-{{ $activity->transaction_type == 'deposit' ? 'success' : 'warning' }}">
                                            UGX {{ number_format($activity->amount, 0) }}
                                        </strong>
                                    </p>
                                    <small class="text-muted">
                                        <i class="fas fa-building me-1"></i> {{ $activity->branch->name ?? 'Unknown Branch' }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-history fa-2x text-muted mb-3"></i>
                        <h6 class="text-muted">No recent activities</h6>
                        <p class="text-muted small">System activities will appear here</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Branch Performance Table -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Branch Performance Overview</h5>
                <div class="d-flex">
                    <div class="input-group input-group-sm me-2" style="width: 200px;">
                        <input type="text" class="form-control" placeholder="Search branches..." id="branchSearch">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <a href="{{ route('head-office.branches.index') }}" class="btn btn-sm btn-outline-primary">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <div class="card-body-custom">
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0" id="branchesTable">
                        <thead>
                            <tr>
                                <th>Branch</th>
                                <th>Manager</th>
                                <th>Members</th>
                                <th>Total Savings</th>
                                <th>Active Loans</th>
                                <th>Performance</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($branchPerformance as $branch)
                            @php
                                $performanceScore = calculatePerformanceScore($branch);
                                $performanceColor = $performanceScore >= 80 ? 'success' : ($performanceScore >= 60 ? 'warning' : 'danger');
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm bg-light rounded-circle me-2">
                                            <i class="fas fa-building text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $branch->name }}</h6>
                                            <small class="text-muted">{{ $branch->code }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($branch->manager)
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm bg-light rounded-circle me-2">
                                            <i class="fas fa-user text-info"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $branch->manager->full_name }}</h6>
                                            <small class="text-muted">{{ $branch->manager->email }}</small>
                                        </div>
                                    </div>
                                    @else
                                    <span class="badge bg-warning">No Manager</span>
                                    @endif
                                </td>
                                <td>
                                    <h6 class="mb-0">{{ $branch->members_count ?? 0 }}</h6>
                                    <small class="text-muted">Active members</small>
                                </td>
                                <td>
                                    <h6 class="mb-0 text-success">UGX {{ number_format($branch->total_savings ?? 0, 0) }}</h6>
                                    <small class="text-muted">Total deposits</small>
                                </td>
                                <td>
                                    <h6 class="mb-0 text-warning">UGX {{ number_format($branch->total_loans ?? 0, 0) }}</h6>
                                    <small class="text-muted">Active loans</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                            <div class="progress-bar bg-{{ $performanceColor }}"
                                                 style="width: {{ $performanceScore }}%"></div>
                                        </div>
                                        <span class="text-{{ $performanceColor }} fw-bold">
                                            {{ $performanceScore }}%
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $branch->status == 'active' ? 'success' : ($branch->status == 'inactive' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($branch->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('head-office.branches.show', $branch->id) }}"
                                           class="btn btn-outline-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('head-office.branches.edit', $branch->id) }}"
                                           class="btn btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('head-office.branches.performance', $branch->id) }}"
                                           class="btn btn-outline-success" title="Performance">
                                            <i class="fas fa-chart-line"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Footer -->
<div class="row mt-4">
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">Today's Transactions</div>
                <h4 class="mb-0">{{ $todayTransactions ?? 0 }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">New Members Today</div>
                <h4 class="mb-0">{{ $newMembersToday ?? 0 }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">Loan Applications</div>
                <h4 class="mb-0">{{ $pendingLoanApplications ?? 0 }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card-custom card-custom-sm">
            <div class="card-body-custom text-center">
                <div class="text-muted small mb-1">System Uptime</div>
                <h4 class="mb-0">99.8%</h4>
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

    .avatar-lg {
        width: 60px;
        height: 60px;
    }

    .avatar-sm {
        width: 36px;
        height: 36px;
    }

    .timeline {
        position: relative;
        padding-left: 40px;
    }

    .timeline-item {
        position: relative;
        padding: 10px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .timeline-item:last-child {
        border-bottom: none;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -30px;
        top: 20px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #6c757d;
    }

    .timeline-item.success::before { background: #28a745; }
    .timeline-item.warning::before { background: #ffc107; }
    .timeline-item.info::before { background: #17a2b8; }
    .timeline-item.danger::before { background: #dc3545; }

    .timeline-icon {
        width: 40px;
        text-align: center;
    }

    .timeline-content {
        min-width: 0;
    }

    .activities-container {
        max-height: 300px;
        overflow-y: auto;
    }

    .table-custom th {
        font-weight: 600;
        background: #07380f;
        border-bottom: 2px solid #dee2e6;
        color: #1da9be;

    }



    .table-custom td {
        vertical-align: middle;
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

    .btn-outline-primary {
        border-color: #667eea;
        color: #667eea;
    }

    .btn-outline-primary:hover {
        background: #667eea;
        border-color: #667eea;
        color: white;
    }

    .btn-outline-success-custom {
        border-color: #28a745;
        color: #28a745;
    }

    .btn-outline-success-custom:hover {
        background: #28a745;
        border-color: #28a745;
        color: white;
    }

    .chart-container {
        position: relative;
    }

    .progress {
        background-color: #e9ecef;
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-bar {
        border-radius: 4px;
        transition: width 0.6s ease;
    }

    @media (max-width: 768px) {
        .timeline {
            padding-left: 20px;
        }

        .timeline-item::before {
            left: -20px;
        }

        .timeline-icon {
            width: 30px;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize financial chart
        initializeFinancialChart();

        // Initialize branch search
        initializeBranchSearch();

        // Setup activities refresh
        setupActivitiesRefresh();

        // Setup chart filter
        setupChartFilter();
    });

    function initializeFinancialChart() {
        const ctx = document.getElementById('financialChart').getContext('2d');

        const financialChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($months ?? []),
                datasets: [
                    {
                        label: 'Savings',
                        data: @json($savingsTrend ?? []),
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: 'Loan Disbursements',
                        data: @json($loanDisbursementsData ?? []),
                        borderColor: '#ffc107',
                        backgroundColor: 'rgba(255, 193, 7, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: 'Loan Repayments',
                        data: @json($loanRepaymentsData ?? []),
                        borderColor: '#17a2b8',
                        backgroundColor: 'rgba(23, 162, 184, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: UGX ${context.raw.toLocaleString()}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'UGX ' + (value / 1000000).toFixed(1) + 'M';
                            }
                        },
                        title: {
                            display: true,
                            text: 'Amount (UGX Millions)'
                        }
                    },
                    x: {
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45
                        }
                    }
                }
            }
        });

        window.financialChart = financialChart;
    }

    function initializeBranchSearch() {
        const searchInput = document.getElementById('branchSearch');
        const branchesTable = document.getElementById('branchesTable');

        if (searchInput && branchesTable) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = branchesTable.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

                for (let row of rows) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                }
            });
        }
    }

    function setupActivitiesRefresh() {
        const refreshBtn = document.getElementById('refreshActivities');

        if (refreshBtn) {
            refreshBtn.addEventListener('click', function() {
                const icon = this.querySelector('i');
                icon.className = 'fas fa-spinner fa-spin';

                // Simulate API call
                setTimeout(() => {
                    fetch('{{ route("head-office.dashboard.activities") }}')
                        .then(response => response.json())
                        .then(data => {
                            updateActivities(data);
                            icon.className = 'fas fa-sync-alt';
                        })
                        .catch(() => {
                            icon.className = 'fas fa-sync-alt';
                        });
                }, 500);
            });
        }
    }

    function setupChartFilter() {
        const filterButtons = document.querySelectorAll('[data-chart-type]');

        filterButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const chartType = this.dataset.chartType;

                if (window.financialChart) {
                    const datasets = window.financialChart.data.datasets;

                    datasets.forEach((dataset, index) => {
                        dataset.hidden = chartType === 'all' ? false : dataset.label.toLowerCase().indexOf(chartType) === -1;
                    });

                    window.financialChart.update();
                }
            });
        });
    }

    function updateActivities(activities) {
        const container = document.getElementById('activitiesContainer');

        if (!activities || activities.length === 0) {
            container.innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-history fa-2x text-muted mb-3"></i>
                    <h6 class="text-muted">No recent activities</h6>
                    <p class="text-muted small">System activities will appear here</p>
                </div>
            `;
            return;
        }

        let html = '<div class="timeline">';

        activities.forEach(activity => {
            html += `
                <div class="timeline-item ${activity.color}">
                    <div class="d-flex">
                        <div class="timeline-icon me-3">
                            <i class="fas fa-${activity.icon}"></i>
                        </div>
                        <div class="timeline-content flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-1">${activity.user}</h6>
                                <small class="text-muted">${activity.time}</small>
                            </div>
                            <p class="mb-1 small">${activity.description}</p>
                            <small class="text-muted">
                                <i class="fas fa-building me-1"></i> ${activity.branch}
                            </small>
                        </div>
                    </div>
                </div>
            `;
        });

        html += '</div>';
        container.innerHTML = html;
    }
</script>
@endpush
