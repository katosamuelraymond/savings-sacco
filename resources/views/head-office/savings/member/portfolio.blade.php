@extends('layouts.app')

@section('title', 'Savings Portfolio - ' . $user->full_name)

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.index') }}">Savings</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $user->full_name }}'s Portfolio</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Member Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body-custom">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-xl bg-primary rounded-circle me-3">
                            <i class="fas fa-user fa-2x text-white"></i>
                        </div>
                        <div>
                            <h1 class="page-title mb-1">{{ $user->full_name }}</h1>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-light text-dark me-2">
                                    <i class="fas fa-id-card me-1"></i> {{ $user->member_number ?? 'N/A' }}
                                </span>
                                <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'danger' }} me-2">
                                    {{ ucfirst($user->status) }}
                                </span>
                                <span class="badge bg-info">
                                    <i class="fas fa-building me-1"></i> {{ $user->branch->name ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex">
                        <a href="{{ route('head-office.users.show', $user->id) }}" class="btn btn-outline-primary me-2">
                            <i class="fas fa-user me-1"></i> View Profile
                        </a>
                        <a href="{{ route('head-office.savings.create') }}?user_id={{ $user->id }}" class="btn btn-success">
                            <i class="fas fa-plus-circle me-1"></i> New Transaction
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Savings Summary -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom text-center">
                <div class="avatar avatar-lg bg-primary bg-opacity-10 rounded-circle mb-3 mx-auto">
                    <i class="fas fa-piggy-bank fa-2x text-primary"></i>
                </div>
                <h6 class="card-subtitle text-muted mb-2">Current Balance</h6>
                <h2 class="card-title mb-2 text-primary">
                    @php
                        $balance = $user->savingsBalance;
                    @endphp
                    {{ number_format($balance->current_balance ?? 0) }}
                </h2>
                @if($balance && $balance->available_balance != $balance->current_balance)
                <div class="small text-warning">
                    {{ number_format($balance->available_balance) }} Available
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom text-center">
                <div class="avatar avatar-lg bg-success bg-opacity-10 rounded-circle mb-3 mx-auto">
                    <i class="fas fa-plus-circle fa-2x text-success"></i>
                </div>
                <h6 class="card-subtitle text-muted mb-2">Total Deposits</h6>
                <h3 class="card-title mb-2 text-success">
                    @php
                        $totalDeposits = $user->savings()
                            ->where('transaction_type', 'deposit')
                            ->whereIn('status', ['verified', 'approved'])
                            ->sum('amount');
                    @endphp
                    {{ number_format($totalDeposits) }}
                </h3>
                <div class="small">
                    @php
                        $depositCount = $user->savings()
                            ->where('transaction_type', 'deposit')
                            ->whereIn('status', ['verified', 'approved'])
                            ->count();
                    @endphp
                    {{ $depositCount }} transactions
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom text-center">
                <div class="avatar avatar-lg bg-warning bg-opacity-10 rounded-circle mb-3 mx-auto">
                    <i class="fas fa-minus-circle fa-2x text-warning"></i>
                </div>
                <h6 class="card-subtitle text-muted mb-2">Total Withdrawals</h6>
                <h3 class="card-title mb-2 text-warning">
                    @php
                        $totalWithdrawals = $user->savings()
                            ->where('transaction_type', 'withdrawal')
                            ->whereIn('status', ['verified', 'approved'])
                            ->sum('amount');
                    @endphp
                    {{ number_format($totalWithdrawals) }}
                </h3>
                <div class="small">
                    @php
                        $withdrawalCount = $user->savings()
                            ->where('transaction_type', 'withdrawal')
                            ->whereIn('status', ['verified', 'approved'])
                            ->count();
                    @endphp
                    {{ $withdrawalCount }} transactions
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom text-center">
                <div class="avatar avatar-lg bg-info bg-opacity-10 rounded-circle mb-3 mx-auto">
                    <i class="fas fa-chart-line fa-2x text-info"></i>
                </div>
                <h6 class="card-subtitle text-muted mb-2">Interest Earned</h6>
                <h3 class="card-title mb-2 text-info">
                    {{ number_format($interestEarned) }}
                </h3>
                <div class="small">
                    @php
                        $interestCount = $user->savings()
                            ->where('payment_method', 'interest')
                            ->count();
                    @endphp
                    {{ $interestCount }} payments
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs Navigation -->
<div class="row mb-4">
    <div class="col-12">
        <ul class="nav nav-tabs" id="portfolioTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="transactions-tab" data-bs-toggle="tab" data-bs-target="#transactions" type="button" role="tab">
                    <i class="fas fa-history me-2"></i> Recent Transactions
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly" type="button" role="tab">
                    <i class="fas fa-calendar-alt me-2"></i> Monthly Summary
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="buffer-tab" data-bs-toggle="tab" data-bs-target="#buffer" type="button" role="tab">
                    <i class="fas fa-exchange-alt me-2"></i> Buffer Transactions
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="charts-tab" data-bs-toggle="tab" data-bs-target="#charts" type="button" role="tab">
                    <i class="fas fa-chart-bar me-2"></i> Charts
                </button>
            </li>
        </ul>
    </div>
</div>

<!-- Tab Content -->
<div class="row">
    <div class="col-12">
        <div class="tab-content" id="portfolioTabsContent">
            <!-- Transactions Tab -->
            <div class="tab-pane fade show active" id="transactions" role="tabpanel">
                <div class="card-custom">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>Recent Transactions
                        </h5>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="?tab=transactions&type=all">All Types</a></li>
                                <li><a class="dropdown-item" href="?tab=transactions&type=deposit">Deposits Only</a></li>
                                <li><a class="dropdown-item" href="?tab=transactions&type=withdrawal">Withdrawals Only</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="?tab=transactions&status=all">All Status</a></li>
                                <li><a class="dropdown-item" href="?tab=transactions&status=verified">Verified Only</a></li>
                                <li><a class="dropdown-item" href="?tab=transactions&status=approved">Approved Only</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body-custom p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Reference</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Branch</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentTransactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->transaction_date->format('M d, Y') }}</td>
                                        <td>
                                            <div class="fw-bold">{{ $transaction->reference_number }}</div>
                                            @if($transaction->receipt_number)
                                            <small class="text-muted">Receipt: {{ $transaction->receipt_number }}</small>
                                            @endif
                                        </td>
                                        <td>{!! $transaction->type_badge !!}</td>
                                        <td>
                                            <div class="fw-bold {{ $transaction->isDeposit() ? 'text-success' : 'text-danger' }}">
                                                {{ number_format($transaction->amount) }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                {{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}
                                            </span>
                                        </td>
                                        <td>{{ $transaction->branch->name ?? 'N/A' }}</td>
                                        <td>{!! $transaction->status_badge !!}</td>
                                        <td>
                                            <a href="{{ route('head-office.savings.show', $transaction->id) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                                            <p class="mb-0">No transactions found</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                       <!-- Pagination -->
@if($recentTransactions->hasPages())
<div class="card-footer-custom">
    <div class="d-flex justify-content-between align-items-center">
        <div class="text-muted">
            @if($recentTransactions->total() > 0)
                Showing {{ $recentTransactions->firstItem() }} to {{ $recentTransactions->lastItem() }}
                of {{ $recentTransactions->total() }} entries
            @else
                No records found
            @endif
        </div>
        <nav aria-label="Transaction pagination">
            <ul class="pagination pagination-sm mb-0">
                {{-- Previous Page Link --}}
                @if($recentTransactions->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link" aria-hidden="true">&laquo;</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $recentTransactions->previousPageUrl() }}" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach($recentTransactions->links()->elements[0] as $page => $url)
                    @if($page == $recentTransactions->currentPage())
                        <li class="page-item active">
                            <span class="page-link">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if($recentTransactions->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $recentTransactions->nextPageUrl() }}" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link" aria-hidden="true">&raquo;</span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</div>
@endif
                    </div>
                </div>
            </div>

            <!-- Monthly Summary Tab -->
            <div class="tab-pane fade" id="monthly" role="tabpanel">
                <div class="card-custom">
                    <div class="card-header-custom">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-alt me-2"></i>Monthly Summary (Last 12 Months)
                        </h5>
                    </div>
                    <div class="card-body-custom">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th>Deposits</th>
                                        <th>Withdrawals</th>
                                        <th>Net Change</th>
                                        <th>Transactions</th>
                                        <th>Avg. Deposit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($monthlySummary as $month)
                                    <tr>
                                        <td>
                                            <strong>{{ \Carbon\Carbon::parse($month->month . '-01')->format('F Y') }}</strong>
                                        </td>
                                        <td>
                                            <div class="text-success fw-bold">
                                                {{ number_format($month->deposits) }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-danger fw-bold">
                                                {{ number_format($month->withdrawals) }}
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $netChange = $month->deposits - $month->withdrawals;
                                            @endphp
                                            <div class="fw-bold {{ $netChange >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ $netChange >= 0 ? '+' : '' }}{{ number_format($netChange) }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $month->transaction_count }}</span>
                                        </td>
                                        <td>
                                            @php
                                                $avgDeposit = $month->deposits > 0 && $month->transaction_count > 0
                                                    ? $month->deposits / $month->transaction_count
                                                    : 0;
                                            @endphp
                                            <div class="text-muted">{{ number_format($avgDeposit) }}</div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="fas fa-calendar fa-2x text-muted mb-3"></i>
                                            <p class="mb-0">No monthly data available</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buffer Transactions Tab -->
            <div class="tab-pane fade" id="buffer" role="tabpanel">
                <div class="card-custom">
                    <div class="card-header-custom">
                        <h5 class="mb-0">
                            <i class="fas fa-exchange-alt me-2"></i>Buffer Transactions
                        </h5>
                    </div>
                    <div class="card-body-custom">
                        @if($bufferTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Loan Number</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Processed By</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bufferTransactions as $buffer)
                                    <tr>
                                        <td>{{ $buffer->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('head-office.loans.show', $buffer->loan_id) }}" class="fw-bold">
                                                {{ $buffer->loan->loan_number ?? 'N/A' }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $buffer->transaction_type === 'payment_cover' ? 'warning' : 'info' }}">
                                                {{ ucfirst(str_replace('_', ' ', $buffer->transaction_type)) }}
                                            </span>
                                        </td>
                                        <td class="fw-bold">{{ number_format($buffer->amount) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $buffer->status === 'completed' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($buffer->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $buffer->processor->full_name ?? 'N/A' }}</td>
                                        <td>
                                            <small class="text-muted">{{ $buffer->notes ?? 'N/A' }}</small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="text-center py-5">
                            <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                            <h5 class="mb-2">No Buffer Transactions</h5>
                            <p class="text-muted mb-0">This member has not used buffer transactions yet.</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Charts Tab -->
            <div class="tab-pane fade" id="charts" role="tabpanel">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card-custom h-100">
                            <div class="card-header-custom">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-pie me-2"></i>Transaction Types
                                </h5>
                            </div>
                            <div class="card-body-custom">
                                <canvas id="transactionTypesChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card-custom h-100">
                            <div class="card-header-custom">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-bar me-2"></i>Monthly Activity
                                </h5>
                            </div>
                            <div class="card-body-custom">
                                <canvas id="monthlyActivityChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="card-custom">
                            <div class="card-header-custom">
                                <h5 class="mb-0">
                                    <i class="fas fa-chart-line me-2"></i>Balance Trend
                                </h5>
                            </div>
                            <div class="card-body-custom">
                                <canvas id="balanceTrendChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">Need to do more?</h6>
                        <p class="text-muted mb-0">Quick actions for this member</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('head-office.savings.generate-statement-form', $user->id) }}" class="btn btn-outline-info">
                            <i class="fas fa-file-pdf me-1"></i> Generate Statement
                        </a>
                        <a href="{{ route('head-office.savings.index') }}?search={{ $user->member_number }}" class="btn btn-outline-primary">
                            <i class="fas fa-search me-1"></i> Search All Transactions
                        </a>
                        <a href="{{ route('head-office.savings.create') }}?user_id={{ $user->id }}" class="btn btn-success">
                            <i class="fas fa-plus-circle me-1"></i> New Transaction
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Avatar Styles */
.avatar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.avatar-xl {
    width: 70px;
    height: 70px;
}

.avatar-lg {
    width: 60px;
    height: 60px;
}

/* Tab Styles */
.nav-tabs .nav-link {
    border: none;
    color: #6c757d;
    font-weight: 500;
    padding: 0.75rem 1.25rem;
    transition: all 0.3s ease;
}

.nav-tabs .nav-link.active {
    color: #007bff;
    border-bottom: 3px solid #007bff;
    background-color: transparent;
}

.nav-tabs .nav-link:hover:not(.active) {
    color: #0056b3;
    background-color: rgba(0, 123, 255, 0.05);
}

/* Card Custom */
.card-custom {
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    background: white;
    transition: all 0.3s ease;
}

.card-custom:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.card-header-custom {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e0e0e0;
    background-color: #f8f9fa;
    border-radius: 10px 10px 0 0;
}

.card-body-custom {
    padding: 1.5rem;
}

.card-footer-custom {
    padding: 1rem 1.5rem;
    border-top: 1px solid #e0e0e0;
    background-color: #f8f9fa;
    border-radius: 0 0 10px 10px;
}

/* Badge Styles */
.badge {
    padding: 0.35em 0.65em;
    font-size: 0.75em;
    font-weight: 500;
}

/* Page Title */
.page-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #343a40;
}

/* Hover effects */
.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 768px) {
    .page-title {
        font-size: 1.5rem;
    }

    .avatar-xl {
        width: 60px;
        height: 60px;
    }

    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 15px;
    }

    .tab-content .table-responsive {
        font-size: 0.875rem;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Handle tab persistence
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab');
    if (activeTab) {
        const tabTrigger = document.querySelector(`#${activeTab}-tab`);
        if (tabTrigger) {
            new bootstrap.Tab(tabTrigger).show();
        }
    }

    // Initialize charts if on charts tab
    if (activeTab === 'charts' || (!activeTab && window.location.hash === '#charts')) {
        initializeCharts();
    }

    // Listen for tab change to initialize charts
    $('#portfolioTabs').on('shown.bs.tab', function (e) {
        if (e.target.id === 'charts-tab') {
            initializeCharts();
        }
    });

    // Initialize Charts
    function initializeCharts() {
        // Don't reinitialize if charts already exist
        if (window.chartsInitialized) return;

        // Transaction Types Chart (Pie)
        const typesCtx = document.getElementById('transactionTypesChart').getContext('2d');
        new Chart(typesCtx, {
            type: 'pie',
            data: {
                labels: ['Deposits', 'Withdrawals', 'Interest'],
                datasets: [{
                    data: [
                        {{ $totalDeposits }},
                        {{ $totalWithdrawals }},
                        {{ $interestEarned }}
                    ],
                    backgroundColor: [
                        '#28a745',
                        '#ffc107',
                        '#17a2b8'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += new Intl.NumberFormat().format(context.parsed);
                                return label;
                            }
                        }
                    }
                }
            }
        });

        // Monthly Activity Chart (Bar)
        const monthlyCtx = document.getElementById('monthlyActivityChart').getContext('2d');
        const months = {!! json_encode($monthlySummary->pluck('month')->map(function($m) {
            return \Carbon\Carbon::parse($m . '-01')->format('M Y');
        })) !!};
        const deposits = {!! json_encode($monthlySummary->pluck('deposits')) !!};
        const withdrawals = {!! json_encode($monthlySummary->pluck('withdrawals')) !!};

        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Deposits',
                        data: deposits,
                        backgroundColor: 'rgba(40, 167, 69, 0.7)',
                        borderColor: '#28a745',
                        borderWidth: 1
                    },
                    {
                        label: 'Withdrawals',
                        data: withdrawals,
                        backgroundColor: 'rgba(255, 193, 7, 0.7)',
                        borderColor: '#ffc107',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat().format(value);
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += new Intl.NumberFormat().format(context.parsed.y);
                                return label;
                            }
                        }
                    }
                }
            }
        });

        // Balance Trend Chart (Line)
        const balanceCtx = document.getElementById('balanceTrendChart').getContext('2d');
        let runningBalance = {{ $balance->current_balance ?? 0 }};
        const balanceData = [];

        // Calculate running balance backwards from monthly summary
        @if($monthlySummary->isNotEmpty())
            @foreach($monthlySummary->reverse() as $month)
                balanceData.unshift(runningBalance);
                runningBalance -= ({{ $month->deposits }} - {{ $month->withdrawals }});
            @endforeach
        @endif

        // If we have data, create the chart
        if (balanceData.length > 0) {
            new Chart(balanceCtx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Balance Trend',
                        data: balanceData,
                        borderColor: '#007bff',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return new Intl.NumberFormat().format(value);
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Balance: ' + new Intl.NumberFormat().format(context.parsed.y);
                                }
                            }
                        }
                    }
                }
            });
        } else {
            // Hide the chart if no data
            $('#balanceTrendChart').closest('.card-custom').hide();
        }

        window.chartsInitialized = true;
    }

    // Export functionality
    $(document).on('click', '.export-btn', function() {
        const format = $(this).data('format');
        const url = new URL(window.location.href);
        url.searchParams.set('export', format);
        window.location.href = url.toString();
    });
});
</script>
@endpush
