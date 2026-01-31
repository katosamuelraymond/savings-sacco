@extends('layouts.app')

@section('title', $branch->name . ' - Performance Report')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.index') }}">Branches</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.show', $branch->id) }}">{{ $branch->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Performance Report</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title mb-0">
                    <i class="fas fa-chart-line me-2"></i>{{ $branch->name }} - Performance Report
                </h1>
                <p class="text-muted mb-0">Last 6 months performance overview</p>
            </div>
            <a href="{{ route('head-office.branches.show', $branch->id) }}" class="btn btn-light">
                <i class="fas fa-arrow-left me-1"></i> Back to Branch
            </a>
        </div>
    </div>
</div>

<!-- Performance Stats -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Avg Monthly Deposits</h6>
                <h3 class="card-title mb-0">
                    {{ number_format(array_sum(array_column($performanceData, 'deposits')) / count($performanceData)) }}
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Avg Monthly Withdrawals</h6>
                <h3 class="card-title mb-0">
                    {{ number_format(array_sum(array_column($performanceData, 'withdrawals')) / count($performanceData)) }}
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Avg Monthly Net Cashflow</h6>
                <h3 class="card-title mb-0">
                    {{ number_format(array_sum(array_column($performanceData, 'net_cashflow')) / count($performanceData)) }}
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total New Members</h6>
                <h3 class="card-title mb-0">
                    {{ array_sum(array_column($performanceData, 'new_members')) }}
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Performance Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Monthly Performance (Last 6 Months)
                </h5>
            </div>
            <div class="card-body-custom">
                <canvas id="monthlyPerformanceChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Performance Table -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-table me-2"></i>Monthly Performance Data
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Deposits</th>
                                <th>Withdrawals</th>
                                <th>Net Cashflow</th>
                                <th>Expenses</th>
                                <th>New Members</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($performanceData as $data)
                            <tr>
                                <td><strong>{{ $data['month'] }}</strong></td>
                                <td>{{ number_format($data['deposits']) }}</td>
                                <td>{{ number_format($data['withdrawals']) }}</td>
                                <td class="{{ $data['net_cashflow'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    <strong>{{ number_format($data['net_cashflow']) }}</strong>
                                </td>
                                <td>{{ number_format($data['expenses']) }}</td>
                                <td>{{ $data['new_members'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daily Performance -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>Daily Performance (Last 30 Days)
                </h5>
            </div>
            <div class="card-body-custom">
                <canvas id="dailyPerformanceChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Member Growth -->
<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>Member Growth (Last 12 Months)
                </h5>
            </div>
            <div class="card-body-custom">
                <canvas id="memberGrowthChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Monthly Performance Chart
    const monthlyCtx = document.getElementById('monthlyPerformanceChart').getContext('2d');
    const monthlyLabels = @json(array_column($performanceData, 'month'));
    const monthlyDeposits = @json(array_column($performanceData, 'deposits'));
    const monthlyWithdrawals = @json(array_column($performanceData, 'withdrawals'));

    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: 'Deposits',
                data: monthlyDeposits,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }, {
                label: 'Withdrawals',
                data: monthlyWithdrawals,
                backgroundColor: 'rgba(255, 99, 132, 0.7)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Daily Performance Chart
    const dailyCtx = document.getElementById('dailyPerformanceChart').getContext('2d');
    const dailyLabels = @json(array_column($dailyPerformance, 'date'));
    const dailyNetCashflow = @json(array_column($dailyPerformance, 'net_cashflow'));

    new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: dailyLabels,
            datasets: [{
                label: 'Net Cashflow',
                data: dailyNetCashflow,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: false,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Member Growth Chart
    const memberCtx = document.getElementById('memberGrowthChart').getContext('2d');
    const memberLabels = @json(array_column($memberGrowth, 'month'));
    const memberCounts = @json(array_column($memberGrowth, 'members'));

    new Chart(memberCtx, {
        type: 'line',
        data: {
            labels: memberLabels,
            datasets: [{
                label: 'Total Members',
                data: memberCounts,
                borderColor: 'rgba(153, 102, 255, 1)',
                backgroundColor: 'rgba(153, 102, 255, 0.2)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
