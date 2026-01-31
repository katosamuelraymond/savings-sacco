@extends('layouts.app')

@section('title', 'Savings Management')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Savings</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Deposits</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['total_deposits']) }}</h3>
                <div class="small text-success">{{ number_format($stats['today_deposits']) }} today</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Withdrawals</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['total_withdrawals']) }}</h3>
                <div class="small text-danger">{{ number_format($stats['today_withdrawals']) }} today</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Pending</h6>
                <h3 class="card-title mb-0">{{ $stats['pending_count'] }}</h3>
                <div class="small">Transactions</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Transactions</h6>
                <h3 class="card-title mb-0">{{ $stats['total_transactions'] }}</h3>
                <div class="small">All time</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body-custom">
        <form action="{{ route('head-office.savings.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search"
                       value="{{ request('search') }}" placeholder="Reference, Member...">
            </div>
            <div class="col-md-2">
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
            <div class="col-md-2">
                <label for="type" class="form-label">Type</label>
                <select class="form-select" id="type" name="type">
                    <option value="all">All Types</option>
                    <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>Deposit</option>
                    <option value="withdrawal" {{ request('type') == 'withdrawal' ? 'selected' : '' }}>Withdrawal</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="all">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="reversed" {{ request('status') == 'reversed' ? 'selected' : '' }}>Reversed</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="date_range" class="form-label">Date Range</label>
                <input type="text" class="form-control date-range-picker" id="date_range" name="date_range"
                       value="{{ request('date_range') }}" placeholder="Select date range">
            </div>
            <div class="col-md-12">
                <div class="d-flex justify-content-end">
                    <a href="{{ route('head-office.savings.index') }}" class="btn btn-outline-secondary me-2">
                        Clear
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Transactions Table -->
<div class="card-custom">
    <div class="card-header-custom">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>Savings Transactions
        </h5>
        <div class="d-flex align-items-center">
            <a href="{{ route('head-office.savings.deposits') }}" class="btn btn-sm btn-outline-success me-2">
                <i class="fas fa-plus-circle me-1"></i> Deposits
            </a>
            <a href="{{ route('head-office.savings.withdrawals') }}" class="btn btn-sm btn-outline-warning">
                <i class="fas fa-minus-circle me-1"></i> Withdrawals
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
                        <th>Type</th>
                        <th>Amount</th>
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
                        <td>{!! $transaction->type_badge !!}</td>
                        <td>
                            <div class="fw-bold {{ $transaction->isDeposit() ? 'text-success' : 'text-danger' }}">
                                {{ number_format($transaction->amount) }}
                            </div>
                            <small class="text-muted">{{ ucfirst($transaction->payment_method) }}</small>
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
                            <p class="mb-0">No transactions found</p>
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

@section('scripts')
<script>
$(function() {
    // Date range picker
    $('.date-range-picker').daterangepicker({
        opens: 'left',
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    });
});
</script>
@endsection
@endsection
