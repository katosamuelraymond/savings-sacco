@extends('layouts.app')

@section('title', 'Penalty Waivers')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item active" aria-current="page">Penalty Waivers</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-file-invoice-dollar me-2"></i>Penalty Waivers
            </h1>
            <div>
                <a href="{{ route('head-office.loans.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Loans
                </a>
            </div>
        </div>
        <p class="text-muted mb-0">Manage penalty waivers requiring Head Office approval</p>
    </div>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Pending Waivers</h6>
                <h3 class="card-title mb-0">
                    {{ \App\Models\PenaltyWaiver::where('approval_level', 'head_office')->whereNull('approved_by')->count() }}
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Waived</h6>
                <h3 class="card-title mb-0">{{ number_format($totalWaived) }}</h3>
                <small class="text-muted">UGX</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Approved Waivers</h6>
                <h3 class="card-title mb-0">
                    {{ \App\Models\PenaltyWaiver::where('approval_level', 'head_office')->whereNotNull('approved_by')->count() }}
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                <form method="GET" action="{{ route('head-office.loans.penalty-waivers') }}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text"
                                       name="search"
                                       class="form-control"
                                       placeholder="Search by loan number, member name..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Waivers Table -->
<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                @if($waivers->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h4>No penalty waivers</h4>
                    <p class="text-muted">All penalty waivers have been processed.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Loan Details</th>
                                <th>Penalty Details</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Requested</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($waivers as $waiver)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="fas fa-hand-holding-usd fa-2x text-primary"></i>
                                        </div>
                                        <div>
                                            <div>
                                                <strong>{{ $waiver->loan->loan_number }}</strong>
                                            </div>
                                            <div class="text-muted small">
                                                {{ $waiver->loan->member->full_name }}
                                            </div>
                                            <div class="text-muted small">
                                                {{ $waiver->loan->branch->name ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="mb-1">
                                        <small class="text-muted">Original Penalty:</small>
                                        <div class="fw-bold">{{ number_format($waiver->original_penalty) }}</div>
                                    </div>
                                    <div class="mb-1">
                                        <small class="text-muted">Waived Amount:</small>
                                        <div class="fw-bold text-success">{{ number_format($waiver->waived_amount) }}</div>
                                    </div>
                                    <div>
                                        <small class="text-muted">Remaining:</small>
                                        <div class="fw-bold">{{ number_format($waiver->remaining_penalty) }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="mb-2">
                                        <span class="badge bg-info">{{ $waiver->reason_label }}</span>
                                    </div>
                                    @if($waiver->reason_details)
                                    <div class="text-muted small">
                                        {{ Str::limit($waiver->reason_details, 100) }}
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    @if($waiver->approved_by)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i> Approved
                                    </span>
                                    <div class="text-muted small mt-1">
                                        By: {{ $waiver->approver->full_name ?? 'N/A' }}
                                    </div>
                                    @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    {{ $waiver->created_at->format('M d, Y') }}
                                    <div class="text-muted small">
                                        {{ $waiver->created_at->diffForHumans() }}
                                    </div>
                                </td>
                                <td>
                                    @if(!$waiver->approved_by)
                                    <button type="button"
                                            class="btn btn-sm btn-success"
                                            data-bs-toggle="modal"
                                            data-bs-target="#approveWaiverModal{{ $waiver->id }}">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    @else
                                    <a href="{{ route('head-office.loans.show', $waiver->loan_id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> View Loan
                                    </a>
                                    @endif
                                </td>
                            </tr>

                            <!-- Approve Waiver Modal -->
                            <div class="modal fade" id="approveWaiverModal{{ $waiver->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Approve Penalty Waiver</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST" action="{{ route('head-office.loans.penalty-waivers.approve', $waiver->id) }}">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="alert alert-info">
                                                    <i class="fas fa-info-circle me-2"></i>
                                                    <strong>Loan:</strong> {{ $waiver->loan->loan_number }}<br>
                                                    <strong>Member:</strong> {{ $waiver->loan->member->full_name }}<br>
                                                    <strong>Penalty:</strong> {{ number_format($waiver->original_penalty) }} UGX<br>
                                                    <strong>To Waive:</strong> {{ number_format($waiver->waived_amount) }} UGX<br>
                                                    <strong>Reason:</strong> {{ $waiver->reason_label }}
                                                </div>

                                                @if($waiver->reason_details)
                                                <div class="mb-3">
                                                    <label class="form-label">Reason Details</label>
                                                    <div class="form-control-plaintext">
                                                        {{ $waiver->reason_details }}
                                                    </div>
                                                </div>
                                                @endif

                                                <div class="mb-3">
                                                    <label for="approval_notes{{ $waiver->id }}" class="form-label">Approval Notes (Optional)</label>
                                                    <textarea class="form-control" id="approval_notes{{ $waiver->id }}"
                                                              name="approval_notes" rows="3"
                                                              placeholder="Add any notes about this approval..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success">Approve Waiver</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $waivers->firstItem() }} to {{ $waivers->lastItem() }} of {{ $waivers->total() }} waivers
                    </div>
                    <div>
                        {{ $waivers->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Guidelines -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-gavel me-2"></i>Penalty Waiver Guidelines
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-check-circle text-success me-2"></i>Approve Waiver if:</h6>
                        <ul class="text-muted">
                            <li>Member has genuine hardship (sickness, accident, natural disaster)</li>
                            <li>Member has good repayment history (90%+ on-time payments)</li>
                            <li>This is the first penalty waiver request for this member</li>
                            <li>Waiver amount is reasonable (not more than 50% of penalty)</li>
                            <li>Member has shown effort to make partial payments</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-times-circle text-danger me-2"></i>Reject Waiver if:</h6>
                        <ul class="text-muted">
                            <li>Member has frequent penalty waiver requests</li>
                            <li>Poor repayment history (frequent late payments)</li>
                            <li>No evidence of genuine hardship</li>
                            <li>Member can afford to pay (adequate savings balance)</li>
                            <li>Waiver amount is excessive (more than 50% of penalty)</li>
                        </ul>
                    </div>
                </div>

                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Important:</strong> Always verify the reason for penalty waiver.
                    Consider the member's overall relationship with the SACCO and their repayment history.
                    Document the reason for approval or rejection.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
