@extends('layouts.app')

@section('title', 'Buffer Transactions')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.index') }}">Savings</a></li>
                <li class="breadcrumb-item active" aria-current="page">Buffer Transactions</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Buffer Used</h6>
                <h3 class="card-title mb-0">{{ number_format($stats['total_buffer_used']) }}</h3>
                <div class="small">All time</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Transactions</h6>
                <h3 class="card-title mb-0">{{ $stats['total_transactions'] }}</h3>
                <div class="small">{{ $stats['unique_members'] }} unique members</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Payment Cover</h6>
                <h3 class="card-title mb-0">{{ $stats['payment_cover_count'] }}</h3>
                <div class="small">Transactions</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Partial Cover</h6>
                <h3 class="card-title mb-0">{{ $stats['partial_cover_count'] }}</h3>
                <div class="small">Transactions</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body-custom">
        <form action="{{ route('head-office.savings.buffer.transactions') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search"
                       value="{{ request('search') }}" placeholder="Loan number, Member...">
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
                <label for="transaction_type" class="form-label">Type</label>
                <select class="form-select" id="transaction_type" name="transaction_type">
                    <option value="all">All Types</option>
                    <option value="payment_cover" {{ request('transaction_type') == 'payment_cover' ? 'selected' : '' }}>Payment Cover</option>
                    <option value="partial_cover" {{ request('transaction_type') == 'partial_cover' ? 'selected' : '' }}>Partial Cover</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="all">All Status</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="date_range" class="form-label">Date Range</label>
                <input type="text" class="form-control date-range-picker" id="date_range" name="date_range"
                       value="{{ request('date_range') }}" placeholder="Select date range">
            </div>
            <div class="col-md-12">
                <div class="d-flex justify-content-end">
                    <a href="{{ route('head-office.savings.buffer.transactions') }}" class="btn btn-outline-secondary me-2">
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

<!-- Buffer Transactions Table -->
<div class="card-custom">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-exchange-alt me-2"></i>Buffer Transactions
        </h5>
        <a href="{{ route('head-office.savings.buffer.create') }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus-circle me-1"></i> New Buffer Transaction
        </a>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Member</th>
                        <th>Loan Number</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Branch</th>
                        <th>Status</th>
                        <th>Processed By</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="fw-bold">{{ $transaction->user->full_name ?? 'N/A' }}</div>
                            <small class="text-muted">{{ $transaction->user->member_number ?? '' }}</small>
                        </td>
                        <td>
                            @if($transaction->loan)
                            <a href="{{ route('head-office.loans.show', $transaction->loan_id) }}" class="fw-bold">
                                {{ $transaction->loan->loan_number }}
                            </a>
                            @else
                            <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $transaction->transaction_type === 'payment_cover' ? 'warning' : 'info' }}">
                                {{ ucfirst(str_replace('_', ' ', $transaction->transaction_type)) }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold text-danger">
                                {{ number_format($transaction->amount) }}
                            </div>
                        </td>
                        <td>{{ $transaction->loan->branch->name ?? 'N/A' }}</td>
                        <td>
                            @if($transaction->status === 'completed')
                                <span class="badge bg-success">Completed</span>
                            @elseif($transaction->status === 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @else
                                <span class="badge bg-danger">Failed</span>
                            @endif
                        </td>
                        <td>{{ $transaction->processor->full_name ?? 'N/A' }}</td>
                        <td>
                            @if($transaction->notes)
                            <small class="text-muted">{{ Str::limit($transaction->notes, 30) }}</small>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#detailsModal{{ $transaction->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($transaction->status === 'pending')
                                <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal"
                                        data-bs-target="#completeModal{{ $transaction->id }}">
                                    <i class="fas fa-check"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <!-- Details Modal -->
                    <div class="modal fade" id="detailsModal{{ $transaction->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Buffer Transaction Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label text-muted">Member</label>
                                                <p class="fw-bold">{{ $transaction->user->full_name ?? 'N/A' }}</p>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-muted">Loan</label>
                                                <p class="fw-bold">{{ $transaction->loan->loan_number ?? 'N/A' }}</p>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-muted">Transaction Type</label>
                                                <p>
                                                    <span class="badge bg-{{ $transaction->transaction_type === 'payment_cover' ? 'warning' : 'info' }}">
                                                        {{ ucfirst(str_replace('_', ' ', $transaction->transaction_type)) }}
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label text-muted">Amount</label>
                                                <p class="fw-bold text-danger">{{ number_format($transaction->amount) }}</p>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-muted">Status</label>
                                                <p>
                                                    @if($transaction->status === 'completed')
                                                        <span class="badge bg-success">Completed</span>
                                                    @elseif($transaction->status === 'pending')
                                                        <span class="badge bg-warning">Pending</span>
                                                    @else
                                                        <span class="badge bg-danger">Failed</span>
                                                    @endif
                                                </p>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-muted">Processed By</label>
                                                <p>{{ $transaction->processor->full_name ?? 'N/A' }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    @if($transaction->notes)
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Notes</label>
                                        <p class="border p-3 rounded">{{ $transaction->notes }}</p>
                                    </div>
                                    @endif

                                    <div class="mb-3">
                                        <label class="form-label text-muted">Created At</label>
                                        <p>{{ $transaction->created_at->format('M d, Y H:i:s') }}</p>
                                    </div>

                                    @if($transaction->status === 'completed')
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Related Savings Transaction</label>
                                        @php
                                            $saving = \App\Models\Saving::where('buffer_transaction_id', $transaction->id)->first();
                                        @endphp
                                        @if($saving)
                                        <p>
                                            <a href="{{ route('head-office.savings.show', $saving->id) }}" class="fw-bold">
                                                {{ $saving->reference_number }} - {{ number_format($saving->amount) }}
                                            </a>
                                        </p>
                                        @else
                                        <p class="text-muted">No savings transaction found</p>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Complete Modal -->
                    @if($transaction->status === 'pending')
                    <div class="modal fade" id="completeModal{{ $transaction->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Complete Buffer Transaction</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('head-office.savings.complete-buffer', $transaction->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Complete this buffer transaction of <strong>{{ number_format($transaction->amount) }}</strong>
                                            for member <strong>{{ $transaction->user->full_name }}</strong>
                                        </div>

                                        <div class="mb-3">
                                            <label for="completion_notes" class="form-label">Completion Notes</label>
                                            <textarea class="form-control" id="completion_notes" name="completion_notes"
                                                      rows="3" placeholder="Add any completion notes..."></textarea>
                                        </div>

                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="confirm_completion" required>
                                            <label class="form-check-label" for="confirm_completion">
                                                I confirm that this buffer transaction has been completed successfully
                                            </label>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-success">Complete Transaction</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-4">
                            <i class="fas fa-exchange-alt fa-2x text-muted mb-3"></i>
                            <p class="mb-0">No buffer transactions found</p>
                            <a href="{{ route('head-office.savings.buffer.create') }}" class="btn btn-sm btn-success mt-2">
                                <i class="fas fa-plus-circle me-1"></i> Create First Buffer Transaction
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($transactions->hasPages())
        <div class="card-footer-custom">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }}
                    of {{ $transactions->total() }} entries
                </div>
                {{ $transactions->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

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
