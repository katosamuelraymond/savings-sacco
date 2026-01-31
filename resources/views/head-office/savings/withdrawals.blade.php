@extends('layouts.app')

@section('title', 'Withdrawals Management')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.index') }}">Savings</a></li>
                <li class="breadcrumb-item active" aria-current="page">Withdrawals</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Withdrawals</h6>
                <h3 class="card-title mb-0">{{ number_format($transactions->sum('amount')) }}</h3>
                <div class="small text-danger">This page</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Pending Approvals</h6>
                <h3 class="card-title mb-0">
                    @php
                        $pendingCount = $transactions->where('requires_approval', true)
                            ->where('status', 'verified')
                            ->count();
                    @endphp
                    {{ $pendingCount }}
                </h3>
                <div class="small">Awaiting approval</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Today's Withdrawals</h6>
                <h3 class="card-title mb-0">
                    @php
                        $todayTotal = \App\Models\Saving::where('transaction_type', 'withdrawal')
                            ->whereDate('transaction_date', today())
                            ->whereIn('status', ['verified', 'approved'])
                            ->sum('amount');
                    @endphp
                    {{ number_format($todayTotal) }}
                </h3>
                <div class="small">{{ $transactions->where('transaction_date', today())->count() }} today</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Average Withdrawal</h6>
                <h3 class="card-title mb-0">
                    @php
                        $avgWithdrawal = $transactions->count() > 0 ? $transactions->sum('amount') / $transactions->count() : 0;
                    @endphp
                    {{ number_format($avgWithdrawal) }}
                </h3>
                <div class="small">Per transaction</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body-custom">
        <form action="{{ route('head-office.savings.withdrawals') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search"
                       value="{{ request('search') }}" placeholder="Reference, Member...">
            </div>
            <div class="col-md-3">
                <label for="branch_id" class="form-label">Branch</label>
                <select class="form-select" id="branch_id" name="branch_id">
                    <option value="all">All Branches</option>
                    @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="all">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="purpose" class="form-label">Purpose</label>
                <select class="form-select" id="purpose" name="purpose">
                    <option value="all">All Purposes</option>
                    <option value="emergency" {{ request('purpose') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                    <option value="education" {{ request('purpose') == 'education' ? 'selected' : '' }}>Education</option>
                    <option value="medical" {{ request('purpose') == 'medical' ? 'selected' : '' }}>Medical</option>
                    <option value="business" {{ request('purpose') == 'business' ? 'selected' : '' }}>Business</option>
                    <option value="personal" {{ request('purpose') == 'personal' ? 'selected' : '' }}>Personal</option>
                    <option value="other" {{ request('purpose') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
        </form>
    </div>
</div>

<!-- Withdrawals Table -->
<div class="card-custom">
    <div class="card-header-custom">
        <h5 class="mb-0">
            <i class="fas fa-minus-circle me-2"></i>Withdrawals
        </h5>
        <div>
            <a href="{{ route('head-office.savings.index') }}" class="btn btn-sm btn-outline-secondary me-2">
                <i class="fas fa-list me-1"></i> All Transactions
            </a>
            <a href="{{ route('head-office.savings.deposits') }}" class="btn btn-sm btn-outline-success">
                <i class="fas fa-plus-circle me-1"></i> View Deposits
            </a>
        </div>
    </div>
    <div class="card-body-custom">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Member</th>
                        <th>Amount</th>
                        <th>Purpose</th>
                        <th>Branch</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $transaction->reference_number }}</div>
                        </td>
                        <td>
                            <div>{{ $transaction->user->full_name }}</div>
                            <small class="text-muted">{{ $transaction->user->member_number }}</small>
                        </td>
                        <td>
                            <div class="fw-bold text-danger">
                                {{ number_format($transaction->amount) }}
                            </div>
                            @if($transaction->requires_approval)
                            <div class="small text-warning">Requires Approval</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info text-dark">
                                {{ ucfirst($transaction->withdrawal_purpose) }}
                            </span>
                        </td>
                        <td>{{ $transaction->branch->name ?? 'N/A' }}</td>
                        <td>{{ $transaction->transaction_date->format('M d, Y') }}</td>
                        <td>
                            {!! $transaction->status_badge !!}
                            @if($transaction->requires_approval && $transaction->isVerified())
                            <div class="small text-warning">Awaiting approval</div>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('head-office.savings.show', $transaction->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($transaction->isVerified() && $transaction->requires_approval)
                                <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal"
                                        data-bs-target="#approveModal{{ $transaction->id }}">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#rejectModal{{ $transaction->id }}">
                                    <i class="fas fa-times"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                            <p class="mb-0">No withdrawals found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }}
                of {{ $transactions->total() }} entries
            </div>
            {{ $transactions->links() }}
        </div>
    </div>
</div>

<!-- Modals -->
@foreach($transactions as $transaction)
    @if($transaction->isVerified() && $transaction->requires_approval)
        @include('head-office.savings.modals.approve', ['transaction' => $transaction])
        @include('head-office.savings.modals.reject', ['transaction' => $transaction])
    @endif
@endforeach

@endsection
