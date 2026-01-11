@extends('loans.index')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <div class="card loan-card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>Application Details
                    </h4>
                    <span class="badge bg-light text-dark fs-6">{{ $application->application_number }}</span>
                </div>
                <div class="card-body">
                    <!-- Application Status -->
                    <div class="alert alert-{{ $application->status == 'approved' ? 'success' : ($application->status == 'pending' ? 'warning' : 'danger') }} mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="alert-heading mb-1">Application Status: {{ ucfirst($application->status) }}</h5>
                                <p class="mb-0">Submitted on {{ $application->created_at->format('F d, Y') }}</p>
                            </div>
                            <i class="fas fa-{{ $application->status == 'approved' ? 'check-circle' : ($application->status == 'pending' ? 'clock' : 'times-circle') }} fa-2x"></i>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Loan Details -->
                        <div class="col-md-6">
                            <h5 class="text-success mb-3">Loan Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Loan Product</th>
                                    <td>{{ $application->loanProduct->name }}</td>
                                </tr>
                                <tr>
                                    <th>Requested Amount</th>
                                    <td class="fw-bold">UGX {{ number_format($application->requested_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Repayment Period</th>
                                    <td>{{ $application->requested_tenure }} months</td>
                                </tr>
                                <tr>
                                    <th>Interest Rate</th>
                                    <td>{{ $application->interest_rate }}% per annum</td>
                                </tr>
                                <tr>
                                    <th>Monthly Repayment</th>
                                    <td class="fw-bold text-success">UGX {{ number_format($application->monthly_repayment, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Total Repayment</th>
                                    <td class="fw-bold">UGX {{ number_format($application->total_repayment, 2) }}</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Application Details -->
                        <div class="col-md-6">
                            <h5 class="text-success mb-3">Application Details</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Purpose</th>
                                    <td>{{ $application->purpose }}</td>
                                </tr>
                                <tr>
                                    <th>Repayment Plan</th>
                                    <td>{{ $application->repayment_plan ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <th>Applicant</th>
                                    <td>{{ $application->user->first_name }} {{ $application->user->last_name }}</td>
                                </tr>
                                <tr>
                                    <th>Member Number</th>
                                    <td>{{ $application->user->member_number }}</td>
                                </tr>
                                <tr>
                                    <th>Application Date</th>
                                    <td>{{ $application->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated</th>
                                    <td>{{ $application->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Guarantors Section -->
                    @if(!empty($application->guarantors))
                        <div class="mt-4">
                            <h5 class="text-success mb-3">Guarantors</h5>
                            <div class="row">
                                @foreach($application->guarantors as $guarantorId)
                                    @php
                                        $guarantor = \App\Models\User::find($guarantorId);
                                    @endphp
                                    @if($guarantor)
                                        <div class="col-md-6 mb-2">
                                            <div class="card border">
                                                <div class="card-body py-2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <h6 class="mb-1">{{ $guarantor->first_name }} {{ $guarantor->last_name }}</h6>
                                                            <small class="text-muted">{{ $guarantor->member_number }}</small>
                                                        </div>
                                                        <span class="badge bg-info">Guarantor</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Admin Notes (if any) -->
                    @if($application->reviewer_notes || $application->approval_notes || $application->rejection_reason)
                        <div class="mt-4">
                            <h5 class="text-success mb-3">Administrator Notes</h5>
                            <div class="card border-warning">
                                <div class="card-body">
                                    @if($application->reviewer_notes)
                                        <p><strong>Reviewer Notes:</strong> {{ $application->reviewer_notes }}</p>
                                    @endif
                                    @if($application->approval_notes)
                                        <p><strong>Approval Notes:</strong> {{ $application->approval_notes }}</p>
                                    @endif
                                    @if($application->rejection_reason)
                                        <p><strong>Rejection Reason:</strong> {{ $application->rejection_reason }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('loan.applications') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Applications
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection