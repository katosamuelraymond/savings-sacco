@extends('layouts.app')

@section('title', 'Loan Portfolio')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item active" aria-current="page">Portfolio</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-chart-pie me-2"></i>Loan Portfolio
            </h1>
            <div>
                <a href="{{ route('head-office.loans.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Loans
                </a>
            </div>
        </div>
        <p class="text-muted mb-0">Comprehensive loan portfolio analysis and statistics</p>
    </div>
</div>

<!-- Key Metrics -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Portfolio</h6>
                <h3 class="card-title mb-0">{{ number_format($stats->total_portfolio) }}</h3>
                <small class="text-muted">UGX</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Outstanding Balance</h6>
                <h3 class="card-title mb-0">{{ number_format($stats->total_outstanding) }}</h3>
                <small class="text-muted">UGX</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">PAR > 30 Days</h6>
                <h3 class="card-title mb-0">{{ $stats->overdue_loans }}</h3>
                <small class="text-muted">Loans ({{ $stats->active_loans > 0 ? round(($stats->overdue_loans / $stats->active_loans) * 100, 1) : 0 }}%)</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Forced Savings</h6>
                <h3 class="card-title mb-0">{{ number_format($stats->total_forced_savings) }}</h3>
                <small class="text-muted">UGX Generated</small>
            </div>
        </div>
    </div>
</div>

<!-- Portfolio Analysis -->
<div class="row">
    <!-- Left Column -->
    <div class="col-md-8">
        <!-- Loan Performance by Type -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Loan Performance by Product Type
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Loan Type</th>
                                <th>Total Loans</th>
                                <th>Amount Disbursed</th>
                                <th>Outstanding</th>
                                <th>Default Rate</th>
                                <th>Performance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($performanceByProduct as $product)
                            <tr>
                                <td>
                                    <strong>{{ ucfirst($product->loan_type) }}</strong>
                                </td>
                                <td>{{ $product->total_loans }}</td>
                                <td>{{ number_format($product->total_disbursed) }}</td>
                                <td>{{ number_format($product->total_outstanding) }}</td>
                                <td>
                                    <span class="badge bg-{{ $product->default_rate < 5 ? 'success' : ($product->default_rate < 10 ? 'warning' : 'danger') }}">
                                        {{ $product->default_rate }}%
                                    </span>
                                </td>
                                <td>
                                    @if($product->default_rate < 5)
                                    <span class="badge bg-success">Excellent</span>
                                    @elseif($product->default_rate < 10)
                                    <span class="badge bg-warning">Good</span>
                                    @else
                                    <span class="badge bg-danger">Needs Review</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Monthly Disbursements -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calendar-alt me-2"></i>Monthly Disbursements (Last 6 Months)
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Number of Loans</th>
                                <th>Amount Disbursed</th>
                                <th>Average Loan Size</th>
                                <th>Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthlyDisbursements as $disbursement)
                            <tr>
                                <td>{{ $disbursement->month }}</td>
                                <td>{{ $disbursement->count }}</td>
                                <td>{{ number_format($disbursement->total) }}</td>
                                <td>{{ number_format($disbursement->total / ($disbursement->count ?: 1)) }}</td>
                                <td>
                                    @if($loop->index > 0)
                                        @php
                                            $prev = $monthlyDisbursements[$loop->index - 1];
                                            $change = (($disbursement->total - $prev->total) / ($prev->total ?: 1)) * 100;
                                        @endphp
                                        @if($change > 0)
                                        <span class="text-success">
                                            <i class="fas fa-arrow-up"></i> {{ round($change, 1) }}%
                                        </span>
                                        @elseif($change < 0)
                                        <span class="text-danger">
                                            <i class="fas fa-arrow-down"></i> {{ round(abs($change), 1) }}%
                                        </span>
                                        @else
                                        <span class="text-muted">No change</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            @if($monthlyDisbursements->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="fas fa-chart-line fa-2x text-muted mb-3"></i>
                                    <p class="text-muted">No disbursement data available</p>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Branches -->
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-building me-2"></i>Top 10 Branches by Portfolio
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Branch</th>
                                <th>Loan Count</th>
                                <th>Total Portfolio</th>
                                <th>Outstanding</th>
                                <th>Forced Savings</th>
                                <th>Average Loan Size</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topBranches as $branch)
                            <tr>
                                <td>
                                    <strong>{{ $branch->name }}</strong>
                                    <div class="text-muted small">{{ $branch->branch_code }}</div>
                                </td>
                                <td>{{ $branch->loan_count }}</td>
                                <td>{{ number_format($branch->total_portfolio) }}</td>
                                <td>{{ number_format($branch->total_outstanding) }}</td>
                                <td>{{ number_format($branch->total_forced_savings) }}</td>
                                <td>{{ number_format($branch->total_portfolio / ($branch->loan_count ?: 1)) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-md-4">
        <!-- Loans by Status -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>Loans by Status
                </h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" width="400" height="300"></canvas>
                <div class="mt-3">
                    <table class="table table-sm">
                        @foreach($loansByStatus as $status)
                        <tr>
                            <td>
                                <span class="badge bg-secondary">{{ ucfirst($status->status) }}</span>
                            </td>
                            <td class="text-end">{{ $status->count }}</td>
                            <td class="text-end">{{ number_format($status->total) }}</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>

        <!-- Loans by Type -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>Loans by Type
                </h5>
            </div>
            <div class="card-body">
                <canvas id="typeChart" width="400" height="300"></canvas>
                <div class="mt-3">
                    <table class="table table-sm">
                        @foreach($loansByType as $type)
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark">{{ ucfirst($type->loan_type) }}</span>
                            </td>
                            <td class="text-end">{{ $type->count }}</td>
                            <td class="text-end">{{ number_format($type->total) }}</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>

        <!-- Portfolio Health -->
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-heartbeat me-2"></i>Portfolio Health
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <canvas id="healthGauge" width="200" height="100"></canvas>
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <h3 class="mb-0">
                                {{ $stats->active_loans > 0 ? round((($stats->active_loans - $stats->overdue_loans) / $stats->active_loans) * 100, 1) : 100 }}%
                            </h3>
                            <small class="text-muted">Healthy</small>
                        </div>
                    </div>
                </div>

                <div class="list-group">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        Active Loans
                        <span class="badge bg-primary rounded-pill">{{ $stats->active_loans }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        Overdue (>30 days)
                        <span class="badge bg-danger rounded-pill">{{ $stats->overdue_loans }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        Defaulted Loans
                        <span class="badge bg-dark rounded-pill">{{ $stats->defaulted_loans }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        Completed Loans
                        <span class="badge bg-success rounded-pill">
                            {{ $loansByStatus->where('status', 'completed')->first()->count ?? 0 }}
                        </span>
                    </div>
                </div>

                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Portfolio at Risk (PAR):</strong> {{ $stats->active_loans > 0 ? round(($stats->overdue_loans / $stats->active_loans) * 100, 1) : 0 }}%
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Summary Report -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-file-alt me-2"></i>Portfolio Summary Report
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="border rounded p-3 mb-3">
                            <small class="text-muted">Average Loan Size</small>
                            <h4 class="mb-0">{{ number_format($stats->avg_loan_size) }}</h4>
                            <small class="text-muted">UGX</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3 mb-3">
                            <small class="text-muted">Average Interest Rate</small>
                            <h4 class="mb-0">{{ number_format($stats->avg_interest_rate, 1) }}%</h4>
                            <small class="text-muted">Annual</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3 mb-3">
                            <small class="text-muted">Total Interest Earned</small>
                            <h4 class="mb-0">{{ number_format($stats->total_repaid - ($stats->total_portfolio - $stats->total_outstanding)) }}</h4>
                            <small class="text-muted">UGX</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="border rounded p-3 mb-3">
                            <small class="text-muted">Repayment Rate</small>
                            <h4 class="mb-0">
                                {{ $stats->total_portfolio > 0 ? round(($stats->total_repaid / $stats->total_portfolio) * 100, 1) : 0 }}%
                            </h4>
                            <small class="text-muted">Of total portfolio repaid</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3 mb-3">
                            <small class="text-muted">Forced Savings Rate</small>
                            <h4 class="mb-0">
                                {{ $stats->total_repaid > 0 ? round(($stats->total_forced_savings / $stats->total_repaid) * 100, 1) : 0 }}%
                            </h4>
                            <small class="text-muted">Of repayments saved</small>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <button class="btn btn-primary" onclick="generatePortfolioReport()">
                        <i class="fas fa-download me-2"></i> Download Full Report
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Loans by Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusChart = new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: [
                @foreach($loansByStatus as $status)
                    '{{ ucfirst($status->status) }}',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach($loansByStatus as $status)
                        {{ $status->count }},
                    @endforeach
                ],
                backgroundColor: [
                    '#28a745', // Active
                    '#007bff', // Approved
                    '#17a2b8', // Completed
                    '#ffc107', // Submitted
                    '#6c757d', // Under Review
                    '#dc3545', // Defaulted
                    '#343a40', // Disbursed
                    '#e83e8c'  // Rejected
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Loans by Type Chart
    const typeCtx = document.getElementById('typeChart').getContext('2d');
    const typeChart = new Chart(typeCtx, {
        type: 'pie',
        data: {
            labels: [
                @foreach($loansByType as $type)
                    '{{ ucfirst($type->loan_type) }}',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach($loansByType as $type)
                        {{ $type->total }},
                    @endforeach
                ],
                backgroundColor: [
                    '#007bff',
                    '#28a745',
                    '#ffc107',
                    '#dc3545',
                    '#6c757d',
                    '#17a2b8'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Portfolio Health Gauge
    const healthCtx = document.getElementById('healthGauge').getContext('2d');
    const healthScore = {{ $stats->active_loans > 0 ? (($stats->active_loans - $stats->overdue_loans) / $stats->active_loans) * 100 : 100 }};

    new Chart(healthCtx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [healthScore, 100 - healthScore],
                backgroundColor: [
                    healthScore > 80 ? '#28a745' : healthScore > 60 ? '#ffc107' : '#dc3545',
                    '#f8f9fa'
                ],
                borderWidth: 0,
                circumference: 180,
                rotation: 270
            }]
        },
        options: {
            responsive: true,
            cutout: '75%',
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    enabled: false
                }
            }
        }
    });

    // Generate portfolio report
    function generatePortfolioReport() {
        alert('Portfolio report generation to be implemented. This would generate a PDF/Excel report.');
        // Implement PDF/Excel generation here
    }
</script>
@endpush
