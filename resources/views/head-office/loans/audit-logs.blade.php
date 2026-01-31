@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item active" aria-current="page">Audit Logs</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-history me-2"></i>Audit Logs
            </h1>
            <div>
                <a href="{{ route('head-office.loans.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Loans
                </a>
            </div>
        </div>
        <p class="text-muted mb-0">Track all Head Office loan-related activities</p>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                <form method="GET" action="{{ route('head-office.loans.audit-logs') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <input type="number"
                                   name="loan_id"
                                   class="form-control"
                                   placeholder="Loan ID"
                                   value="{{ request('loan_id') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="user_id" class="form-select">
                                <option value="">All Users</option>
                                @foreach(\App\Models\User::whereIn('role', ['head_office_admin', 'head_office_manager'])->get() as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->full_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="action" class="form-select">
                                <option value="">All Actions</option>
                                <option value="approved" {{ request('action') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('action') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="reviewed" {{ request('action') == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                <option value="disbursed" {{ request('action') == 'disbursed' ? 'selected' : '' }}>Disbursed</option>
                                <option value="completed" {{ request('action') == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group">
                                <input type="date"
                                       name="from_date"
                                       class="form-control"
                                       value="{{ request('from_date') }}"
                                       placeholder="From Date">
                                <span class="input-group-text">to</span>
                                <input type="date"
                                       name="to_date"
                                       class="form-control"
                                       value="{{ request('to_date') }}"
                                       placeholder="To Date">
                            </div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Apply Filters
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Logs</h6>
                <h3 class="card-title mb-0">{{ $logs->total() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Approvals</h6>
                <h3 class="card-title mb-0">
                    {{ \App\Models\LoanApprovalLog::where('action', 'approved')->where('approval_level', 'head_office')->count() }}
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Rejections</h6>
                <h3 class="card-title mb-0">
                    {{ \App\Models\LoanApprovalLog::where('action', 'rejected')->where('approval_level', 'head_office')->count() }}
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Disbursements</h6>
                <h3 class="card-title mb-0">
                    {{ \App\Models\LoanApprovalLog::where('action', 'disbursed')->where('approval_level', 'head_office')->count() }}
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Audit Logs Table -->
<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                @if($logs->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <h4>No audit logs found</h4>
                    <p class="text-muted">No logs match your search criteria.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Loan Details</th>
                                <th>Action</th>
                                <th>User</th>
                                <th>Notes</th>
                                <th>Level</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                            <tr>
                                <td>
                                    <div>{{ $log->created_at->format('M d, Y') }}</div>
                                    <div class="text-muted small">{{ $log->created_at->format('H:i:s') }}</div>
                                </td>
                                <td>
                                    @if($log->loan)
                                    <div>
                                        <strong>{{ $log->loan->loan_number }}</strong>
                                    </div>
                                    <div class="text-muted small">
                                        {{ $log->loan->member->full_name ?? 'N/A' }}
                                    </div>
                                    <div class="text-muted small">
                                        {{ number_format($log->loan->principal_amount) }} UGX
                                    </div>
                                    @else
                                    <span class="text-muted">Loan deleted</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $log->action == 'approved' ? 'success' : ($log->action == 'rejected' ? 'danger' : 'info') }}">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                    @if($log->metadata && isset($log->metadata['approved_amount']))
                                    <div class="text-muted small mt-1">
                                        Amount: {{ number_format($log->metadata['approved_amount']) }}
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $log->user->full_name ?? 'System' }}</div>
                                    <div class="text-muted small">
                                        {{ $log->user_role }}
                                    </div>
                                </td>
                                <td>
                                    @if($log->notes)
                                    <div class="text-truncate" style="max-width: 200px;" 
                                         data-bs-toggle="tooltip" 
                                         title="{{ $log->notes }}">
                                        {{ $log->notes }}
                                    </div>
                                    @else
                                    <span class="text-muted">No notes</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-dark">
                                        {{ ucfirst($log->approval_level) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} logs
                    </div>
                    <div>
                        {{ $logs->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Export Options -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-download me-2"></i>Export Options
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <button class="btn btn-outline-primary w-100" onclick="exportAuditLogs('csv')">
                            <i class="fas fa-file-csv me-2"></i> Export as CSV
                        </button>
                    </div>
                    <div class="col-md-4 mb-3">
                        <button class="btn btn-outline-success w-100" onclick="exportAuditLogs('excel')">
                            <i class="fas fa-file-excel me-2"></i> Export as Excel
                        </button>
                    </div>
                    <div class="col-md-4 mb-3">
                        <button class="btn btn-outline-danger w-100" onclick="exportAuditLogs('pdf')">
                            <i class="fas fa-file-pdf me-2"></i> Export as PDF
                        </button>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Note:</strong> Audit logs are maintained for compliance and accountability purposes. 
                    They provide a complete trail of all Head Office loan-related activities.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    
    // Export functions
    function exportAuditLogs(format) {
        const params = new URLSearchParams(window.location.search);
        params.append('format', format);
        
        // Show loading state
        const button = event.target;
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Exporting...';
        button.disabled = true;
        
        // Simulate export process
        setTimeout(() => {
            alert(`${format.toUpperCase()} export functionality to be implemented. This would generate a file with current filter criteria.`);
            button.innerHTML = originalText;
            button.disabled = false;
        }, 1000);
    }
</script>
@endpush