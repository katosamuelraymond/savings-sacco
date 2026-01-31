@extends('layouts.app')

@section('title', 'Loan Details')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $loan->loan_number }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-file-invoice-dollar me-2"></i>Loan Details
            </h1>
            <div class="btn-group">
                <a href="{{ route('head-office.loans.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
                @if(in_array($loan->status, ['submitted', 'under_review', 'pending_head_office']) && $loan->approval_level_needed === 'head_office')
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveModal">
                    <i class="fas fa-check me-1"></i> Approve
                </button>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="fas fa-times me-1"></i> Reject
                </button>
                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#requestInfoModal">
                    <i class="fas fa-question-circle me-1"></i> Request Info
                </button>
                @endif
                @if($loan->status === 'approved')
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#disburseModal">
                    <i class="fas fa-money-check-alt me-1"></i> Disburse
                </button>
                @endif
            </div>
        </div>
        <p class="text-muted mb-0">Loan Number: {{ $loan->loan_number }}</p>
    </div>
</div>

<!-- Status Alert -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-{{ $loan->status == 'defaulted' ? 'danger' : ($loan->status == 'active' ? 'warning' : 'info') }} d-flex justify-content-between align-items-center">
            <div>
                <strong>Status:</strong> {!! $loan->status_badge !!}
                @if($loan->approval_level_needed === 'head_office')
                <span class="badge bg-dark ms-2">Requires Head Office Approval</span>
                @endif
                @if($loan->days_overdue > 0)
                <span class="badge bg-danger ms-2">{{ $loan->days_overdue }} days overdue</span>
                @endif
            </div>
            <div>
                <strong>Created:</strong> {{ $loan->created_at->format('M d, Y H:i') }}
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Column: Loan Details -->
    <div class="col-md-8">
        <!-- Basic Information Card -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Basic Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Member:</th>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($loan->member->profile_picture)
                                        <img src="{{ asset('storage/' . $loan->member->profile_picture) }}"
                                             class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <strong>{{ $loan->member->full_name }}</strong>
                                            <div class="text-muted small">{{ $loan->member->member_number }}</div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th>Branch:</th>
                                <td>{{ $loan->branch->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Loan Product:</th>
                                <td>{{ $loan->loanProduct->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Loan Type:</th>
                                <td>{{ $loan->type_label }}</td>
                            </tr>
                            <tr>
                                <th>Application Date:</th>
                                <td>{{ $loan->application_date->format('M d, Y') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="40%">Principal Amount:</th>
                                <td><strong>{{ number_format($loan->principal_amount) }} UGX</strong></td>
                            </tr>
                            <tr>
                                <th>Interest Rate:</th>
                                <td>{{ $loan->interest_rate }}%</td>
                            </tr>
                            <tr>
                                <th>Term:</th>
                                <td>{{ $loan->term_months }} months</td>
                            </tr>
                            <tr>
                                <th>Monthly Installment:</th>
                                <td>{{ number_format($loan->monthly_installment) }} UGX</td>
                            </tr>
                            <tr>
                                <th>Total Amount:</th>
                                <td><strong>{{ number_format($loan->total_amount) }} UGX</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Status Card -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-line me-2"></i>Financial Status
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="mb-3">
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success" role="progressbar"
                                     style="width: {{ $loanStats['total_paid_percentage'] }}%">
                                    {{ round($loanStats['total_paid_percentage'], 1) }}%
                                </div>
                            </div>
                            <small class="text-muted">Repayment Progress</small>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-6">
                                <div class="border rounded p-3 mb-3">
                                    <small class="text-muted">Amount Paid</small>
                                    <h4 class="mb-0">{{ number_format($loan->amount_paid) }}</h4>
                                    <small class="text-muted">UGX</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded p-3 mb-3">
                                    <small class="text-muted">Outstanding Balance</small>
                                    <h4 class="mb-0">{{ number_format($loan->balance) }}</h4>
                                    <small class="text-muted">UGX</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded p-3">
                                    <small class="text-muted">Forced Savings</small>
                                    <h4 class="mb-0">{{ number_format($loanStats['total_forced_savings']) }}</h4>
                                    <small class="text-muted">UGX</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="border rounded p-3">
                                    <small class="text-muted">Penalties</small>
                                    <h4 class="mb-0">{{ number_format($loanStats['total_penalty']) }}</h4>
                                    <small class="text-muted">UGX</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($loan->status === 'active' && $loan->next_payment_date)
                <div class="alert alert-warning mt-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong><i class="fas fa-calendar-alt me-1"></i> Next Payment Due:</strong>
                            {{ $loan->next_payment_date->format('M d, Y') }}
                            @if($loanStats['next_payment_due_days'] < 0)
                            <span class="badge bg-danger ms-2">{{ abs($loanStats['next_payment_due_days']) }} days overdue</span>
                            @elseif($loanStats['next_payment_due_days'] <= 7)
                            <span class="badge bg-warning ms-2">{{ $loanStats['next_payment_due_days'] }} days remaining</span>
                            @else
                            <span class="badge bg-success ms-2">{{ $loanStats['next_payment_due_days'] }} days remaining</span>
                            @endif
                        </div>
                        <div>
                            <strong>Amount Due:</strong> {{ number_format($loan->monthly_installment) }} UGX
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Timeline Card -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>Timeline & Approval Logs
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @foreach($loan->approvalLogs as $log)
                    <div class="timeline-item">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-1">{{ $log->action_label }}</h6>
                                <small class="text-muted">{{ $log->created_at->format('M d, Y H:i') }}</small>
                            </div>
                            <p class="mb-1">{{ $log->notes }}</p>
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>{{ $log->user->full_name ?? 'System' }}
                                <span class="ms-2"><i class="fas fa-layer-group me-1"></i>{{ ucfirst($log->approval_level) }} Level</span>
                            </small>
                        </div>
                    </div>
                    @endforeach

                    @if($loan->approvalLogs->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-history fa-2x text-muted mb-3"></i>
                        <p class="text-muted">No approval logs found</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Actions & Details -->
    <div class="col-md-4">
        <!-- Quick Actions Card -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('head-office.loans.repayments', $loan->id) }}" class="btn btn-outline-primary">
                        <i class="fas fa-receipt me-2"></i>View Repayments
                    </a>
                    <a href="{{ route('head-office.loans.guarantors', $loan->id) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-users me-2"></i>View Guarantors
                    </a>
                    <a href="{{ route('head-office.loans.collaterals', $loan->id) }}" class="btn btn-outline-info">
                        <i class="fas fa-shield-alt me-2"></i>View Collaterals
                    </a>
                    <a href="{{ route('head-office.loans.savings-buffer', $loan->id) }}" class="btn btn-outline-success">
                        <i class="fas fa-piggy-bank me-2"></i>Savings Buffer
                    </a>
                    <button class="btn btn-outline-warning" onclick="generateStatement()">
                        <i class="fas fa-file-pdf me-2"></i>Generate Statement
                    </button>
                </div>
            </div>
        </div>

        <!-- Loan Details Card -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calendar-alt me-2"></i>Loan Schedule
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th>Application Date:</th>
                        <td>{{ $loan->application_date->format('M d, Y') }}</td>
                    </tr>
                    @if($loan->approval_date)
                    <tr>
                        <th>Approval Date:</th>
                        <td>{{ $loan->approval_date->format('M d, Y') }}</td>
                    </tr>
                    @endif
                    @if($loan->disbursement_date)
                    <tr>
                        <th>Disbursement Date:</th>
                        <td>{{ $loan->disbursement_date->format('M d, Y') }}</td>
                    </tr>
                    @endif
                    @if($loan->grace_period_days)
                    <tr>
                        <th>Grace Period:</th>
                        <td>{{ $loan->grace_period_days }} days</td>
                    </tr>
                    @endif
                    @if($loan->first_payment_date)
                    <tr>
                        <th>First Payment:</th>
                        <td>{{ $loan->first_payment_date->format('M d, Y') }}</td>
                    </tr>
                    @endif
                    @if($loan->next_payment_date)
                    <tr>
                        <th>Next Payment:</th>
                        <td>{{ $loan->next_payment_date->format('M d, Y') }}</td>
                    </tr>
                    @endif
                    @if($loan->maturity_date)
                    <tr>
                        <th>Maturity Date:</th>
                        <td>{{ $loan->maturity_date->format('M d, Y') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        <!-- Approval Details Card -->
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-check me-2"></i>Approval Details
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    @if($loan->reviewedBy)
                    <tr>
                        <th>Reviewed By:</th>
                        <td>{{ $loan->reviewedBy->full_name }}</td>
                    </tr>
                    @endif
                    @if($loan->approvedBy)
                    <tr>
                        <th>Approved By:</th>
                        <td>{{ $loan->approvedBy->full_name }}</td>
                    </tr>
                    @endif
                    @if($loan->disbursedBy)
                    <tr>
                        <th>Disbursed By:</th>
                        <td>{{ $loan->disbursedBy->full_name }}</td>
                    </tr>
                    @endif
                    @if($loan->branchManager)
                    <tr>
                        <th>Branch Manager:</th>
                        <td>{{ $loan->branchManager->full_name }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th>Approval Level:</th>
                        <td>
                            <span class="badge bg-{{ $loan->approval_level_needed === 'head_office' ? 'dark' : 'primary' }}">
                                {{ ucfirst($loan->approval_level_needed) }}
                            </span>
                        </td>
                    </tr>
                </table>

                @if($loan->approval_notes)
                <div class="mt-3">
                    <strong>Approval Notes:</strong>
                    <p class="text-muted mb-0">{{ $loan->approval_notes }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Forced Savings Calculator -->
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calculator me-2"></i>Forced Savings Calculator
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <h4>{{ number_format($loan->monthly_installment * ($loanSettings->forced_savings_percentage / 100), 2) }} UGX</h4>
                    <p class="text-muted mb-2">Monthly forced savings ({{ $loanSettings->forced_savings_percentage }}% of installment)</p>
                    <hr>
                    <h5>{{ number_format($loan->total_forced_savings, 2) }} UGX</h5>
                    <p class="text-muted mb-0">Total forced savings accumulated</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approve Loan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('head-office.loans.approve', $loan->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="approved_amount" class="form-label">Approved Amount (UGX)</label>
                        <input type="number" class="form-control" id="approved_amount" name="approved_amount"
                               value="{{ $loan->principal_amount }}" min="1000" max="{{ $loan->principal_amount }}" required>
                        <div class="form-text">You can reduce the approved amount if needed.</div>
                    </div>
                    <div class="mb-3">
                        <label for="approval_notes" class="form-label">Approval Notes (Optional)</label>
                        <textarea class="form-control" id="approval_notes" name="approval_notes" rows="3"></textarea>
                    </div>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        This loan requires Head Office approval because the amount exceeds the branch manager's limit.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Approve Loan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Loan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('head-office.loans.reject', $loan->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Rejection Reason</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" required></textarea>
                        <div class="form-text">Please provide a clear reason for rejecting this loan.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Loan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Request Info Modal -->
<div class="modal fade" id="requestInfoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Request More Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('head-office.loans.request-info', $loan->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="information_request" class="form-label">Information Request</label>
                        <textarea class="form-control" id="information_request" name="information_request" rows="4" required></textarea>
                        <div class="form-text">Specify what additional information you need from the branch.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info">Send Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Disburse Modal -->
<div class="modal fade" id="disburseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Disburse Loan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('head-office.loans.disburse', $loan->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="disbursement_date" class="form-label">Disbursement Date</label>
                        <input type="date" class="form-control" id="disbursement_date" name="disbursement_date"
                               value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="grace_period_days" class="form-label">Grace Period (Days)</label>
                        <input type="number" class="form-control" id="grace_period_days" name="grace_period_days"
                               value="{{ $loanSettings->grace_period_days }}" min="0" max="30" required>
                        <div class="form-text">Number of days before first payment is due.</div>
                    </div>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Amount to disburse:</strong> {{ number_format($loan->principal_amount) }} UGX<br>
                        <strong>First payment will be due:</strong> <span id="firstPaymentDate"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Disburse Loan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}
.timeline-item {
    position: relative;
    padding-bottom: 20px;
}
.timeline-marker {
    position: absolute;
    left: -30px;
    top: 0;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background-color: #6c757d;
}
.timeline-content {
    padding-left: 10px;
}
</style>
@endpush

@push('scripts')
<script>
    // Calculate first payment date for disbursement modal
    function calculateFirstPaymentDate() {
        const disbursementDate = document.getElementById('disbursement_date').value;
        const gracePeriodDays = parseInt(document.getElementById('grace_period_days').value);

        if (disbursementDate && gracePeriodDays >= 0) {
            const disbursement = new Date(disbursementDate);
            const firstPaymentDate = new Date(disbursement);
            firstPaymentDate.setDate(firstPaymentDate.getDate() + gracePeriodDays + 1);

            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('firstPaymentDate').textContent = firstPaymentDate.toLocaleDateString('en-US', options);
        }
    }

    document.getElementById('disbursement_date').addEventListener('change', calculateFirstPaymentDate);
    document.getElementById('grace_period_days').addEventListener('input', calculateFirstPaymentDate);

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', calculateFirstPaymentDate);

    // Generate statement function
    function generateStatement() {
        fetch("{{ route('head-office.loans.statement', $loan->id) }}")
            .then(response => response.json())
            .then(data => {
                // Here you can implement PDF generation or display the statement
                alert('Statement generation to be implemented. Data ready for PDF generation.');
                console.log(data);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error generating statement');
            });
    }
</script>
@endpush
