@extends('layouts.app')

@section('title', 'Loan Repayments')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">Loan Repayments</h1>
                <p class="page-subtitle mb-0">Manage loan collections and repayments</p>
            </div>
            <div>
                <a href="{{ route('treasurer.repayments.record') }}" class="btn btn-success-custom me-2">
                    <i class="fas fa-plus-circle me-2"></i> Record Payment
                </a>
                <a href="{{ route('treasurer.repayments.overdue') }}" class="btn btn-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i> Overdue ({{ $summary['total_overdue'] > 0 ? number_format($summary['total_overdue'], 0) : 0 }})
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <h6 class="text-muted">Total Due</h6>
                <h3 class="text-warning">UGX {{ number_format($summary['total_due'] ?? 0, 0) }}</h3>
                <small class="text-muted">All pending repayments</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <h6 class="text-muted">Overdue Amount</h6>
                <h3 class="text-danger">UGX {{ number_format($summary['total_overdue'] ?? 0, 0) }}</h3>
                <small class="text-muted">Past due date</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <h6 class="text-muted">Collected Today</h6>
                <h3 class="text-success">UGX {{ number_format($summary['collected_today'] ?? 0, 0) }}</h3>
                <small class="text-muted">{{ now()->format('M d, Y') }}</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <h6 class="text-muted">Collection Rate</h6>
                <h3 class="text-info">
                    @php
                        $collectionRate = $summary['total_due'] + $summary['collected_today'] > 0
                            ? ($summary['collected_today'] / ($summary['total_due'] + $summary['collected_today'])) * 100
                            : 0;
                    @endphp
                    {{ number_format($collectionRate, 1) }}%
                </h3>
                <small class="text-muted">This month</small>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body-custom">
        <form action="{{ route('treasurer.repayments.index') }}" method="GET" class="row g-3">
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-control" id="status" name="status">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                    <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option>
                </select>
            </div>

            <div class="col-md-2">
                <label for="date_from" class="form-label">From Date</label>
                <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
            </div>

            <div class="col-md-2">
                <label for="date_to" class="form-label">To Date</label>
                <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
            </div>

            <div class="col-md-3">
                <label for="loan_number" class="form-label">Loan Number</label>
                <input type="text" class="form-control" id="loan_number" name="loan_number"
                       value="{{ request('loan_number') }}" placeholder="Search loan number...">
            </div>

            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-2"></i> Filter
                </button>
            </div>

            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <a href="{{ route('treasurer.repayments.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Repayments Table -->
<div class="card-custom">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Loan Repayments</h5>
        <div>
            <span class="badge bg-info me-2">Total: {{ $repayments->total() }}</span>
            <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Print
            </button>
        </div>
    </div>
    <div class="card-body-custom">
        @if($repayments->count() > 0)
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>Loan #</th>
                        <th>Member</th>
                        <th>Installment #</th>
                        <th>Due Date</th>
                        <th>Due Amount</th>
                        <th>Paid Amount</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Payment Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($repayments as $repayment)
                    @php
                        $isOverdue = $repayment->status == 'pending' && $repayment->due_date < now();
                        $daysOverdue = $isOverdue ? now()->diffInDays($repayment->due_date) : 0;
                    @endphp
                    <tr class="{{ $isOverdue ? 'table-warning' : '' }}">
                        <td>
                            <a href="{{ route('member.loans.show', $repayment->loan_id) }}"
                               class="text-primary" target="_blank">
                                {{ $repayment->loan->loan_number }}
                            </a>
                        </td>
                        <td>
                            <strong>{{ $repayment->loan->user->first_name }} {{ $repayment->loan->user->last_name }}</strong><br>
                            <small class="text-muted">{{ $repayment->loan->user->member_number }}</small>
                        </td>
                        <td>#{{ $repayment->installment_number }}</td>
                        <td>
                            {{ $repayment->due_date->format('M d, Y') }}
                            @if($isOverdue)
                            <br><small class="text-danger">{{ $daysOverdue }} days overdue</small>
                            @endif
                        </td>
                        <td class="text-warning">
                            <strong>UGX {{ number_format($repayment->due_amount, 0) }}</strong>
                        </td>
                        <td class="text-success">
                            <strong>UGX {{ number_format($repayment->paid_amount, 0) }}</strong>
                        </td>
                        <td>
                            UGX {{ number_format($repayment->due_amount - $repayment->paid_amount, 0) }}
                        </td>
                        <td>
                            @if($repayment->status == 'paid')
                            <span class="badge bg-success">Paid</span>
                            @elseif($repayment->status == 'partial')
                            <span class="badge bg-info">Partial</span>
                            @elseif($isOverdue)
                            <span class="badge bg-danger">Overdue</span>
                            @else
                            <span class="badge bg-warning">Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($repayment->payment_date)
                            {{ $repayment->payment_date->format('M d, Y') }}
                            @else
                            <span class="text-muted">Not paid</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                @if($repayment->status == 'pending')
                                <button class="btn btn-success"
                                        data-bs-toggle="modal"
                                        data-bs-target="#markPaidModal{{ $repayment->id }}"
                                        title="Mark as paid">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="btn btn-info"
                                        data-bs-toggle="modal"
                                        data-bs-target="#partialPaymentModal{{ $repayment->id }}"
                                        title="Partial payment">
                                    <i class="fas fa-percentage"></i>
                                </button>
                                @endif

                                @if($isOverdue)
                                <button class="btn btn-warning" title="Send reminder">
                                    <i class="fas fa-bell"></i>
                                </button>
                                @endif

                                <button class="btn btn-outline-secondary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailsModal{{ $repayment->id }}"
                                        title="View details">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>

                            <!-- Modals -->
                            @include('treasurer.repayments.modals.mark-paid', ['repayment' => $repayment])
                            @include('treasurer.repayments.modals.partial-payment', ['repayment' => $repayment])
                            @include('treasurer.repayments.modals.details', ['repayment' => $repayment])
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing {{ $repayments->firstItem() }} to {{ $repayments->lastItem() }} of {{ $repayments->total() }} entries
            </div>
            <div>
                {{ $repayments->links() }}
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-hand-holding-usd fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No repayments found</h5>
            <p class="text-muted">Adjust your filters or add new repayments</p>
        </div>
        @endif
    </div>
</div>

<!-- Bulk Actions -->
<div class="card-custom mt-4">
    <div class="card-header-custom">
        <h5 class="mb-0">Bulk Actions</h5>
    </div>
    <div class="card-body-custom">
        <div class="row g-3">
            <div class="col-md-4">
                <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#bulkRemindersModal">
                    <i class="fas fa-bell me-2"></i> Send Bulk Reminders
                </button>
            </div>
            <div class="col-md-4">
                <a href="{{ route('treasurer.repayments.schedule') }}" class="btn btn-outline-info w-100">
                    <i class="fas fa-calendar me-2"></i> View Repayment Schedule
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('treasurer.repayments.statistics') }}" class="btn btn-outline-success w-100">
                    <i class="fas fa-chart-bar me-2"></i> View Statistics
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Reminders Modal -->
<div class="modal fade" id="bulkRemindersModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Bulk Reminders</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('treasurer.repayments.bulk.reminders') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="bulkMessage" class="form-label">Message</label>
                        <textarea class="form-control" id="bulkMessage" name="message" rows="4" required
                                  placeholder="Enter reminder message..."></textarea>
                    </div>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        This will send reminders to all members with overdue repayments.
                    </div>
                    <input type="hidden" name="repayment_ids" id="bulkRepaymentIds">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send Reminders</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Select all overdue repayments for bulk actions
    document.addEventListener('DOMContentLoaded', function() {
        const overdueIds = [];
        @foreach($repayments as $repayment)
            @if($repayment->status == 'pending' && $repayment->due_date < now())
                overdueIds.push({{ $repayment->id }});
            @endif
        @endforeach

        document.getElementById('bulkRepaymentIds').value = overdueIds.join(',');
    });
</script>
@endpush
