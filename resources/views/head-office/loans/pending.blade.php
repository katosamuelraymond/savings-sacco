@extends('layouts.app')

@section('title', 'Pending Loans')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pending Approval</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-clock me-2"></i>Pending Loans
            </h1>
            <div>
                <a href="{{ route('head-office.loans.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to All Loans
                </a>
            </div>
        </div>
        <p class="text-muted mb-0">Loans awaiting approval at different levels</p>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                <form method="GET" action="{{ route('head-office.loans.pending') }}">
                    <div class="row g-3">
                        <div class="col-md-4">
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
                        <div class="col-md-3">
                            <select name="approval_level" class="form-select">
                                <option value="">All Approval Levels</option>
                                <option value="head_office" {{ request('approval_level') == 'head_office' ? 'selected' : '' }}>Head Office Approval</option>
                                <option value="branch" {{ request('approval_level') == 'branch' ? 'selected' : '' }}>Branch Approval</option>
                            </select>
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

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Pending</h6>
                <h3 class="card-title mb-0">{{ $loans->total() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Require Head Office</h6>
                <h3 class="card-title mb-0">
                    {{ \App\Models\Loan::where('approval_level_needed', 'head_office')->whereIn('status', ['submitted', 'under_review', 'pending_head_office'])->count() }}
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Branch Level</h6>
                <h3 class="card-title mb-0">
                    {{ \App\Models\Loan::where('approval_level_needed', 'branch')->whereIn('status', ['submitted', 'under_review'])->count() }}
                </h3>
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
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h4>No pending loans</h4>
                    <p class="text-muted">All loans have been processed.</p>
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
                                <th>Branch</th>
                                <th>Status</th>
                                <th>Applied</th>
                                <th>Approval Level</th>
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
                                    <div>{{ $loan->member->full_name }}</div>
                                    <div class="text-muted small">{{ $loan->member->member_number ?? 'N/A' }}</div>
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
                                    {{ $loan->branch->name ?? 'N/A' }}
                                </td>
                                <td>
                                    {!! $loan->status_badge !!}
                                </td>
                                <td>
                                    {{ $loan->application_date->format('M d, Y') }}
                                    <div class="text-muted small">{{ $loan->application_date->diffForHumans() }}</div>
                                </td>
                                <td>
                                    @if($loan->approval_level_needed === 'head_office')
                                    <span class="badge bg-dark">
                                        <i class="fas fa-building me-1"></i> Head Office
                                    </span>
                                    @else
                                    <span class="badge bg-primary">
                                        <i class="fas fa-code-branch me-1"></i> Branch
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('head-office.loans.show', $loan->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Review">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($loan->approval_level_needed === 'head_office')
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
                        Showing {{ $loans->firstItem() }} to {{ $loans->lastItem() }} of {{ $loans->total() }} pending loans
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

<!-- Head Office Approval Guidelines -->
@if(request('approval_level') == 'head_office' || !request('approval_level'))
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-gavel me-2"></i>Head Office Approval Guidelines
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-check-circle text-success me-2"></i>Approve if:</h6>
                        <ul class="text-muted">
                            <li>Member has good repayment history</li>
                            <li>Savings balance is adequate (min 20% of loan amount)</li>
                            <li>Loan purpose is clearly defined and viable</li>
                            <li>Guarantors are active members with good standing</li>
                            <li>Collateral is adequate and properly documented</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-times-circle text-danger me-2"></i>Reject if:</h6>
                        <ul class="text-muted">
                            <li>Member has existing overdue loans</li>
                            <li>Insufficient savings balance</li>
                            <li>Loan amount exceeds member's repayment capacity</li>
                            <li>Guarantors are not active or have poor standing</li>
                            <li>Incomplete or suspicious documentation</li>
                        </ul>
                    </div>
                </div>

                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Note:</strong> Head Office can adjust the approved amount if the requested amount is too high.
                    Always document the reason for approval or rejection.
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@endsection
