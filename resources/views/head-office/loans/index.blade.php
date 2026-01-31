@extends('layouts.app')

@section('title', 'Loans Management')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Loans</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-hand-holding-usd me-2"></i>Loans Management
            </h1>
            <div class="btn-group">
                <a href="{{ route('head-office.loans.pending') }}" class="btn btn-primary">
                    <i class="fas fa-clock me-1"></i> Pending
                    <span class="badge bg-light text-dark ms-1">
                        {{ \App\Models\Loan::whereIn('status', ['submitted', 'under_review'])->count() }}
                    </span>
                </a>
                <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="{{ route('head-office.loans.approved') }}">
                            <i class="fas fa-check-circle me-2"></i> Approved Loans
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('head-office.loans.disbursed') }}">
                            <i class="fas fa-money-check-alt me-2"></i> Disbursed Loans
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('head-office.loans.active') }}">
                            <i class="fas fa-spinner me-2"></i> Active Loans
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('head-office.loans.defaulted') }}">
                            <i class="fas fa-exclamation-triangle me-2"></i> Defaulted Loans
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('head-office.loans.calculator') }}">
                            <i class="fas fa-calculator me-2"></i> Loan Calculator
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <p class="text-muted mb-0">Manage all SACCO loans and applications</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Loans</h6>
                <h3 class="card-title mb-0">{{ \App\Models\Loan::count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Active Loans</h6>
                <h3 class="card-title mb-0">{{ \App\Models\Loan::where('status', 'active')->count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Pending Approval</h6>
                <h3 class="card-title mb-0">{{ \App\Models\Loan::whereIn('status', ['submitted', 'under_review'])->count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Disbursed</h6>
                <h3 class="card-title mb-0">{{ number_format(\App\Models\Loan::where('status', '!=', 'rejected')->sum('principal_amount')) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                <form method="GET" action="{{ route('head-office.loans.index') }}">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text"
                                       name="search"
                                       class="form-control"
                                       placeholder="Search by loan number, member name, phone..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                                <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                                <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>Under Review</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="disbursed" {{ request('status') == 'disbursed' ? 'selected' : '' }}>Disbursed</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="defaulted" {{ request('status') == 'defaulted' ? 'selected' : '' }}>Defaulted</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="branch_id" class="form-select">
                                <option value="all" {{ request('branch_id') == 'all' ? 'selected' : '' }}>All Branches</option>
                                @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="loan_type" class="form-select">
                                <option value="all" {{ request('loan_type') == 'all' ? 'selected' : '' }}>All Types</option>
                                <option value="emergency" {{ request('loan_type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                <option value="education" {{ request('loan_type') == 'education' ? 'selected' : '' }}>Education</option>
                                <option value="business" {{ request('loan_type') == 'business' ? 'selected' : '' }}>Business</option>
                                <option value="development" {{ request('loan_type') == 'development' ? 'selected' : '' }}>Development</option>
                                <option value="agriculture" {{ request('loan_type') == 'agriculture' ? 'selected' : '' }}>Agriculture</option>
                                <option value="personal" {{ request('loan_type') == 'personal' ? 'selected' : '' }}>Personal</option>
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

<!-- Loans Table -->
<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                @if($loans->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-hand-holding-usd fa-3x text-muted mb-3"></i>
                    <h4>No loans found</h4>
                    <p class="text-muted">No loans match your search criteria.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Loan #</th>
                                <th>Member</th>
                                <th>Amount</th>
                                <th>Type</th>
                                <th>Term</th>
                                <th>Status</th>
                                <th>Branch</th>
                                <th>Applied</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($loans as $loan)
                            <tr>
                                <td>
                                    <strong>{{ $loan->loan_number }}</strong>
                                    <div class="text-muted small">{{ $loan->loanProduct->name ?? 'N/A' }}</div>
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
                                            <div class="text-muted small">{{ $loan->member->member_number ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ number_format($loan->principal_amount) }}</div>
                                    <div class="text-muted small">{{ $loan->interest_rate }}% interest</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $loan->type_label }}
                                    </span>
                                </td>
                                <td>
                                    {{ $loan->term_months }} months
                                    <div class="text-muted small">{{ number_format($loan->monthly_installment) }}/month</div>
                                </td>
                                <td>
                                    {!! $loan->status_badge !!}
                                    @if($loan->next_payment_date && $loan->status == 'active')
                                    <div class="text-muted small">
                                        Next: {{ $loan->next_payment_date->format('M d') }}
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    {{ $loan->branch->name ?? 'N/A' }}
                                </td>
                                <td>
                                    {{ $loan->application_date->format('M d, Y') }}
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('head-office.loans.show', $loan->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(in_array($loan->status, ['submitted', 'under_review']))
                                        <a href="{{ route('head-office.loans.show', $loan->id) }}#approve"
                                           class="btn btn-sm btn-outline-success"
                                           title="Approve">
                                            <i class="fas fa-check"></i>
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $loans->firstItem() }} to {{ $loans->lastItem() }} of {{ $loans->total() }} loans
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

<!-- Portfolio Quick Stats -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Portfolio Overview
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted mb-2">Total Portfolio</h6>
                            <h4 class="mb-0">{{ number_format(\App\Models\Loan::where('status', '!=', 'rejected')->sum('principal_amount')) }}</h4>
                            <small class="text-muted">UGX</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted mb-2">Outstanding</h6>
                            <h4 class="mb-0">{{ number_format(\App\Models\Loan::whereIn('status', ['active', 'disbursed'])->sum('balance')) }}</h4>
                            <small class="text-muted">UGX</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted mb-2">PAR > 30 Days</h6>
                            <h4 class="mb-0">{{ \App\Models\Loan::where('days_overdue', '>', 30)->where('status', 'active')->count() }}</h4>
                            <small class="text-muted">Loans</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-center p-3 border rounded">
                            <h6 class="text-muted mb-2">Forced Savings</h6>
                            <h4 class="mb-0">{{ number_format(\App\Models\Loan::sum('total_forced_savings')) }}</h4>
                            <small class="text-muted">UGX Generated</small>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="d-grid gap-2">
                            <a href="{{ route('head-office.loans.portfolio') }}" class="btn btn-outline-primary">
                                <i class="fas fa-chart-pie me-2"></i>View Detailed Portfolio
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-grid gap-2">
                            <a href="{{ route('head-office.loans.penalty-waivers') }}" class="btn btn-outline-info">
                                <i class="fas fa-file-invoice-dollar me-2"></i>Penalty Waivers
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Head Office Specific Features -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-cogs me-2"></i>Head Office Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="text-center">
                            <div class="mb-2">
                                <i class="fas fa-user-check fa-2x text-primary"></i>
                            </div>
                            <h6>Pending Head Office Approval</h6>
                            <h4>{{ \App\Models\Loan::where('approval_level_needed', 'head_office')->whereIn('status', ['submitted', 'under_review', 'pending_head_office'])->count() }}</h4>
                            <a href="{{ route('head-office.loans.pending') }}?approval_level=head_office" class="btn btn-sm btn-primary mt-2">
                                Review Loans
                            </a>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="text-center">
                            <div class="mb-2">
                                <i class="fas fa-file-contract fa-2x text-success"></i>
                            </div>
                            <h6>Head Office Approved</h6>
                            <h4>{{ \App\Models\Loan::where('approval_level_needed', 'head_office')->where('status', 'approved')->count() }}</h4>
                            <a href="{{ route('head-office.loans.approved') }}" class="btn btn-sm btn-success mt-2">
                                View Approved
                            </a>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="text-center">
                            <div class="mb-2">
                                <i class="fas fa-money-check-alt fa-2x text-info"></i>
                            </div>
                            <h6>Penalty Waivers</h6>
                            <h4>{{ \App\Models\PenaltyWaiver::where('approval_level', 'head_office')->count() }}</h4>
                            <a href="{{ route('head-office.loans.penalty-waivers') }}" class="btn btn-sm btn-info mt-2">
                                Manage Waivers
                            </a>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="text-center">
                            <div class="mb-2">
                                <i class="fas fa-history fa-2x text-warning"></i>
                            </div>
                            <h6>Audit Logs</h6>
                            <h4>{{ \App\Models\LoanApprovalLog::where('approval_level', 'head_office')->count() }}</h4>
                            <a href="{{ route('head-office.loans.audit-logs') }}" class="btn btn-sm btn-warning mt-2">
                                View Logs
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loan Settings Card -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-sliders-h me-2"></i>Loan System Settings
                </h5>
            </div>
            <div class="card-body">
                @php
                    $settings = \App\Models\LoanSetting::getSettings();
                @endphp
                <div class="row">
                    <div class="col-md-3">
                        <div class="border rounded p-3 mb-3">
                            <small class="text-muted">Grace Period</small>
                            <h5 class="mb-0">{{ $settings->grace_period_days }} days</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3 mb-3">
                            <small class="text-muted">Forced Savings</small>
                            <h5 class="mb-0">{{ $settings->forced_savings_percentage }}%</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3 mb-3">
                            <small class="text-muted">Branch Manager Limit</small>
                            <h5 class="mb-0">{{ number_format($settings->branch_manager_limit) }}</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3 mb-3">
                            <small class="text-muted">Head Office Limit</small>
                            <h5 class="mb-0">{{ number_format($settings->head_office_limit) }}</h5>
                        </div>
                    </div>
                </div>

                <!-- Update Settings Form (Collapsed) -->
                <div class="mt-3">
                    <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#settingsForm" aria-expanded="false">
                        <i class="fas fa-edit me-1"></i> Update Settings
                    </button>

                    <div class="collapse mt-3" id="settingsForm">
                        <form method="POST" action="{{ route('head-office.loans.update-settings') }}" id="settings-form">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label for="grace_period_days" class="form-label">Grace Period (Days)</label>
                                    <input type="number" class="form-control" id="grace_period_days" name="grace_period_days" value="{{ $settings->grace_period_days }}" min="0" max="30" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="forced_savings_percentage" class="form-label">Forced Savings (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="forced_savings_percentage" name="forced_savings_percentage" value="{{ $settings->forced_savings_percentage }}" min="0" max="20" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="branch_manager_limit" class="form-label">Branch Manager Limit</label>
                                    <input type="number" class="form-control" id="branch_manager_limit" name="branch_manager_limit" value="{{ $settings->branch_manager_limit }}" min="100000" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="head_office_limit" class="form-label">Head Office Limit</label>
                                    <input type="number" class="form-control" id="head_office_limit" name="head_office_limit" value="{{ $settings->head_office_limit }}" min="1000000" required>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary" id="submit-btn">
                                        <i class="fas fa-save me-1"></i> Save Settings
                                    </button>

                                      <!-- Debug info -->
        <div class="mt-2">
            <small class="text-muted">Route: {{ route('head-office.loans.update-settings') }}</small>
        </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Auto-submit form when filters change
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.querySelector('select[name="status"]');
        const branchSelect = document.querySelector('select[name="branch_id"]');
        const loanTypeSelect = document.querySelector('select[name="loan_type"]');

        if (statusSelect) {
            statusSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }

        if (branchSelect) {
            branchSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }

        if (loanTypeSelect) {
            loanTypeSelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
    });
</script>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('settings-form');
        const submitBtn = document.getElementById('submit-btn');

        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form submitted');
                console.log('Form action:', this.action);
                console.log('Form method:', this.method);

                // Log form data
                const formData = new FormData(this);
                for (let [key, value] of formData.entries()) {
                    console.log(key + ': ' + value);
                }

                // Continue with submission
                this.submit();
            });
        }
    });
</script>
@endpush
