@extends('layouts.app')

@section('title', 'Loan Collaterals')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.show', $loan->id) }}">{{ $loan->loan_number }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Collaterals</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-shield-alt me-2"></i>Loan Collaterals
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
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    Collateral Items
                </h5>
            </div>
            <div class="card-body">
                @if($collaterals->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-shield-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Collaterals Found</h5>
                    <p class="text-muted">No collateral items have been pledged for this loan.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Item Name</th>
                                <th>Description</th>
                                <th>Estimated Value</th>
                                <th>Serial Number</th>
                                <th>Condition</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($collaterals as $collateral)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $collateral->item_name }}</strong>
                                </td>
                                <td>{{ $collateral->description }}</td>
                                <td>{{ number_format($collateral->estimated_value) }} UGX</td>
                                <td>{{ $collateral->serial_number ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $collateral->condition == 'excellent' ? 'success' : ($collateral->condition == 'good' ? 'info' : ($collateral->condition == 'fair' ? 'warning' : 'secondary')) }}">
                                        {{ ucfirst($collateral->condition) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $collateral->status == 'pledged' ? 'primary' : ($collateral->status == 'released' ? 'success' : ($collateral->status == 'seized' ? 'danger' : 'secondary')) }}">
                                        {{ ucfirst($collateral->status) }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#viewCollateralModal{{ $collateral->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- View Collateral Modal -->
                            <div class="modal fade" id="viewCollateralModal{{ $collateral->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Collateral Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-sm">
                                                <tr>
                                                    <th width="40%">Item Name:</th>
                                                    <td>{{ $collateral->item_name }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Description:</th>
                                                    <td>{{ $collateral->description }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Estimated Value:</th>
                                                    <td>{{ number_format($collateral->estimated_value) }} UGX</td>
                                                </tr>
                                                <tr>
                                                    <th>Serial Number:</th>
                                                    <td>{{ $collateral->serial_number ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Condition:</th>
                                                    <td>
                                                        <span class="badge bg-{{ $collateral->condition == 'excellent' ? 'success' : ($collateral->condition == 'good' ? 'info' : ($collateral->condition == 'fair' ? 'warning' : 'secondary')) }}">
                                                            {{ ucfirst($collateral->condition) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Status:</th>
                                                    <td>
                                                        <span class="badge bg-{{ $collateral->status == 'pledged' ? 'primary' : ($collateral->status == 'released' ? 'success' : ($collateral->status == 'seized' ? 'danger' : 'secondary')) }}">
                                                            {{ ucfirst($collateral->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                @if($collateral->location)
                                                <tr>
                                                    <th>Storage Location:</th>
                                                    <td>{{ $collateral->location }}</td>
                                                </tr>
                                                @endif
                                                @if($collateral->storage_notes)
                                                <tr>
                                                    <th>Storage Notes:</th>
                                                    <td>{{ $collateral->storage_notes }}</td>
                                                </tr>
                                                @endif
                                                @if($collateral->insurance_details)
                                                <tr>
                                                    <th>Insurance:</th>
                                                    <td>{{ $collateral->insurance_details }}</td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <th>Created At:</th>
                                                    <td>{{ $collateral->created_at->format('M d, Y H:i') }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Updated At:</th>
                                                    <td>{{ $collateral->updated_at->format('M d, Y H:i') }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Total Collateral Value</h6>
                                <h3 class="text-primary">{{ number_format($collaterals->sum('estimated_value')) }} UGX</h3>
                                <p class="text-muted mb-0">Total estimated value of all collateral items</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Loan-to-Collateral Ratio</h6>
                                @php
                                    $totalCollateralValue = $collaterals->sum('estimated_value');
                                    $ratio = $loan->principal_amount > 0 ? ($totalCollateralValue / $loan->principal_amount) * 100 : 0;
                                @endphp
                                <h3 class="{{ $ratio >= 150 ? 'text-success' : ($ratio >= 100 ? 'text-warning' : 'text-danger') }}">
                                    {{ number_format($ratio, 1) }}%
                                </h3>
                                <p class="text-muted mb-0">
                                    @if($ratio >= 150)
                                    Excellent collateral coverage
                                    @elseif($ratio >= 100)
                                    Adequate collateral coverage
                                    @else
                                    Insufficient collateral coverage
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
