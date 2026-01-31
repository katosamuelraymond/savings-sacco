@extends('layouts.app')

@section('title', 'Deposits Management')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.index') }}">Savings</a></li>
                <li class="breadcrumb-item active" aria-current="page">Deposits</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Deposits</h6>
                <h3 class="card-title mb-0">{{ number_format($transactions->sum('amount')) }}</h3>
                <div class="small text-success">This page</div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Today's Deposits</h6>
                <h3 class="card-title mb-0">
                    @php
                        $todayTotal = \App\Models\Saving::where('transaction_type', 'deposit')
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
    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Average Deposit</h6>
                <h3 class="card-title mb-0">
                    @php
                        $avgDeposit = $transactions->count() > 0 ? $transactions->sum('amount') / $transactions->count() : 0;
                    @endphp
                    {{ number_format($avgDeposit) }}
                </h3>
                <div class="small">Per transaction</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body-custom">
        <form action="{{ route('head-office.savings.deposits') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search"
                       value="{{ request('search') }}" placeholder="Reference, Member, Receipt...">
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
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Deposits Table -->
<div class="card-custom">
    <div class="card-header-custom">
        <h5 class="mb-0">
            <i class="fas fa-plus-circle me-2"></i>Deposits
        </h5>
        <div>
            <a href="{{ route('head-office.savings.index') }}" class="btn btn-sm btn-outline-secondary me-2">
                <i class="fas fa-list me-1"></i> All Transactions
            </a>
            <a href="{{ route('head-office.savings.withdrawals') }}" class="btn btn-sm btn-outline-warning">
                <i class="fas fa-minus-circle me-1"></i> View Withdrawals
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
                        <th>Payment Method</th>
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
                            @if($transaction->receipt_number)
                            <small class="text-muted">Receipt: {{ $transaction->receipt_number }}</small>
                            @endif
                        </td>
                        <td>
                            <div>{{ $transaction->user->full_name }}</div>
                            <small class="text-muted">{{ $transaction->user->member_number }}</small>
                        </td>
                        <td>
                            <div class="fw-bold text-success">
                                {{ number_format($transaction->amount) }}
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark">
                                {{ ucfirst($transaction->payment_method) }}
                            </span>
                        </td>
                        <td>{{ $transaction->branch->name ?? 'N/A' }}</td>
                        <td>{{ $transaction->transaction_date->format('M d, Y') }}</td>
                        <td>{!! $transaction->status_badge !!}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('head-office.savings.show', $transaction->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($transaction->isPending())
                                <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal"
                                        data-bs-target="#verifyModal{{ $transaction->id }}">
                                    <i class="fas fa-check"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                            <p class="mb-0">No deposits found</p>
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
    @if($transaction->isPending())
        @include('head-office.savings.modals.verify', ['transaction' => $transaction])
    @endif
@endforeach

@endsection
