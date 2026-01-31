@extends('layouts.app')

@section('title', $branch->name . ' - Monthly Summary')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.index') }}">Branches</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.show', $branch->id) }}">{{ $branch->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Monthly Summary - {{ $date->format('F Y') }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title mb-0">
                    <i class="fas fa-calendar-alt me-2"></i>{{ $branch->name }} - Monthly Summary
                </h1>
                <p class="text-muted mb-0">{{ $date->format('F Y') }} Performance Overview</p>
            </div>
            <div class="d-flex align-items-center">
                <a href="{{ route('head-office.branches.monthly-summary', [$branch->id, $prevMonth->year, $prevMonth->month]) }}"
                   class="btn btn-light me-2">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <div class="input-group me-2" style="width: auto;">
                    <select id="monthPicker" class="form-select">
                        @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $date->month == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                        @endfor
                    </select>
                    <select id="yearPicker" class="form-select">
                        @for($y = date('Y') - 5; $y <= date('Y'); $y++)
                        <option value="{{ $y }}" {{ $date->year == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                        @endfor
                    </select>
                </div>
                <a href="{{ route('head-office.branches.monthly-summary', [$branch->id, $nextMonth->year, $nextMonth->month]) }}"
                   class="btn btn-light me-2">
                    <i class="fas fa-chevron-right"></i>
                </a>
                <a href="{{ route('head-office.branches.show', $branch->id) }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-1"></i> Back to Branch
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Deposits</h6>
                <h3 class="card-title mb-0">{{ number_format($summary['deposits']) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Withdrawals</h6>
                <h3 class="card-title mb-0">{{ number_format($summary['withdrawals']) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Net Cashflow</h6>
                <h3 class="card-title mb-0 {{ ($summary['deposits'] - $summary['withdrawals']) >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ number_format($summary['deposits'] - $summary['withdrawals']) }}
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Expenses</h6>
                <h3 class="card-title mb-0">{{ number_format($summary['expenses']) }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4 offset-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">New Members</h6>
                <h3 class="card-title mb-0">{{ $summary['new_members'] }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Daily Breakdown Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>Daily Cashflow - {{ $date->format('F Y') }}
                </h5>
            </div>
            <div class="card-body-custom">
                <canvas id="dailyCashflowChart" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Daily Breakdown Table -->
<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-table me-2"></i>Daily Breakdown - {{ $date->format('F Y') }}
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Deposits</th>
                                <th>Withdrawals</th>
                                <th>Net Cashflow</th>
                                <th>Transactions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dailyBreakdown as $day)
                            <tr>
                                <td>{{ $day['date'] }}</td>
                                <td>
                                    <strong>{{ $day['day'] }}</strong>
                                </td>
                                <td>{{ number_format($day['deposits']) }}</td>
                                <td>{{ number_format($day['withdrawals']) }}</td>
                                <td class="{{ $day['net_cashflow'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    <strong>{{ number_format($day['net_cashflow']) }}</strong>
                                </td>
                                <td>{{ $day['transactions_count'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <td colspan="2"><strong>Monthly Totals:</strong></td>
                                <td><strong>{{ number_format(array_sum(array_column($dailyBreakdown, 'deposits'))) }}</strong></td>
                                <td><strong>{{ number_format(array_sum(array_column($dailyBreakdown, 'withdrawals'))) }}</strong></td>
                                <td><strong>{{ number_format(array_sum(array_column($dailyBreakdown, 'net_cashflow'))) }}</strong></td>
                                <td><strong>{{ array_sum(array_column($dailyBreakdown, 'transactions_count')) }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Date picker navigation
    const monthPicker = document.getElementById('monthPicker');
    const yearPicker = document.getElementById('yearPicker');

    function navigateToMonth() {
        const month = monthPicker.value;
        const year = yearPicker.value;
        window.location.href = `/head-office/branches/{{ $branch->id }}/monthly-summary/${year}/${month}`;
    }

    monthPicker.addEventListener('change', navigateToMonth);
    yearPicker.addEventListener('change', navigateToMonth);

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            window.location.href = '{{ route("head-office.branches.monthly-summary", [$branch->id, $prevMonth->year, $prevMonth->month]) }}';
        } else if (e.key === 'ArrowRight') {
            window.location.href = '{{ route("head-office.branches.monthly-summary", [$branch->id, $nextMonth->year, $nextMonth->month]) }}';
        }
    });

    // Daily Cashflow Chart
    const dailyCtx = document.getElementById('dailyCashflowChart').getContext('2d');
    const dailyLabels = @json(array_column($dailyBreakdown, 'day'));
    const dailyNetCashflow = @json(array_column($dailyBreakdown, 'net_cashflow'));

    new Chart(dailyCtx, {
        type: 'bar',
        data: {
            labels: dailyLabels,
            datasets: [{
                label: 'Net Cashflow',
                data: dailyNetCashflow,
                backgroundColor: function(context) {
                    const value = context.dataset.data[context.dataIndex];
                    return value >= 0 ? 'rgba(40, 167, 69, 0.7)' : 'rgba(220, 53, 69, 0.7)';
                },
                borderColor: function(context) {
                    const value = context.dataset.data[context.dataIndex];
                    return value >= 0 ? 'rgba(40, 167, 69, 1)' : 'rgba(220, 53, 69, 1)';
                },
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
</script>
@endpush
@endsection
