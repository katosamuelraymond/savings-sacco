@extends('layouts.app')

@section('title', 'Loan Guarantors')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                    <li class="breadcrumb-item"><a
                            href="{{ route('head-office.loans.show', $loan->id) }}">{{ $loan->loan_number }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Guarantors</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="page-title mb-0">
                    <i class="fas fa-users me-2"></i>Loan Guarantors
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
        <!-- Left Column: Guarantors List -->
        <div class="col-md-8">
            <!-- Guarantors List Card -->
            <div class="card-custom mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>Guarantors List
                    </h5>
                </div>
                <div class="card-body">
                    @if ($guarantors->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Guarantors Found</h5>
                            <p class="text-muted">No guarantors have been added for this loan.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Full Name</th>
                                        <th>Phone Number</th>
                                        <th>Relationship</th>
                                        <th>Status</th>
                                        <th>Contacted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($guarantors as $guarantor)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <strong>{{ $guarantor->full_name }}</strong>
                                            </td>
                                            <td>{{ $guarantor->phone_number ?? 'N/A' }}</td>
                                            <td>{{ $guarantor->relationship ?? 'N/A' }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $guarantor->status == 'verified' ? 'success' : ($guarantor->status == 'rejected' ? 'danger' : 'warning') }}">
                                                    {{ $guarantor->status_label }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($guarantor->contacted)
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check me-1"></i>Yes
                                                        @if ($guarantor->contacted_date)
                                                            <br><small>{{ $guarantor->contacted_date->format('M d, Y') }}</small>
                                                        @endif
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-times me-1"></i>No
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-info"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#viewGuarantorModal{{ $guarantor->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Guarantor Analysis Card -->
            <div class="card-custom mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Guarantor Analysis
                    </h5>
                </div>
                <div class="card-body">
                    @if ($guarantors->isNotEmpty())
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Verification Rate:</strong>
                                    <div class="progress mt-1" style="height: 20px;">
                                        @php
                                            $verificationRate =
                                                $guarantors->count() > 0
                                                    ? ($guarantors->where('status', 'verified')->count() /
                                                            $guarantors->count()) *
                                                        100
                                                    : 0;
                                        @endphp
                                        <div class="progress-bar bg-success" role="progressbar"
                                            style="width: {{ $verificationRate }}%">
                                            {{ round($verificationRate, 1) }}%
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Contact Rate:</strong>
                                    <div class="progress mt-1" style="height: 20px;">
                                        @php
                                            $contactRate =
                                                $guarantors->count() > 0
                                                    ? ($guarantors->where('contacted', true)->count() /
                                                            $guarantors->count()) *
                                                        100
                                                    : 0;
                                        @endphp
                                        <div class="progress-bar bg-info" role="progressbar"
                                            style="width: {{ $contactRate }}%">
                                            {{ round($contactRate, 1) }}%
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Recommendation:</strong>
                            @if ($guarantors->where('status', 'verified')->count() >= 2)
                                <span class="text-success">This loan has adequate guarantor coverage with
                                    {{ $guarantors->where('status', 'verified')->count() }} verified guarantors.</span>
                            @elseif($guarantors->where('status', 'verified')->count() >= 1)
                                <span class="text-warning">This loan has
                                    {{ $guarantors->where('status', 'verified')->count() }} verified guarantor. Consider
                                    adding more for better coverage.</span>
                            @else
                                <span class="text-danger">This loan has no verified guarantors. Strongly recommend adding
                                    and verifying guarantors before approval.</span>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-3">
                            <p class="text-muted mb-0">No guarantors to analyze</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Statistics & Details -->
        <div class="col-md-4">
            <!-- Statistics Card -->
            <div class="card-custom mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Guarantor Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h2 class="text-primary">{{ $guarantors->count() }}</h2>
                        <p class="text-muted mb-0">Total Guarantors</p>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="border rounded p-3 mb-3">
                                <h4 class="text-success mb-1">{{ $guarantors->where('status', 'verified')->count() }}</h4>
                                <small class="text-muted">Verified</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3 mb-3">
                                <h4 class="text-warning mb-1">{{ $guarantors->where('status', 'pending')->count() }}</h4>
                                <small class="text-muted">Pending</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3">
                                <h4 class="text-danger mb-1">{{ $guarantors->where('status', 'rejected')->count() }}</h4>
                                <small class="text-muted">Rejected</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3">
                                <h4 class="text-info mb-1">{{ $guarantors->where('contacted', true)->count() }}</h4>
                                <small class="text-muted">Contacted</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loan Summary Card -->
            <div class="card-custom mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-file-invoice-dollar me-2"></i>Loan Summary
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
                            <th>Principal Amount:</th>
                            <td>{{ number_format($loan->principal_amount) }} UGX</td>
                        </tr>
                        <tr>
                            <th>Status:</th>
                            <td>{!! $loan->status_badge !!}</td>
                        </tr>
                        <tr>
                            <th>Required Guarantors:</th>
                            <td>
                                @php
                                    $requiredGuarantors =
                                        $loan->principal_amount > 5000000
                                            ? 3
                                            : ($loan->principal_amount > 2000000
                                                ? 2
                                                : 1);
                                @endphp
                                <span
                                    class="badge bg-{{ $guarantors->where('status', 'verified')->count() >= $requiredGuarantors ? 'success' : 'danger' }}">
                                    {{ $requiredGuarantors }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Coverage Ratio Card -->
            <div class="card-custom">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-shield-alt me-2"></i>Guarantor Coverage
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        @php
                            $requiredGuarantors =
                                $loan->principal_amount > 5000000 ? 3 : ($loan->principal_amount > 2000000 ? 2 : 1);
                            $verifiedCount = $guarantors->where('status', 'verified')->count();
                            $coveragePercentage =
                                $requiredGuarantors > 0 ? ($verifiedCount / $requiredGuarantors) * 100 : 100;
                        @endphp

                        @if ($coveragePercentage >= 100)
                            <h4 class="text-success mb-3">✓ Fully Covered</h4>
                        @elseif($coveragePercentage >= 50)
                            <h4 class="text-warning mb-3">⚠ Partially Covered</h4>
                        @else
                            <h4 class="text-danger mb-3">✗ Insufficient Coverage</h4>
                        @endif

                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar bg-{{ $coveragePercentage >= 100 ? 'success' : ($coveragePercentage >= 50 ? 'warning' : 'danger') }}"
                                role="progressbar" style="width: {{ min($coveragePercentage, 100) }}%">
                                {{ round($coveragePercentage, 1) }}%
                            </div>
                        </div>

                        <p class="text-muted mb-0">
                            {{ $verifiedCount }} out of {{ $requiredGuarantors }} required guarantors verified
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Guarantor Detail Modals -->
    @foreach ($guarantors as $guarantor)
        <div class="modal fade" id="viewGuarantorModal{{ $guarantor->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Guarantor Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr>
                                        <th width="40%">Full Name:</th>
                                        <td>{{ $guarantor->full_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone Number:</th>
                                        <td>{{ $guarantor->phone_number ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Relationship:</th>
                                        <td>{{ $guarantor->relationship ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>ID Number:</th>
                                        <td>{{ $guarantor->id_number ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Occupation:</th>
                                        <td>{{ $guarantor->occupation ?? 'N/A' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm">
                                    <tr>
                                        <th width="40%">Residence:</th>
                                        <td>{{ $guarantor->residence ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            <span
                                                class="badge bg-{{ $guarantor->status == 'verified' ? 'success' : ($guarantor->status == 'rejected' ? 'danger' : 'warning') }}">
                                                {{ $guarantor->status_label }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Contacted:</th>
                                        <td>
                                            @if ($guarantor->contacted)
                                                <span class="badge bg-success">Yes</span>
                                                @if ($guarantor->contacted_date)
                                                    <br><small>Date:
                                                        {{ $guarantor->contacted_date->format('M d, Y') }}</small>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if ($guarantor->verifier)
                                        <tr>
                                            <th>Verified By:</th>
                                            <td>{{ $guarantor->verifier->full_name }}</td>
                                        </tr>
                                    @endif
                                    @if ($guarantor->verified_at)
                                        <tr>
                                            <th>Verified At:</th>
                                            <td>{{ $guarantor->verified_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>

                        @if ($guarantor->contact_notes)
                            <div class="mt-3">
                                <h6>Contact Notes:</h6>
                                <div class="border rounded p-3 bg-light">
                                    {{ $guarantor->contact_notes }}
                                </div>
                            </div>
                        @endif

                        @if ($guarantor->id_copy_path)
                            <div class="mt-3">
                                <h6>ID Copy:</h6>
                                <a href="{{ asset('storage/' . $guarantor->id_copy_path) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-file-pdf me-1"></i> View ID Copy
                                </a>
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
