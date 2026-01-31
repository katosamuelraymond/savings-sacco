@extends('layouts.app')

@section('title', 'Approved Loans')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item active" aria-current="page">Approved Loans</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title mb-0">
                    <i class="fas fa-check-circle me-2"></i>Approved Loans
                </h1>
                <p class="text-muted mb-0">Loans approved and awaiting disbursement</p>
            </div>
            <div class="btn-group">
                <a href="{{ route('head-office.loans.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-1"></i> Back to All Loans
                </a>
                <button type="button" class="btn btn-light dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                    <span class="visually-hidden">Toggle Dropdown</span>
                </button>
                <ul class="dropdown-menu">
                    <li><h6 class="dropdown-header">Export Options</h6></li>
                    <li><a class="dropdown-item" href="#" onclick="exportApprovedLoans('csv')"><i class="fas fa-file-csv me-2"></i> Export as CSV</a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportApprovedLoans('excel')"><i class="fas fa-file-excel me-2"></i> Export as Excel</a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportApprovedLoans('pdf')"><i class="fas fa-file-pdf me-2"></i> Export as PDF</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('head-office.loans.disbursed') }}"><i class="fas fa-money-check-alt me-2"></i> View Disbursed Loans</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Approved</h6>
                <h3 class="card-title mb-0">{{ $loans->total() }}</h3>
                <small class="text-muted">Loans</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Amount</h6>
                <h3 class="card-title mb-0">{{ number_format($loans->sum('principal_amount')) }}</h3>
                <small class="text-muted">UGX</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Average Loan</h6>
                <h3 class="card-title mb-0">{{ $loans->count() > 0 ? number_format($loans->avg('principal_amount')) : 0 }}</h3>
                <small class="text-muted">UGX</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Avg Days Approved</h6>
                <h3 class="card-title mb-0">{{ $loans->count() > 0 ? round($loans->avg(function($loan) { return now()->diffInDays($loan->approval_date); })) : 0 }}</h3>
                <small class="text-muted">Days</small>
            </div>
        </div>
    </div>
</div>

<!-- Performance Metrics -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-line me-2"></i>Approval Performance
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted mb-2">Avg Approval Time</h6>
                            <h4 class="mb-0">{{ $stats['avg_approval_hours'] ?? 0 }} hours</h4>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted mb-2">Pending Disbursement</h6>
                            <h4 class="mb-0">{{ $stats['pending_disbursement'] ?? 0 }}</h4>
                            <small class="text-muted">{{ $stats['pending_disbursement_percentage'] ?? 0 }}% of approved</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted mb-2">Avg Disbursement Delay</h6>
                            <h4 class="mb-0">{{ $stats['avg_disbursement_delay'] ?? 0 }} days</h4>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted mb-2">Cancellation Rate</h6>
                            <h4 class="mb-0">{{ $stats['cancellation_rate'] ?? 0 }}%</h4>
                            <small class="text-muted">Of approved loans</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                <form method="GET" action="{{ route('head-office.loans.approved') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text"
                                       name="search"
                                       class="form-control"
                                       placeholder="Search loan #, member..."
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
                            <select name="approval_days" class="form-select">
                                <option value="">All Approval Times</option>
                                <option value="0-3" {{ request('approval_days') == '0-3' ? 'selected' : '' }}>Recently Approved (0-3 days)</option>
                                <option value="4-7" {{ request('approval_days') == '4-7' ? 'selected' : '' }}>Approved 4-7 days ago</option>
                                <option value="7+" {{ request('approval_days') == '7+' ? 'selected' : '' }}>Overdue for Disbursement (7+ days)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="loan_type" class="form-select">
                                <option value="">All Loan Types</option>
                                <option value="emergency" {{ request('loan_type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                <option value="education" {{ request('loan_type') == 'education' ? 'selected' : '' }}>Education</option>
                                <option value="business" {{ request('loan_type') == 'business' ? 'selected' : '' }}>Business</option>
                                <option value="development" {{ request('loan_type') == 'development' ? 'selected' : '' }}>Development</option>
                                <option value="agriculture" {{ request('loan_type') == 'agriculture' ? 'selected' : '' }}>Agriculture</option>
                                <option value="personal" {{ request('loan_type') == 'personal' ? 'selected' : '' }}>Personal</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Apply Filters
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="resetFilters()">
                                    <i class="fas fa-redo me-1"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Actions -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAll">
                        <label class="form-check-label" for="selectAll">
                            Select All ({{ $loans->total() }} loans)
                        </label>
                    </div>
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="bulkDisburse()">
                            <i class="fas fa-money-bill-wave me-1"></i> Bulk Disburse
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="sendBulkNotifications()">
                            <i class="fas fa-bell me-1"></i> Send Notifications
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="generateBulkSchedule()">
                            <i class="fas fa-calendar-alt me-1"></i> Generate Schedules
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loans Table -->
<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                @if($loans->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-money-check-alt fa-3x text-muted mb-3"></i>
                    <h4>No approved loans</h4>
                    <p class="text-muted">No loans have been approved yet.</p>
                    <a href="{{ route('head-office.loans.pending') }}" class="btn btn-primary mt-2">
                        <i class="fas fa-clock me-1"></i> View Pending Loans
                    </a>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">
                                    <input type="checkbox" id="selectAllTable">
                                </th>
                                <th>Loan #</th>
                                <th>Member</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Approved By</th>
                                <th>Approval Date</th>
                                <th>Days Since</th>
                                <th>Branch</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($loans as $loan)
                            @php
                                $daysSinceApproval = $loan->approval_date ? now()->diffInDays($loan->approval_date) : 0;
                                $statusColor = '';
                                $statusText = '';

                                if ($daysSinceApproval == 0) {
                                    $statusColor = 'success';
                                    $statusText = 'Today';
                                } elseif ($daysSinceApproval <= 3) {
                                    $statusColor = 'info';
                                    $statusText = $daysSinceApproval . ' day' . ($daysSinceApproval != 1 ? 's' : '');
                                } elseif ($daysSinceApproval <= 7) {
                                    $statusColor = 'warning';
                                    $statusText = $daysSinceApproval . ' days';
                                } else {
                                    $statusColor = 'danger';
                                    $statusText = $daysSinceApproval . ' days';
                                }
                            @endphp
                            <tr>
                                <td>
                                    <input type="checkbox" class="loan-checkbox" value="{{ $loan->id }}" data-loan-number="{{ $loan->loan_number }}">
                                </td>
                                <td>
                                    <strong>{{ $loan->loan_number }}</strong>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs bg-light rounded-circle me-2">
                                            @if($loan->member->profile_picture)
                                            <img src="{{ asset('storage/' . $loan->member->profile_picture) }}"
                                                 class="rounded-circle"
                                                 style="width: 24px; height: 24px; object-fit: cover;">
                                            @else
                                            <span class="avatar-initials">
                                                {{ substr($loan->member->first_name, 0, 1) }}{{ substr($loan->member->last_name, 0, 1) }}
                                            </span>
                                            @endif
                                        </div>
                                        <div>
                                            <div>{{ $loan->member->full_name }}</div>
                                            <div class="text-muted small">
                                                {{ $loan->member->member_number ?? 'N/A' }}
                                                @if($loan->member->phone)
                                                <br>{{ $loan->member->phone }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $loan->loanProduct->name ?? 'N/A' }}</strong>
                                    <div class="text-muted small">
                                        {{ $loan->type_label }}
                                        <br>{{ $loan->interest_rate }}% for {{ $loan->term_months }} months
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ number_format($loan->principal_amount) }} UGX</div>
                                    <div class="text-muted small">
                                        Monthly: {{ number_format($loan->monthly_installment) }}
                                        @if($loan->forced_savings_percentage > 0)
                                        <br>Savings: {{ $loan->forced_savings_percentage }}%
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($loan->approvedBy)
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs bg-light rounded-circle me-2">
                                            @if($loan->approvedBy->profile_picture)
                                            <img src="{{ asset('storage/' . $loan->approvedBy->profile_picture) }}"
                                                 class="rounded-circle"
                                                 style="width: 20px; height: 20px; object-fit: cover;">
                                            @else
                                            <span class="avatar-initials-sm">
                                                {{ substr($loan->approvedBy->first_name, 0, 1) }}{{ substr($loan->approvedBy->last_name, 0, 1) }}
                                            </span>
                                            @endif
                                        </div>
                                        <div>
                                            <div>{{ $loan->approvedBy->full_name }}</div>
                                            <div class="text-muted small">
                                                {{ ucfirst($loan->approvedBy->role) }}
                                                @if($loan->approval_notes)
                                                <br><i class="fas fa-sticky-note text-warning"></i> Has notes
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    <span class="text-muted">System</span>
                                    @endif
                                </td>
                                <td>
                                    @if($loan->approval_date)
                                    {{ $loan->approval_date->format('M d, Y') }}
                                    <div class="text-muted small">{{ $loan->approval_date->format('h:i A') }}</div>
                                    <div class="text-muted small">{{ $loan->approval_date->diffForHumans() }}</div>
                                    @else
                                    <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $statusColor }}">
                                        {{ $statusText }}
                                    </span>
                                    @if($daysSinceApproval > 3 && $daysSinceApproval <= 7)
                                    <div class="text-warning small mt-1">
                                        <i class="fas fa-clock me-1"></i> Ready for disbursement
                                    </div>
                                    @elseif($daysSinceApproval > 7)
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-triangle me-1"></i> Overdue for disbursement
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $loan->branch->name ?? 'N/A' }}</strong>
                                    <div class="text-muted small">
                                        {{ $loan->branch->branch_code ?? '' }}
                                        @if($loan->branch->manager)
                                        <br>Manager: {{ $loan->branch->manager->first_name }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('head-office.loans.show', $loan->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('head-office.loans.show', $loan->id) }}#disburse"
                                           class="btn btn-sm btn-outline-success"
                                           title="Disburse Loan">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </a>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('head-office.loans.repayments', $loan->id) }}">
                                                        <i class="fas fa-history me-2"></i> View Repayments
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('head-office.loans.guarantors', $loan->id) }}">
                                                        <i class="fas fa-users me-2"></i> View Guarantors
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="#" onclick="sendNotification({{ $loan->id }})">
                                                        <i class="fas fa-bell me-2"></i> Send Reminder
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#" onclick="generateSchedule({{ $loan->id }})">
                                                        <i class="fas fa-calendar-alt me-2"></i> Generate Schedule
                                                    </a>
                                                </li>
                                                @if($loan->approval_level_needed === 'head_office')
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#" onclick="cancelApproval({{ $loan->id }})">
                                                        <i class="fas fa-times-circle me-2"></i> Cancel Approval
                                                    </a>
                                                </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $loans->firstItem() }} to {{ $loans->lastItem() }} of {{ $loans->total() }} approved loans
                    </div>
                    <div>
                        {{ $loans->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Disbursement Guidelines -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-gavel me-2"></i>Disbursement Guidelines
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-check-circle text-success me-2"></i>Proceed with Disbursement if:</h6>
                        <ul class="text-muted">
                            <li>All loan documentation is complete and verified</li>
                            <li>Member has signed loan agreement</li>
                            <li>All guarantors have signed and been verified</li>
                            <li>Collateral has been properly documented (if applicable)</li>
                            <li>Member has been notified of disbursement terms</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-times-circle text-danger me-2"></i>Hold Disbursement if:</h6>
                        <ul class="text-muted">
                            <li>Member's financial situation has changed</li>
                            <li>Incomplete documentation</li>
                            <li>Guarantors have withdrawn or cannot be verified</li>
                            <li>Member has existing overdue payments on other loans</li>
                            <li>Suspicious activity detected</li>
                        </ul>
                    </div>
                </div>

                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Note:</strong> Loans approved for more than 7 days should be prioritized for disbursement.
                    Delayed disbursements may lead to member dissatisfaction and increased cancellation rates.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Select All Checkboxes
    document.addEventListener('DOMContentLoaded', function() {
        // Main select all
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.loan-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            document.getElementById('selectAllTable').checked = this.checked;
            updateSelectedCount();
        });

        // Table header select all
        document.getElementById('selectAllTable').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.loan-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            document.getElementById('selectAll').checked = this.checked;
            updateSelectedCount();
        });

        // Individual checkbox changes
        document.querySelectorAll('.loan-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectedCount);
        });

        // Auto-submit filters
        document.querySelectorAll('select[name="branch_id"], select[name="approval_days"], select[name="loan_type"]').forEach(select => {
            select.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });
    });

    function updateSelectedCount() {
        const selectedCount = document.querySelectorAll('.loan-checkbox:checked').length;
        const selectAllCheckbox = document.getElementById('selectAll');
        const selectAllTableCheckbox = document.getElementById('selectAllTable');

        if (selectedCount === 0) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = false;
            selectAllTableCheckbox.checked = false;
            selectAllTableCheckbox.indeterminate = false;
        } else {
            const totalCheckboxes = document.querySelectorAll('.loan-checkbox').length;
            if (selectedCount === totalCheckboxes) {
                selectAllCheckbox.checked = true;
                selectAllCheckbox.indeterminate = false;
                selectAllTableCheckbox.checked = true;
                selectAllTableCheckbox.indeterminate = false;
            } else {
                selectAllCheckbox.checked = false;
                selectAllCheckbox.indeterminate = true;
                selectAllTableCheckbox.checked = false;
                selectAllTableCheckbox.indeterminate = true;
            }
        }

        // Update label
        const label = document.querySelector('label[for="selectAll"]');
        if (label) {
            label.textContent = `Selected ${selectedCount} of ${document.querySelectorAll('.loan-checkbox').length} loans`;
        }
    }

    function resetFilters() {
        const form = document.getElementById('filterForm');
        form.reset();
        form.submit();
    }

    function bulkDisburse() {
        const selectedLoans = Array.from(document.querySelectorAll('.loan-checkbox:checked'))
            .map(checkbox => checkbox.value);

        if (selectedLoans.length === 0) {
            alert('Please select at least one loan to disburse.');
            return;
        }

        const loanNumbers = Array.from(document.querySelectorAll('.loan-checkbox:checked'))
            .map(checkbox => checkbox.dataset.loanNumber)
            .join(', ');

        if (confirm(`Disburse ${selectedLoans.length} selected loan(s)?\n\nLoans: ${loanNumbers}`)) {
            // Show loading
            const button = event.target;
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Processing...';
            button.disabled = true;

            // Simulate API call
            setTimeout(() => {
                fetch("{{ route('head-office.loans.bulk-disburse') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ loan_ids: selectedLoans })
                })
                .then(response => response.json())
                .then(data => {
                    button.innerHTML = originalText;
                    button.disabled = false;

                    if (data.success) {
                        alert(`Successfully disbursed ${selectedLoans.length} loan(s)!`);
                        location.reload();
                    } else {
                        alert(data.message || 'Error processing bulk disbursement.');
                    }
                })
                .catch(error => {
                    button.innerHTML = originalText;
                    button.disabled = false;
                    alert('Error processing request. Please try again.');
                    console.error('Error:', error);
                });
            }, 1000);
        }
    }

    function sendBulkNotifications() {
        const selectedLoans = document.querySelectorAll('.loan-checkbox:checked');

        if (selectedLoans.length === 0) {
            alert('Please select at least one loan to notify.');
            return;
        }

        alert(`Sending notifications for ${selectedLoans.length} selected loan(s).\n\nThis feature would send SMS/email notifications to members about their approved loan status.`);
    }

    function generateBulkSchedule() {
        const selectedLoans = document.querySelectorAll('.loan-checkbox:checked');

        if (selectedLoans.length === 0) {
            alert('Please select at least one loan to generate schedules.');
            return;
        }

        alert(`Generating repayment schedules for ${selectedLoans.length} selected loan(s).\n\nThis would create PDF repayment schedules for each selected loan.`);
    }

    function sendNotification(loanId) {
        if (confirm('Send reminder notification to member about approved loan?')) {
            // Simulate notification
            alert('Notification sent successfully!');
        }
    }

    function generateSchedule(loanId) {
        alert('Generating repayment schedule PDF...\n\nThis would open/download a PDF repayment schedule for the loan.');
    }

    function cancelApproval(loanId) {
        if (confirm('Are you sure you want to cancel this loan approval?\n\nThis action cannot be undone and will notify the member.')) {
            // Simulate cancellation
            alert('Loan approval cancellation request sent for review.');
        }
    }

   function exportApprovedLoans(format) {
    const params = new URLSearchParams(window.location.search);
    params.append('format', format);

    // Show loading state
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Exporting...';
    button.disabled = true;

    // Use the correct route
    setTimeout(() => {
        window.location.href = `{{ route('head-office.loans.export-approved') }}?${params.toString()}`;

        // Restore button after a delay (in case export fails)
        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;
        }, 3000);
    }, 500);
}
</script>
@endpush

@push('styles')
<style>
    .avatar-initials {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: bold;
        background-color: #6c757d;
        color: white;
        border-radius: 50%;
    }

    .avatar-initials-sm {
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 9px;
        font-weight: bold;
        background-color: #6c757d;
        color: white;
        border-radius: 50%;
    }

    .card-custom {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        transition: box-shadow 0.3s ease;
    }

    .card-custom:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .page-title {
        color: #2c3e50;
        font-weight: 600;
    }

    .badge {
        font-size: 0.75em;
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
</style>
@endpush
