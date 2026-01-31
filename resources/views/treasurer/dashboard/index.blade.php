{{-- resources/views/treasurer/dashboard/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Treasurer Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">Treasurer Dashboard</h1>
                <p class="page-subtitle mb-0">Financial overview and management</p>
            </div>
            <div class="d-none d-md-block">
                <div class="dropdown">
                    <button class="btn btn-success-custom dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-plus me-2"></i> Quick Action
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('treasurer.savings.verify') }}">
                            <i class="fas fa-check-circle me-2"></i>Verify Transactions
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('treasurer.savings.record') }}">
                            <i class="fas fa-plus-circle me-2"></i>Record Deposit
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('treasurer.repayments.record') }}">
                            <i class="fas fa-hand-holding-usd me-2"></i>Record Repayment
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('treasurer.expenses.create') }}">
                            <i class="fas fa-receipt me-2"></i>New Expense
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('treasurer.cash.reconcile') }}">
                            <i class="fas fa-calculator me-2"></i>Cash Reconciliation
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Alerts -->
@if(isset($systemAlerts) && count($systemAlerts) > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="alert-container">
            @foreach($systemAlerts as $alert)
            <div class="alert alert-{{ $alert['type'] }} alert-dismissible fade show mb-2" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $alert['message'] }}
                @if(isset($alert['action']))
                <a href="{{ $alert['action_url'] ?? '#' }}" class="alert-link ms-2">{{ $alert['action'] }}</a>
                @endif
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Stats Cards -->
<div class="row mb-4">
    <!-- Cash Position -->
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Cash in Hand</h6>
                        <h3 class="mb-0">UGX {{ number_format($expectedCash ?? 0, 0) }}</h3>
                        <small class="{{ ($expectedCash ?? 0) < 1000000 ? 'text-danger' : 'text-success' }}">
                            <i class="fas fa-{{ ($expectedCash ?? 0) < 1000000 ? 'exclamation-triangle' : 'check-circle' }} me-1"></i>
                            Today: UGX {{ number_format($todayCashIn ?? 0, 0) }} in / UGX {{ number_format($todayCashOut ?? 0, 0) }} out
                        </small>
                    </div>
                    <div class="avatar avatar-lg bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-money-bill-wave text-primary" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('treasurer.cash.reconcile') }}" class="btn btn-sm btn-outline-primary w-100">
                        <i class="fas fa-calculator me-1"></i> Reconcile Cash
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
                        <h3 class="mb-0">UGX {{ number_format($totalSavings ?? 0, 0) }}</h3>
                        <small class="text-success">
                            <i class="fas fa-arrow-up me-1"></i> Today: UGX {{ number_format($todayDeposits ?? 0, 0) }}
                        </small>
                    </div>
                    <div class="avatar avatar-lg bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-piggy-bank text-success" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('treasurer.savings.verify') }}" class="btn btn-sm btn-outline-success-custom w-100">
                        <i class="fas fa-check-circle me-1"></i> Verify Transactions
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Transactions -->
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Pending Actions</h6>
                        <h3 class="mb-0">{{ $pendingSavings ?? 0 }}</h3>
                        <div class="small">
                            <span class="text-warning me-2">
                                <i class="fas fa-clock me-1"></i> {{ $pendingSavings ?? 0 }} txns
                            </span>
                            <span class="text-info">
                                <i class="fas fa-receipt me-1"></i> {{ $pendingExpenses ?? 0 }} expenses
                            </span>
                        </div>
                    </div>
                    <div class="avatar avatar-lg bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-tasks text-warning" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('treasurer.savings.verify') }}" class="btn btn-sm btn-outline-warning w-100">
                        <i class="fas fa-eye me-1"></i> Review Now
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Loan Portfolio -->
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Loan Portfolio</h6>
                        <h3 class="mb-0">UGX {{ number_format($totalLoanAmount ?? 0, 0) }}</h3>
                        <div class="small">
                            <span class="text-danger me-2">
                                <i class="fas fa-exclamation-triangle me-1"></i> UGX {{ number_format($totalPAR ?? 0, 0) }} PAR
                            </span>
                            <span class="text-success">
                                <i class="fas fa-hand-holding-usd me-1"></i> UGX {{ number_format($todayCollections ?? 0, 0) }} today
                            </span>
                        </div>
                    </div>
                    <div class="avatar avatar-lg bg-info bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-chart-line text-info" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('treasurer.repayments.overdue') }}" class="btn btn-sm btn-outline-info w-100">
                        <i class="fas fa-list me-1"></i> View Portfolio
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Activity Timeline -->
    <div class="col-lg-4 mb-4">
        <div class="card-custom h-100">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Activity</h5>
                <button id="refreshActivity" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            <div class="card-body-custom">
                <div id="activityTimeline" class="timeline-container">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-muted mt-2 mb-0">Loading activities...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Transactions -->
    <div class="col-lg-4 mb-4">
        <div class="card-custom h-100">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pending Transactions</h5>
                <a href="{{ route('treasurer.savings.verify') }}" class="btn btn-sm btn-outline-success-custom">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body-custom">
                @if($recentPending && count($recentPending) > 0)
                <div class="list-group list-group-flush">
                    @foreach($recentPending as $saving)
                    <div class="list-group-item list-group-item-action px-0 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="d-flex align-items-center mb-1">
                                    <span class="badge bg-{{ $saving->transaction_type == 'deposit' ? 'success' : 'warning' }} me-2">
                                        {{ $saving->transaction_type == 'deposit' ? 'Deposit' : 'Withdrawal' }}
                                    </span>
                                    <small class="text-muted">{{ $saving->transaction_date->format('M d') }}</small>
                                </div>
                                <h6 class="mb-1">{{ $saving->user->first_name }} {{ $saving->user->last_name }}</h6>
                                <small class="text-muted">{{ $saving->user->member_number }}</small>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold {{ $saving->transaction_type == 'deposit' ? 'text-success' : 'text-warning' }}">
                                    UGX {{ number_format($saving->amount, 0) }}
                                </div>
                                <a href="{{ route('treasurer.savings.verify') }}" class="btn btn-sm btn-outline-success-custom mt-1">
                                    <i class="fas fa-check"></i> Verify
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                    <h6 class="text-success">No pending transactions</h6>
                    <p class="text-muted small">All transactions are verified</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Overdue Repayments -->
    <div class="col-lg-4 mb-4">
        <div class="card-custom h-100">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Overdue Repayments</h5>
                <a href="{{ route('treasurer.repayments.overdue') }}" class="btn btn-sm btn-outline-danger">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body-custom">
                @if($recentOverdue && count($recentOverdue) > 0)
                <div class="list-group list-group-flush">
                    @foreach($recentOverdue as $repayment)
                    @php
                        $daysOverdue = now()->diffInDays($repayment->due_date);
                        $badgeClass = $daysOverdue > 90 ? 'bg-danger' : ($daysOverdue > 30 ? 'bg-warning' : 'bg-info');
                    @endphp
                    <div class="list-group-item list-group-item-action px-0 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="d-flex align-items-center mb-1">
                                    <span class="badge {{ $badgeClass }} me-2">{{ $daysOverdue }} days</span>
                                    <small class="text-muted">#{{ $repayment->installment_number }}</small>
                                </div>
                                <h6 class="mb-1">{{ $repayment->loan->user->first_name }} {{ $repayment->loan->user->last_name }}</h6>
                                <small class="text-muted">Due: {{ $repayment->due_date->format('M d, Y') }}</small>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-danger">
                                    UGX {{ number_format($repayment->due_amount, 0) }}
                                </div>
                                <div class="btn-group btn-group-sm mt-1">
                                    <button class="btn btn-outline-success" title="Mark as paid">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-outline-warning" title="Send reminder">
                                        <i class="fas fa-bell"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-check-circle fa-2x text-success mb-3"></i>
                    <h6 class="text-success">No overdue repayments</h6>
                    <p class="text-muted small">All repayments are up to date</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row mt-4">
    <!-- Savings Performance -->
    <div class="col-lg-8 mb-4">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <h5 class="mb-0">Savings Performance (Last 12 Months)</h5>
            </div>
            <div class="card-body-custom">
                <div class="chart-container" style="height: 300px;">
                    <canvas id="savingsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Portfolio Health -->
    <div class="col-lg-4 mb-4">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <h5 class="mb-0">Portfolio at Risk (PAR)</h5>
            </div>
            <div class="card-body-custom">
                <div class="d-flex justify-content-center mb-4">
                    <div class="par-gauge">
                        @php
                            $parPercentage = $totalLoanAmount > 0 ? ($totalPAR / $totalLoanAmount) * 100 : 0;
                            $gaugeColor = $parPercentage > 10 ? 'danger' : ($parPercentage > 5 ? 'warning' : 'success');
                        @endphp
                        <div class="gauge-chart" data-percentage="{{ $parPercentage }}" data-color="{{ $gaugeColor }}"></div>
                        <div class="text-center mt-3">
                            <h3 class="{{ $parPercentage > 10 ? 'text-danger' : ($parPercentage > 5 ? 'text-warning' : 'text-success') }}">
                                {{ number_format($parPercentage, 1) }}%
                            </h3>
                            <small class="text-muted">of total portfolio</small>
                        </div>
                    </div>
                </div>
                <div class="par-breakdown">
                    <div class="d-flex justify-content-between mb-2">
                        <span>1-30 days:</span>
                        <span class="fw-bold">UGX {{ number_format($par1_30 ?? 0, 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>31-60 days:</span>
                        <span class="fw-bold text-warning">UGX {{ number_format($par31_60 ?? 0, 0) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>61+ days:</span>
                        <span class="fw-bold text-danger">UGX {{ number_format($par61_plus ?? 0, 0) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Expenses -->
@if(isset($recentExpenses) && count($recentExpenses) > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Expenses</h5>
                <a href="{{ route('treasurer.expenses.index') }}" class="btn btn-sm btn-outline-info">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body-custom">
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Paid To</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentExpenses as $expense)
                            <tr>
                                <td>{{ $expense->expense_date->format('M d, Y') }}</td>
                                <td>{{ $expense->category->name ?? 'N/A' }}</td>
                                <td>{{ Str::limit($expense->description, 40) }}</td>
                                <td class="text-danger">UGX {{ number_format($expense->amount, 0) }}</td>
                                <td>{{ $expense->paid_to }}</td>
                                <td>{!! $expense->getStatusBadge() !!}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
    .timeline-container {
        max-height: 400px;
        overflow-y: auto;
    }

    .timeline-item {
        position: relative;
        padding-left: 30px;
        padding-bottom: 20px;
        border-left: 2px solid #e9ecef;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -7px;
        top: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #6c757d;
    }

    .timeline-item.success::before { background: #28a745; }
    .timeline-item.warning::before { background: #ffc107; }
    .timeline-item.info::before { background: #17a2b8; }
    .timeline-item.danger::before { background: #dc3545; }

    .timeline-time {
        font-size: 0.8rem;
        color: #6c757d;
    }

    .timeline-content {
        font-size: 0.9rem;
    }

    .par-gauge {
        width: 150px;
        height: 150px;
    }

    .gauge-chart {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: conic-gradient(
            var(--gauge-color) 0% calc(var(--percentage) * 1%),
            #e9ecef calc(var(--percentage) * 1%) 100%
        );
        position: relative;
    }

    .gauge-chart::before {
        content: '';
        position: absolute;
        top: 10px;
        left: 10px;
        right: 10px;
        bottom: 10px;
        background: white;
        border-radius: 50%;
    }

    .list-group-item {
        transition: all 0.2s;
    }

    .list-group-item:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Load activity timeline
        loadActivityTimeline();

        // Refresh activity button
        document.getElementById('refreshActivity')?.addEventListener('click', loadActivityTimeline);

        // Initialize gauge charts
        initializeGaugeCharts();

        // Initialize savings chart if data exists
        @if($chartMonths && count($chartMonths) > 0)
        initializeSavingsChart();
        @endif

        // Auto-refresh dashboard data every 60 seconds
        setInterval(loadActivityTimeline, 60000);
    });

    function loadActivityTimeline() {
        const timelineContainer = document.getElementById('activityTimeline');
        const refreshBtn = document.getElementById('refreshActivity');

        if (refreshBtn) {
            refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            refreshBtn.disabled = true;
        }

        fetch('{{ route("treasurer.dashboard.activity") }}')
            .then(response => response.json())
            .then(data => {
                if (timelineContainer) {
                    timelineContainer.innerHTML = generateTimelineHTML(data);
                }
            })
            .catch(error => {
                console.error('Error loading activity:', error);
                if (timelineContainer) {
                    timelineContainer.innerHTML = `
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-triangle fa-2x text-danger mb-3"></i>
                            <p class="text-danger">Failed to load activities</p>
                        </div>
                    `;
                }
            })
            .finally(() => {
                if (refreshBtn) {
                    refreshBtn.innerHTML = '<i class="fas fa-sync-alt"></i>';
                    refreshBtn.disabled = false;
                }
            });
    }

    function generateTimelineHTML(activities) {
        if (!activities || activities.length === 0) {
            return `
                <div class="text-center py-4">
                    <i class="fas fa-history fa-2x text-muted mb-3"></i>
                    <h6 class="text-muted">No recent activity</h6>
                    <p class="text-muted small">Activities will appear here</p>
                </div>
            `;
        }

        let html = '<div class="timeline">';

        activities.forEach(activity => {
            html += `
                <div class="timeline-item ${activity.color}">
                    <div class="timeline-time">${activity.time}</div>
                    <div class="timeline-content">
                        <strong>${activity.title}</strong>
                        <p class="mb-0">${activity.description}</p>
                    </div>
                </div>
            `;
        });

        html += '</div>';
        return html;
    }

    function initializeGaugeCharts() {
        document.querySelectorAll('.gauge-chart').forEach(chart => {
            const percentage = parseFloat(chart.dataset.percentage);
            const color = getComputedStyle(document.documentElement)
                .getPropertyValue(`--bs-${chart.dataset.color}`) || '#28a745';

            chart.style.setProperty('--percentage', percentage);
            chart.style.setProperty('--gauge-color', color);
        });
    }

    @if($chartMonths && count($chartMonths) > 0)
    function initializeSavingsChart() {
        const ctx = document.getElementById('savingsChart').getContext('2d');

        const savingsChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartMonths),
                datasets: [
                    {
                        label: 'Deposits',
                        data: @json($chartDepositsData),
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Withdrawals',
                        data: @json($chartWithdrawalsData),
                        borderColor: '#ffc107',
                        backgroundColor: 'rgba(255, 193, 7, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Loan Collections',
                        data: @json($chartCollectionsData ?? []),
                        borderColor: '#17a2b8',
                        backgroundColor: 'rgba(23, 162, 184, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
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
                                return 'UGX ' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }
    @endif
</script>
@endpush
