@extends('layouts.app')

@section('title', 'Savings Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Savings Dashboard</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Savings Balance</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['total_savings_balance']) }}</h3>
                <div class="small text-success">{{ $stats['total_members_with_savings'] }} members</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Today's Transactions</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['today_deposits'] + $stats['today_withdrawals']) }}</h3>
                <div class="small">
                    <span class="text-success">+{{ number_format($stats['today_deposits']) }}</span> /
                    <span class="text-danger">-{{ number_format($stats['today_withdrawals']) }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Pending Approvals</h6>
                <h3 class="card-title mb-0">{{ $stats['pending_approvals'] }}</h3>
                <div class="small">Withdrawals awaiting approval</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Interest This Month</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['interest_paid_this_month']) }}</h3>
                <div class="small">Interest paid to members</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Transactions -->
    <div class="col-lg-8">
        <div class="card-custom mb-4">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-exchange-alt me-2"></i>Recent Transactions
                </h5>
                <a href="{{ route('head-office.savings.index') }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body-custom">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Member</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Branch</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $transaction)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $transaction->reference_number }}</div>
                                    @if($transaction->receipt_number)
                                    <small class="text-muted">{{ $transaction->receipt_number }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $transaction->user->full_name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $transaction->user->member_number ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    @if($transaction->transaction_type == 'deposit')
                                    <span class="badge bg-success">Deposit</span>
                                    @else
                                    <span class="badge bg-warning">Withdrawal</span>
                                    @endif
                                </td>
                                <td class="{{ $transaction->transaction_type == 'deposit' ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($transaction->amount) }}
                                </td>
                                <td>{{ $transaction->branch->name ?? 'N/A' }}</td>
                                <td>{{ optional($transaction->transaction_date)->format('M d') ?? 'N/A' }}</td>
                                <td>
                                    @if($transaction->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                    @elseif($transaction->status == 'verified')
                                    <span class="badge bg-info">Verified</span>
                                    @elseif($transaction->status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                    @else
                                    <span class="badge bg-secondary">{{ ucfirst($transaction->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">No recent transactions found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Branch Performance -->
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Top Performing Branches
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Branch</th>
                                <th>Deposits</th>
                                <th>Withdrawals</th>
                                <th>Net Flow</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($branchPerformance as $branch)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $branch->name }}</div>
                                    <small class="text-muted">{{ $branch->code }}</small>
                                </td>
                                <td class="text-success">
                                    <i class="fas fa-arrow-up me-1"></i>
                                    {{ number_format($branch->total_deposits) }}
                                </td>
                                <td class="text-danger">
                                    <i class="fas fa-arrow-down me-1"></i>
                                    {{ number_format($branch->total_withdrawals) }}
                                </td>
                                <td class="{{ ($branch->total_deposits - $branch->total_withdrawals) >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($branch->total_deposits - $branch->total_withdrawals) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">No branch performance data available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Buffer Transactions -->
        <div class="card-custom mb-4">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-exchange-alt me-2"></i>Recent Buffer Transactions
                </h5>
                <a href="{{ route('head-office.savings.buffer.transactions') }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body-custom">
                <div class="list-group list-group-flush">
                    @forelse($recentBufferTransactions as $transaction)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold">{{ $transaction->loan->loan_number ?? 'N/A' }}</span>
                            <span class="badge bg-{{ $transaction->transaction_type == 'payment_cover' ? 'success' : 'warning' }}">
                                {{ ucfirst(str_replace('_', ' ', $transaction->transaction_type)) }}
                            </span>
                        </div>
                        <div class="small text-muted mb-1">
                            {{ $transaction->user->full_name ?? 'N/A' }}
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Amount: {{ number_format($transaction->amount) }}</span>
                            <span class="text-muted">{{ $transaction->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-3 text-muted">
                        No buffer transactions found
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-link me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="d-grid gap-2">
                    <a href="{{ route('head-office.savings.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i>Create Transaction
                    </a>
                    <a href="{{ route('head-office.savings.interest.calculation') }}" class="btn btn-outline-primary">
                        <i class="fas fa-percentage me-2"></i>Calculate Interest
                    </a>
                    <a href="{{ route('head-office.savings.buffer.create') }}" class="btn btn-outline-primary">
                        <i class="fas fa-exchange-alt me-2"></i>Create Buffer Transaction
                    </a>
                    <a href="{{ route('head-office.savings.settings') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-cog me-2"></i>Savings Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
