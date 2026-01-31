@extends('layouts.app')

@section('title', 'Defaulted Loans')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item active" aria-current="page">Defaulted Loans</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Defaulted Loans
                </h1>
                <p class="text-muted mb-0">Loans with overdue payments requiring recovery</p>
            </div>
            <a href="{{ route('head-office.loans.index') }}" class="btn btn-light">
                <i class="fas fa-arrow-left me-1"></i> Back to All Loans
            </a>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Defaulted Loans</h6>
                <h3 class="card-title mb-0">{{ $loans->total() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Defaulted</h6>
                <h3 class="card-title mb-0">{{ number_format($loans->sum('balance')) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Avg Days Overdue</h6>
                <h3 class="card-title mb-0">{{ $loans->count() > 0 ? round($loans->avg('days_overdue')) : 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Penalty</h6>
                <h3 class="card-title mb-0">{{ number_format($loans->sum('penalty_amount')) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Search -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                <form method="GET" action="{{ route('head-office.loans.defaulted') }}">
                    <div class="row g-3">
                        <div class="col-md-10">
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
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter me-1"></i> Search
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
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h4>No defaulted loans</h4>
                    <p class="text-muted">Great! All loans are being repaid on time.</p>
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
                                <th>Penalty</th>
                                <th>Days Overdue</th>
                                <th>Last Payment</th>
                                <th>Missed Payments</th>
                                <th>Branch</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($loans as $loan)
                            @php
                                $overdueSeverity = $loan->days_overdue > 180 ? 'danger' :
                                                  ($loan->days_overdue > 90 ? 'warning' : 'info');
                            @endphp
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
                                            <div class="text-muted small">{{ $loan->member->phone ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ number_format($loan->principal_amount) }}</div>
                                    <div class="text-muted small">Paid: {{ number_format($loan->amount_paid) }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-danger">{{ number_format($loan->balance) }}</div>
                                    <div class="text-muted small">{{ $loan->installments_paid }}/{{ $loan->term_months }} paid</div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ number_format($loan->penalty_amount) }}</div>
                                    <div class="text-muted small">Accumulated</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $overdueSeverity }}">
                                        {{ $loan->days_overdue }} days
                                    </span>
                                    <div class="text-muted small">
                                        Since {{ $loan->next_payment_date ? $loan->next_payment_date->format('M d') : 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    @if($loan->last_payment_date)
                                    {{ $loan->last_payment_date->format('M d, Y') }}
                                    <div class="text-muted small">
                                        {{ $loan->last_payment_date->diffForHumans() }}
                                    </div>
                                    @else
                                    <span class="text-danger">Never</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $loan->installments_missed }}</div>
                                    <div class="text-muted small">out of {{ $loan->term_months }}</div>
                                </td>
                                <td>
                                    {{ $loan->branch->name ?? 'N/A' }}
                                    <div class="text-muted small">{{ $loan->branch->manager->full_name ?? 'No Manager' }}</div>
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
                                        <a href="#"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="initiateRecovery({{ $loan->id }})"
                                           title="Recovery">
                                            <i class="fas fa-gavel"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $loans->firstItem() }} to {{ $loans->lastItem() }} of {{ $loans->total() }} defaulted loans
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

@push('scripts')
<script>
    function initiateRecovery(loanId) {
        if (confirm('Are you sure you want to initiate recovery process for this loan?')) {
            fetch(`/head-office/loans/${loanId}/initiate-recovery`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error initiating recovery');
                }
            });
        }
    }
</script>
@endpush
@endsection
