@extends('layouts.app')

@section('title', $branch->name . ' - Statistics')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.index') }}">Branches</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.show', $branch->id) }}">{{ $branch->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Statistics</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>{{ $branch->name }} - Statistics
                </h1>
                <p class="text-muted mb-0">Comprehensive statistical overview</p>
            </div>
            <a href="{{ route('head-office.branches.show', $branch->id) }}" class="btn btn-light">
                <i class="fas fa-arrow-left me-1"></i> Back to Branch
            </a>
        </div>
    </div>
</div>

<!-- Key Statistics -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Members</h6>
                <h3 class="card-title mb-0">{{ $stats['total_members'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Staff</h6>
                <h3 class="card-title mb-0">{{ $stats['total_staff'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Active Loans</h6>
                <h3 class="card-title mb-0">{{ $stats['active_loans'] }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Savings</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['total_savings']) }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Loan Balance</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['total_loan_balance']) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Expenses</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['total_expenses']) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Member Growth Rate</h6>
                <h3 class="card-title mb-0 {{ $stats['member_growth_rate'] >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ number_format($stats['member_growth_rate'], 1) }}%
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Savings Growth Rate</h6>
                <h3 class="card-title mb-0 {{ $stats['savings_growth_rate'] >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ number_format($stats['savings_growth_rate'], 1) }}%
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Top Savers -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-trophy me-2"></i>Top 10 Savers
                </h5>
            </div>
            <div class="card-body-custom">
                @if($topSavers->isEmpty())
                <div class="text-center py-3">
                    <i class="fas fa-users fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No savings data available</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Member</th>
                                <th>Member Number</th>
                                <th>Savings Balance</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topSavers as $index => $saver)
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        #{{ $index + 1 }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs bg-light rounded-circle me-2">
                                            @if($saver['user']->profile_picture)
                                            <img src="{{ asset('storage/' . $saver['user']->profile_picture) }}"
                                                 class="rounded-circle"
                                                 style="width: 24px; height: 24px; object-fit: cover;">
                                            @else
                                            <span class="avatar-initials">
                                                {{ substr($saver['user']->first_name, 0, 1) }}{{ substr($saver['user']->last_name, 0, 1) }}
                                            </span>
                                            @endif
                                        </div>
                                        <div>{{ $saver['user']->full_name }}</div>
                                    </div>
                                </td>
                                <td>{{ $saver['user']->member_number ?? 'N/A' }}</td>
                                <td>
                                    <strong>{{ number_format($saver['savings_balance']) }}</strong>
                                </td>
                                <td>
                                    <a href="{{ route('head-office.users.show', $saver['user']->id) }}"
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

<!-- Loan Statistics -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-hand-holding-usd me-2"></i>Loans by Status
                </h5>
            </div>
            <div class="card-body-custom">
                @if($loanStats['by_status']->isEmpty())
                <div class="text-center py-3">
                    <i class="fas fa-hand-holding-usd fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No loan data available</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Count</th>
                                <th>Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($loanStats['by_status'] as $loan)
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ ucfirst($loan->status) }}
                                    </span>
                                </td>
                                <td>{{ $loan->count }}</td>
                                <td>{{ number_format($loan->total_amount) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-list-alt me-2"></i>Loans by Product
                </h5>
            </div>
            <div class="card-body-custom">
                @if($loanStats['by_product']->isEmpty())
                <div class="text-center py-3">
                    <i class="fas fa-list-alt fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No loan product data available</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Count</th>
                                <th>Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($loanStats['by_product'] as $product)
                            <tr>
                                <td>{{ $product->loanProduct->name ?? 'Unknown' }}</td>
                                <td>{{ $product->count }}</td>
                                <td>{{ number_format($product->total_amount) }}</td>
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
@endsection
