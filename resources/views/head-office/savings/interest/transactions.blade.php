@extends('layouts.app')

@section('title', 'Interest Transactions')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.index') }}">Savings</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.interest.calculation') }}">Interest</a></li>
                <li class="breadcrumb-item active" aria-current="page">Transactions</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Interest Paid</h6>
                <h3 class="card-title mb-0">{{ number_format($interestBatches->sum('total_interest')) }}</h3>
                <div class="small">{{ $interestBatches->count() }} batches</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Total Members</h6>
                <h3 class="card-title mb-0">{{ number_format($interestBatches->sum('total_members')) }}</h3>
                <div class="small">Beneficiaries</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Average Rate</h6>
                <h3 class="card-title mb-0">{{ number_format($interestBatches->avg('interest_rate') ?? 0, 2) }}%</h3>
                <div class="small">Current rate</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body text-center">
                <h6 class="card-subtitle text-muted mb-2">Last Posted</h6>
                <h3 class="card-title mb-0">
                    @if($interestBatches->isNotEmpty())
                        {{ $interestBatches->first()->posting_date->format('M d') }}
                    @else
                        N/A
                    @endif
                </h3>
                <div class="small">Date</div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body-custom">
        <form action="{{ route('head-office.savings.interest.transactions') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Search</label>
                <input type="text" class="form-control" id="search" name="search"
                       value="{{ request('search') }}" placeholder="Batch reference, Posted by...">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="all">All Status</option>
                    <option value="posted" {{ request('status') == 'posted' ? 'selected' : '' }}>Posted</option>
                    <option value="reversed" {{ request('status') == 'reversed' ? 'selected' : '' }}>Reversed</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="date_range" class="form-label">Date Range</label>
                <input type="text" class="form-control date-range-picker" id="date_range" name="date_range"
                       value="{{ request('date_range') }}" placeholder="Select date range">
            </div>
            <div class="col-md-12">
                <div class="d-flex justify-content-end">
                    <a href="{{ route('head-office.savings.interest.transactions') }}" class="btn btn-outline-secondary me-2">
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

<!-- Interest Batches Table -->
<div class="card-custom">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>Interest Batches
        </h5>
        <a href="{{ route('head-office.savings.interest.calculation') }}" class="btn btn-sm btn-success">
            <i class="fas fa-calculator me-1"></i> Calculate Interest
        </a>
    </div>
    <div class="card-body-custom p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Batch Reference</th>
                        <th>Calculation Date</th>
                        <th>Posting Date</th>
                        <th>Interest Rate</th>
                        <th>Members</th>
                        <th>Total Interest</th>
                        <th>Status</th>
                        <th>Posted By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($interestBatches as $batch)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $batch->batch_reference }}</div>
                            <small class="text-muted">{{ ucfirst($batch->calculation_period) }}</small>
                        </td>
                        <td>{{ $batch->calculation_date->format('M d, Y') }}</td>
                        <td>{{ $batch->posting_date->format('M d, Y') }}</td>
                        <td>
                            <span class="badge bg-info">{{ number_format($batch->interest_rate, 2) }}%</span>
                        </td>
                        <td>{{ number_format($batch->total_members) }}</td>
                        <td>
                            <div class="fw-bold text-success">
                                {{ number_format($batch->total_interest) }}
                            </div>
                        </td>
                        <td>
                            @if($batch->status === 'posted')
                                <span class="badge bg-success">Posted</span>
                            @elseif($batch->status === 'reversed')
                                <span class="badge bg-danger">Reversed</span>
                                @if($batch->reversal_reason)
                                <small class="d-block text-muted">{{ Str::limit($batch->reversal_reason, 30) }}</small>
                                @endif
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($batch->status) }}</span>
                            @endif
                        </td>
                        <td>
                            {{ $batch->postedBy->full_name ?? 'N/A' }}
                            <small class="d-block text-muted">{{ $batch->created_at->format('M d, Y') }}</small>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('head-office.savings.interest.batch-details', $batch->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($batch->status === 'posted')
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#reverseModal{{ $batch->id }}">
                                    <i class="fas fa-undo"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <!-- Reverse Modal -->
                    <div class="modal fade" id="reverseModal{{ $batch->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Reverse Interest Batch</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('head-office.savings.reverse-interest', $batch->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            This will reverse interest for {{ number_format($batch->total_members) }} members.
                                            Total amount: <strong>{{ number_format($batch->total_interest) }}</strong>
                                        </div>

                                        <div class="mb-3">
                                            <label for="reversal_reason" class="form-label">Reason for Reversal *</label>
                                            <textarea class="form-control" id="reversal_reason" name="reversal_reason"
                                                      rows="3" required placeholder="Enter reason for reversal..."></textarea>
                                        </div>

                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="confirm_reversal" required>
                                            <label class="form-check-label" for="confirm_reversal">
                                                I confirm that I want to reverse this interest batch
                                            </label>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger">Reverse Batch</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                            <p class="mb-0">No interest batches found</p>
                            <a href="{{ route('head-office.savings.interest.calculation') }}" class="btn btn-sm btn-success mt-2">
                                <i class="fas fa-calculator me-1"></i> Calculate First Interest
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($interestBatches->hasPages())
        <div class="card-footer-custom">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $interestBatches->firstItem() ?? 0 }} to {{ $interestBatches->lastItem() ?? 0 }}
                    of {{ $interestBatches->total() }} entries
                </div>
                {{ $interestBatches->links() }}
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
