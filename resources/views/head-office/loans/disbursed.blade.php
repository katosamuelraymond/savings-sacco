@extends('layouts.app')

@section('title', 'Disbursed Loans')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item active" aria-current="page">Disbursed Loans</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title mb-0">
                    <i class="fas fa-money-check-alt me-2"></i>Disbursed Loans
                </h1>
                <p class="text-muted mb-0">Loans that have been disbursed to members</p>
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
                <h6 class="card-subtitle text-muted mb-2">Total Disbursed</h6>
                <h3 class="card-title mb-0">{{ $loans->total() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Amount</h6>
                <h3 class="card-title mb-0">{{ number_format($loans->sum('amount_disbursed')) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Avg Disbursed</h6>
                <h3 class="card-title mb-0">{{ $loans->count() > 0 ? number_format($loans->avg('amount_disbursed')) : 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">This Month</h6>
                <h3 class="card-title mb-0">
                    {{ number_format(\App\Models\Loan::where('status', 'disbursed')->whereMonth('disbursement_date', now()->month)->sum('amount_disbursed')) }}
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Search -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-body">
                <form method="GET" action="{{ route('head-office.loans.disbursed') }}">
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
                    <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                    <h4>No disbursed loans</h4>
                    <p class="text-muted">No loans have been disbursed yet.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Loan #</th>
                                <th>Member</th>
                                <th>Amount</th>
                                <th>Disbursed By</th>
                                <th>Disbursement Date</th>
                                <th>First Payment</th>
                                <th>Maturity Date</th>
                                <th>Branch</th>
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
                                            <div class="text-muted small">{{ $loan->member->phone ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ number_format($loan->amount_disbursed) }}</div>
                                    <div class="text-muted small">{{ $loan->interest_rate }}% for {{ $loan->term_months }}m</div>
                                </td>
                                <td>
                                    @if($loan->disbursedBy)
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs bg-light rounded-circle me-2">
                                            @if($loan->disbursedBy->profile_picture)
                                            <img src="{{ asset('storage/' . $loan->disbursedBy->profile_picture) }}"
                                                 class="rounded-circle"
                                                 style="width: 20px; height: 20px; object-fit: cover;">
                                            @else
                                            <span class="avatar-initials-sm">
                                                {{ substr($loan->disbursedBy->first_name, 0, 1) }}{{ substr($loan->disbursedBy->last_name, 0, 1) }}
                                            </span>
                                            @endif
                                        </div>
                                        <div>{{ $loan->disbursedBy->first_name }}</div>
                                    </div>
                                    @else
                                    <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($loan->disbursement_date)
                                    {{ $loan->disbursement_date->format('M d, Y') }}
                                    <div class="text-muted small">{{ $loan->disbursement_date->diffForHumans() }}</div>
                                    @else
                                    <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($loan->first_payment_date)
                                    {{ $loan->first_payment_date->format('M d, Y') }}
                                    <div class="text-muted small">
                                        {{ now()->diffInDays($loan->first_payment_date, false) }} days
                                    </div>
                                    @else
                                    <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($loan->maturity_date)
                                    {{ $loan->maturity_date->format('M d, Y') }}
                                    <div class="text-muted small">{{ $loan->term_months }} months</div>
                                    @else
                                    <span class="text-muted">N/A</span>
                                    @endif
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
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $loans->firstItem() }} to {{ $loans->lastItem() }} of {{ $loans->total() }} disbursed loans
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
@endsection
