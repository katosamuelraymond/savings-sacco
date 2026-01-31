@extends('layouts.app')

@section('title', 'Loan Repayments')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.show', $loan->id) }}">{{ $loan->loan_number }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Repayments</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-receipt me-2"></i>Loan Repayments
            </h1>
            <div>
                <a href="{{ route('head-office.loans.show', $loan->id) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Loan
                </a>
            </div>
        </div>
        <p class="text-muted mb-0">Loan Number: {{ $loan->loan_number }} | Member: {{ $loan->member->full_name }}</p>
    </div>
</div>

<div class="row">
    <!-- Left Column: Repayments List -->
    <div class="col-md-8">
        <!-- Repayments List Card -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>Repayment History
                </h5>
            </div>
            <div class="card-body">
                @if($repayments->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Repayments Found</h5>
                    <p class="text-muted">No repayment records found for this loan.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Receipt #</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Principal</th>
                                <th>Interest</th>
                                <th>Penalty</th>
                                <th>Status</th>
                                <th>Location</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($repayments as $repayment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $repayment->receipt_number }}</strong>
                                </td>
                                <td>{{ $repayment->payment_date->format('M d, Y') }}</td>
                                <td>
                                    <strong>{{ number_format($repayment->amount, 2) }}</strong>
                                    <div class="text-muted small">UGX</div>
                                </td>
                                <td>{{ number_format($repayment->principal_amount, 2) }}</td>
                                <td>{{ number_format($repayment->interest_amount, 2) }}</td>
                                <td>
                                    @if($repayment->penalty_amount > 0)
                                    <span class="text-danger">{{ number_format($repayment->penalty_amount, 2) }}</span>
                                    @else
                                    {{ number_format($repayment->penalty_amount, 2) }}
                                    @endif
                                </td>
                                <td>{!! $repayment->payment_status_badge !!}</td>
                                <td>{!! $repayment->location_badge !!}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#viewRepaymentModal{{ $repayment->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $repayments->links() }}
                </div>
                @endif
            </div>
        </div>

        <!-- Repayment Trends Card -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-line me-2"></i>Payment Trends
                </h5>
            </div>
            <div class="card-body">
                @if($repayments->isNotEmpty())
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <strong>On-Time Payment Rate:</strong>
                            <div class="progress mt-1" style="height: 20px;">
                                @php
                                    $onTimeRate = $repayments->count() > 0 ?
                                        ($stats['on_time_payments'] / $repayments->count()) * 100 : 0;
                                @endphp
                                <div class="progress-bar bg-success" role="progressbar"
                                     style="width: {{ $onTimeRate }}%">
                                    {{ round($onTimeRate, 1) }}%
                                </div>
                            </div>
                            <small class="text-muted">{{ $stats['on_time_payments'] }} out of {{ $repayments->count() }} payments were on time</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <strong>Late Payment Rate:</strong>
                            <div class="progress mt-1" style="height: 20px;">
                                @php
                                    $lateRate = $repayments->count() > 0 ?
                                        ($stats['late_payments'] / $repayments->count()) * 100 : 0;
                                @endphp
                                <div class="progress-bar bg-danger" role="progressbar"
                                     style="width: {{ $lateRate }}%">
                                    {{ round($lateRate, 1) }}%
                                </div>
                            </div>
                            <small class="text-muted">{{ $stats['late_payments'] }} out of {{ $repayments->count() }} payments were late</small>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Payment Behavior:</strong>
                    @if($onTimeRate >= 90)
                    <span class="text-success">Excellent payment discipline with {{ round($onTimeRate, 1) }}% on-time payments.</span>
                    @elseif($onTimeRate >= 70)
                    <span class="text-warning">Good payment discipline with {{ round($onTimeRate, 1) }}% on-time payments.</span>
                    @else
                    <span class="text-danger">Poor payment discipline with {{ round($onTimeRate, 1) }}% on-time payments. Consider monitoring closely.</span>
                    @endif
                </div>
                @else
                <div class="text-center py-3">
                    <p class="text-muted mb-0">No repayment data available for trend analysis</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Statistics & Details -->
    <div class="col-md-4">
        <!-- Summary Statistics Card -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>Repayment Summary
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <h2 class="text-primary">{{ number_format($stats['total_paid'], 2) }}</h2>
                    <p class="text-muted mb-0">Total Amount Paid (UGX)</p>
                </div>

                <div class="row">
                    <div class="col-6">
                        <div class="border rounded p-3 mb-3">
                            <h4 class="text-info mb-1">{{ number_format($stats['total_interest'], 2) }}</h4>
                            <small class="text-muted">Total Interest</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3 mb-3">
                            <h4 class="text-danger mb-1">{{ number_format($stats['total_penalty'], 2) }}</h4>
                            <small class="text-muted">Total Penalty</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <h4 class="text-success mb-1">{{ $stats['on_time_payments'] }}</h4>
                            <small class="text-muted">On-Time</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <h4 class="text-warning mb-1">{{ $stats['late_payments'] }}</h4>
                            <small class="text-muted">Late</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loan Status Card -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-file-invoice-dollar me-2"></i>Loan Status
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th>Loan Number:</th>
                        <td>{{ $loan->loan_number }}</td>
                    </tr>
                    <tr>
                        <th>Member:</th>
                        <td>{{ $loan->member->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Principal:</th>
                        <td>{{ number_format($loan->principal_amount, 2) }} UGX</td>
                    </tr>
                    <tr>
                        <th>Paid:</th>
                        <td>
                            <strong>{{ number_format($loan->amount_paid, 2) }} UGX</strong>
                            <div class="progress mt-1" style="height: 5px;">
                                @php
                                    $paidPercentage = $loan->total_amount > 0 ? ($loan->amount_paid / $loan->total_amount) * 100 : 0;
                                @endphp
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $paidPercentage }}%"></div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th>Balance:</th>
                        <td><strong>{{ number_format($loan->balance, 2) }} UGX</strong></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>{!! $loan->status_badge !!}</td>
                    </tr>
                    @if($loan->next_payment_date)
                    <tr>
                        <th>Next Payment:</th>
                        <td>
                            {{ $loan->next_payment_date->format('M d, Y') }}
                            @php
                                $daysUntilNext = now()->diffInDays($loan->next_payment_date, false);
                            @endphp
                            @if($daysUntilNext < 0)
                            <span class="badge bg-danger ms-1">{{ abs($daysUntilNext) }}d overdue</span>
                            @elseif($daysUntilNext <= 7)
                            <span class="badge bg-warning ms-1">{{ $daysUntilNext }}d left</span>
                            @else
                            <span class="badge bg-success ms-1">{{ $daysUntilNext }}d left</span>
                            @endif
                        </td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        <!-- Payment Breakdown Card -->
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-percentage me-2"></i>Payment Composition
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    @php
                        $totalPaid = $stats['total_paid'];
                        $principalPercentage = $totalPaid > 0 ? (($totalPaid - $stats['total_interest'] - $stats['total_penalty']) / $totalPaid) * 100 : 0;
                        $interestPercentage = $totalPaid > 0 ? ($stats['total_interest'] / $totalPaid) * 100 : 0;
                        $penaltyPercentage = $totalPaid > 0 ? ($stats['total_penalty'] / $totalPaid) * 100 : 0;
                    @endphp

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Principal</span>
                            <span>{{ number_format($principalPercentage, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $principalPercentage }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Interest</span>
                            <span>{{ number_format($interestPercentage, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-info" role="progressbar" style="width: {{ $interestPercentage }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Penalty</span>
                            <span>{{ number_format($penaltyPercentage, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $penaltyPercentage }}%"></div>
                        </div>
                    </div>

                    <p class="text-muted mb-0">
                        Shows the composition of total payments made
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Repayment Detail Modals -->
@foreach($repayments as $repayment)
<div class="modal fade" id="viewRepaymentModal{{ $repayment->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Repayment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Receipt Number:</th>
                                <td>{{ $repayment->receipt_number }}</td>
                            </tr>
                            <tr>
                                <th>Payment Date:</th>
                                <td>{{ $repayment->payment_date->format('M d, Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Due Date:</th>
                                <td>{{ $repayment->due_date->format('M d, Y') }}</td>
                            </tr>
                            <tr>
                                <th>Installment #:</th>
                                <td>{{ $repayment->installment_number }}</td>
                            </tr>
                            <tr>
                                <th>Payment Method:</th>
                                <td>{{ ucfirst($repayment->payment_method) }}</td>
                            </tr>
                            @if($repayment->reference_number)
                            <tr>
                                <th>Reference #:</th>
                                <td>{{ $repayment->reference_number }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Total Amount:</th>
                                <td><strong>{{ number_format($repayment->amount, 2) }} UGX</strong></td>
                            </tr>
                            <tr>
                                <th>Principal:</th>
                                <td>{{ number_format($repayment->principal_amount, 2) }} UGX</td>
                            </tr>
                            <tr>
                                <th>Interest:</th>
                                <td>{{ number_format($repayment->interest_amount, 2) }} UGX</td>
                            </tr>
                            <tr>
                                <th>Penalty:</th>
                                <td>
                                    @if($repayment->penalty_amount > 0)
                                    <span class="text-danger">{{ number_format($repayment->penalty_amount, 2) }} UGX</span>
                                    @else
                                    {{ number_format($repayment->penalty_amount, 2) }} UGX
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Payment Status:</th>
                                <td>{!! $repayment->payment_status_badge !!}</td>
                            </tr>
                            <tr>
                                <th>Recorded By:</th>
                                <td>{{ $repayment->recordedBy->full_name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Location:</th>
                                <td>{!! $repayment->location_badge !!}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Balance Before:</th>
                                <td>{{ number_format($repayment->balance_before, 2) }} UGX</td>
                            </tr>
                            <tr>
                                <th>Balance After:</th>
                                <td>{{ number_format($repayment->balance_after, 2) }} UGX</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Days Late:</th>
                                <td>
                                    @if($repayment->days_late > 0)
                                    <span class="badge bg-danger">{{ $repayment->days_late }} days</span>
                                    @else
                                    <span class="badge bg-success">On time</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Verified By:</th>
                                <td>{{ $repayment->verifiedBy->full_name ?? 'N/A' }}</td>
                            </tr>
                            @if($repayment->verified_at)
                            <tr>
                                <th>Verified At:</th>
                                <td>{{ $repayment->verified_at->format('M d, Y H:i') }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>

                @if($repayment->notes)
                <div class="mt-3">
                    <h6>Notes:</h6>
                    <div class="border rounded p-3 bg-light">
                        {{ $repayment->notes }}
                    </div>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection
