@extends('layouts.app')

@section('title', $branch->name . ' - Daily Stats')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.index') }}">Branches</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.show', $branch->id) }}">{{ $branch->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Daily Stats - {{ $date->format('M d, Y') }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title mb-0">
                    <i class="fas fa-calendar-day me-2"></i>{{ $branch->name }} - Daily Stats
                </h1>
                <p class="text-muted mb-0">{{ $date->format('l, F d, Y') }}</p>
            </div>
            <div class="d-flex align-items-center">
                <a href="{{ route('head-office.branches.daily-stats', [$branch->id, $prevDate->format('Y-m-d')]) }}"
                   class="btn btn-light me-2">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <input type="date"
                       id="datePicker"
                       class="form-control me-2"
                       value="{{ $date->format('Y-m-d') }}"
                       style="width: auto;">
                <a href="{{ route('head-office.branches.daily-stats', [$branch->id, $nextDate->format('Y-m-d')]) }}"
                   class="btn btn-light me-2">
                    <i class="fas fa-chevron-right"></i>
                </a>
                <a href="{{ route('head-office.branches.show', $branch->id) }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-1"></i> Back to Branch
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Daily Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Deposits</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['deposits']) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Withdrawals</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['withdrawals']) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Net Cashflow</h6>
                <h3 class="card-title mb-0 {{ $stats['net_cashflow'] >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ number_format($stats['net_cashflow']) }}
                </h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Transactions</h6>
                <h3 class="card-title mb-0">{{ $stats['transactions_count'] }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Transactions List -->
<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-exchange-alt me-2"></i>Transactions for {{ $date->format('M d, Y') }}
                </h5>
                <span class="badge bg-light text-dark">
                    {{ $transactions->total() }} transactions
                </span>
            </div>
            <div class="card-body-custom">
                @if($transactions->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                    <h4>No transactions found</h4>
                    <p class="text-muted">No transactions recorded on this date.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Transaction</th>
                                <th>Member</th>
                                <th>Amount</th>
                                <th>Type</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                            <tr>
                                <td>
                                    {{ $transaction->created_at->format('h:i A') }}
                                </td>
                                <td>
                                    <strong>{{ $transaction->transaction_code }}</strong>
                                </td>
                                <td>
                                    @if($transaction->user)
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs bg-light rounded-circle me-2">
                                            @if($transaction->user->profile_picture)
                                            <img src="{{ asset('storage/' . $transaction->user->profile_picture) }}"
                                                 class="rounded-circle"
                                                 style="width: 24px; height: 24px; object-fit: cover;">
                                            @else
                                            <span class="avatar-initials">
                                                {{ substr($transaction->user->first_name, 0, 1) }}{{ substr($transaction->user->last_name, 0, 1) }}
                                            </span>
                                            @endif
                                        </div>
                                        <div>
                                            <div>{{ $transaction->user->full_name }}</div>
                                            <div class="text-muted small">{{ $transaction->user->member_number ?? '' }}</div>
                                        </div>
                                    </div>
                                    @else
                                    <span class="text-muted">Member not found</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ number_format($transaction->amount) }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-{{ $transaction->transaction_type == 'deposit' ? 'arrow-down' : 'arrow-up' }} me-1"></i>
                                        {{ ucfirst($transaction->transaction_type) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $transaction->status == 'verified' ? 'success' : ($transaction->status == 'pending' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $transactions->firstItem() }} to {{ $transactions->lastItem() }} of {{ $transactions->total() }} transactions
                    </div>
                    <div>
                        {{ $transactions->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Date picker navigation
    document.getElementById('datePicker').addEventListener('change', function() {
        const selectedDate = this.value;
        if (selectedDate) {
            window.location.href = `/head-office/branches/{{ $branch->id }}/daily-stats/${selectedDate}`;
        }
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            window.location.href = '{{ route("head-office.branches.daily-stats", [$branch->id, $prevDate->format("Y-m-d")]) }}';
        } else if (e.key === 'ArrowRight') {
            window.location.href = '{{ route("head-office.branches.daily-stats", [$branch->id, $nextDate->format("Y-m-d")]) }}';
        }
    });
</script>
@endpush
@endsection
