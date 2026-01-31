<!-- resources/views/loans/active.blade.php -->
@extends('layouts.app')

@section('title', 'Active Loans')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item active" aria-current="page">Active Loans</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-spinner me-2"></i>Active Loans
            </h1>
            <div>
                <a href="{{ route('head-office.loans.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to All Loans
                </a>
            </div>
        </div>
        <p class="text-muted mb-0">Currently active loans with repayment schedules</p>
    </div>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Active</h6>
                <h3 class="card-title mb-0">{{ $activeLoans->total() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Outstanding</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['total_outstanding']) }}</h3>
                <small class="text-muted">UGX</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Due This Month</h6>
                <h3 class="card-title mb-0">{{ $stats['due_this_month'] }}</h3>
                <small class="text-muted">Loans</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">At Risk (>30 days)</h6>
                <h3 class="card-title mb-0">{{ $stats['at_risk'] }}</h3>
                <small class="text-muted">Loans</small>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                <form method="GET" action="{{ route('head-office.loans.active') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text"
                                       name="search"
                                       class="form-control"
                                       placeholder="Search loans..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="branch_id" class="form-select">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="performance" class="form-select">
                                <option value="">All Performance</option>
                                <option value="good" {{ request('performance') == 'good' ? 'selected' : '' }}>Good (0-30 days)</option>
                                <option value="watch" {{ request('performance') == 'watch' ? 'selected' : '' }}>Watch (31-60 days)</option>
                                <option value="risk" {{ request('performance') == 'risk' ? 'selected' : '' }}>Risk (61-90 days)</option>
                                <option value="critical" {{ request('performance') == 'critical' ? 'selected' : '' }}>Critical (>90 days)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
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

<!-- Active Loans Table -->
<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                @if($activeLoans->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h4>No active loans</h4>
                    <p class="text-muted">No loans are currently in active status.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Loan #</th>
                                <th>Member</th>
                                <th>Original</th>
                                <th>Balance</th>
                                <th>Progress</th>
                                <th>Next Payment</th>
                                <th>Days Overdue</th>
                                <th>Performance</th>
                                <th>Branch</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activeLoans as $loan)
                            @php
                                $performance = '';
                                $performanceClass = '';
                                if ($loan->days_overdue <= 0) {
                                    $performance = 'Good';
                                    $performanceClass = 'success';
                                } elseif ($loan->days_overdue <= 30) {
                                    $performance = 'Watch';
                                    $performanceClass = 'warning';
                                } elseif ($loan->days_overdue <= 60) {
                                    $performance = 'Risk';
                                    $performanceClass = 'danger';
                                } else {
                                    $performance = 'Critical';
                                    $performanceClass = 'dark';
                                }
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $loan->loan_number }}</strong>
                                    <div class="text-muted small">{{ $loan->loanProduct->name ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <div>{{ $loan->member->full_name }}</div>
                                    <div class="text-muted small">{{ $loan->member->phone ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ number_format($loan->principal_amount) }}</div>
                                    <div class="text-muted small">{{ $loan->term_months }} months</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-primary">{{ number_format($loan->balance) }}</div>
                                    <div class="text-muted small">{{ $loan->installments_paid }}/{{ $loan->term_months }} paid</div>
                                </td>
                                <td>
                                    <div class="progress" style="height: 10px;">
                                        @php
                                            $progress = $loan->principal_amount > 0 ?
                                                (($loan->principal_amount - $loan->balance) / $loan->principal_amount) * 100 : 0;
                                        @endphp
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progress }}%"></div>
                                    </div>
                                    <small class="text-muted">{{ round($progress, 1) }}% repaid</small>
                                </td>
                                <td>
                                    @if($loan->next_payment_date)
                                    {{ $loan->next_payment_date->format('M d, Y') }}
                                    <div class="text-muted small">{{ number_format($loan->monthly_installment) }}</div>
                                    @else
                                    <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($loan->days_overdue > 0)
                                    <span class="badge bg-danger">{{ $loan->days_overdue }} days</span>
                                    @else
                                    <span class="badge bg-success">On track</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $performanceClass }}">
                                        {{ $performance }}
                                    </span>
                                </td>
                                <td>
                                    {{ $loan->branch->name ?? 'N/A' }}
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('head-office.loans.show', $loan->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('head-office.loans.repayments', $loan->id) }}"
                                           class="btn btn-sm btn-outline-info"
                                           title="Repayments">
                                            <i class="fas fa-history"></i>
                                        </a>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#loanActionsModal{{ $loan->id }}"
                                                title="Actions">
                                            <i class="fas fa-cog"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $activeLoans->firstItem() }} to {{ $activeLoans->lastItem() }} of {{ $activeLoans->total() }} active loans
                    </div>
                    <div>
                        {{ $activeLoans->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Performance Summary -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Portfolio Performance
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-success mb-1">{{ $stats['performing_loans'] }}</h4>
                            <small class="text-muted">Performing (0-30 days)</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-warning mb-1">{{ $stats['watch_loans'] }}</h4>
                            <small class="text-muted">Watch List (31-60 days)</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-danger mb-1">{{ $stats['risk_loans'] }}</h4>
                            <small class="text-muted">At Risk (61-90 days)</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-dark mb-1">{{ $stats['critical_loans'] }}</h4>
                            <small class="text-muted">Critical (>90 days)</small>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Performance Metrics:</strong>
                    Total Portfolio Value: {{ number_format($stats['total_portfolio_value']) }} UGX |
                    Collection Efficiency: {{ $stats['collection_efficiency'] }}% |
                    PAR > 30 Days: {{ $stats['par_30'] }}%
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modals for Loan Actions -->
@foreach($activeLoans as $loan)
<div class="modal fade" id="loanActionsModal{{ $loan->id }}" tabindex="-1" aria-labelledby="loanActionsModalLabel{{ $loan->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="loanActionsModalLabel{{ $loan->id }}">
                    <i class="fas fa-cog me-2"></i>Loan Actions - {{ $loan->loan_number }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Member:</strong> {{ $loan->member->full_name }}<br>
                            <strong>Balance:</strong> {{ number_format($loan->balance) }} UGX
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('head-office.loans.show', $loan->id) }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-eye me-2"></i> View Details
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('head-office.loans.repayments', $loan->id) }}" class="btn btn-outline-info w-100 mb-2">
                            <i class="fas fa-history me-2"></i> Repayments
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('head-office.loans.create-repayment', $loan->id) }}" class="btn btn-outline-success w-100 mb-2">
                            <i class="fas fa-money-bill-wave me-2"></i> Record Payment
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-outline-warning w-100 mb-2" data-bs-toggle="modal" data-bs-target="#sendNotificationModal{{ $loan->id }}">
                            <i class="fas fa-bell me-2"></i> Send Reminder
                        </button>
                    </div>

                    <!-- Advanced Actions -->
                    @if($loan->days_overdue > 30)
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('head-office.loans.guarantors', $loan->id) }}" class="btn btn-outline-danger w-100 mb-2">
                            <i class="fas fa-user-friends me-2"></i> Contact Guarantors
                        </a>
                    </div>
                    @endif

                    @if($loan->penalty_amount > 0)
                    <div class="col-md-6 mb-3">
                        <button type="button" class="btn btn-outline-secondary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#waiverModal{{ $loan->id }}">
                            <i class="fas fa-percentage me-2"></i> Waive Penalty
                        </button>
                    </div>
                    @endif

                    @if($loan->total_forced_savings > 0)
                    <div class="col-md-6 mb-3">
                        <a href="{{ route('head-office.loans.savings-buffer', $loan->id) }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-piggy-bank me-2"></i> Savings Buffer
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Send Notification Modal -->
<div class="modal fade" id="sendNotificationModal{{ $loan->id }}" tabindex="-1" aria-labelledby="sendNotificationModalLabel{{ $loan->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sendNotificationModalLabel{{ $loan->id }}">
                    <i class="fas fa-bell me-2"></i>Send Reminder - {{ $loan->loan_number }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('head-office.loans.send-notification', $loan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Notification Type</label>
                        <select name="notification_type" class="form-select" required>
                            <option value="reminder">Payment Reminder</option>
                            <option value="overdue">Overdue Notice</option>
                            <option value="custom">Custom Message</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="3" required>Dear {{ $loan->member->first_name }}, your next payment of {{ number_format($loan->monthly_installment) }} UGX is due on {{ $loan->next_payment_date?->format('M d, Y') ?? 'soon' }}. Loan #{{ $loan->loan_number }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send Notification</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Waiver Modal -->
<div class="modal fade" id="waiverModal{{ $loan->id }}" tabindex="-1" aria-labelledby="waiverModalLabel{{ $loan->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="waiverModalLabel{{ $loan->id }}">
                    <i class="fas fa-percentage me-2"></i>Waive Penalty - {{ $loan->loan_number }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('head-office.loans.penalty-waivers.store') }}" method="POST">
                @csrf
                <input type="hidden" name="loan_id" value="{{ $loan->id }}">
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Current Penalty: <strong>{{ number_format($loan->penalty_amount) }} UGX</strong>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Waiver Type</label>
                        <select name="waiver_type" class="form-select" required>
                            <option value="full">Full Waiver</option>
                            <option value="partial">Partial Waiver</option>
                            <option value="percentage">Percentage Waiver</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Amount to Waive</label>
                        <input type="number" name="waived_amount" class="form-control" min="0" max="{{ $loan->penalty_amount }}" step="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="Reason for penalty waiver..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Waiver</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection

@push('scripts')
<script>
    // Auto-submit filter form on change
    document.addEventListener('DOMContentLoaded', function() {
        const branchSelect = document.querySelector('select[name="branch_id"]');
        const performanceSelect = document.querySelector('select[name="performance"]');

        if (branchSelect) {
            branchSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }

        if (performanceSelect) {
            performanceSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
    });
</script>
@endpush
