@extends('layouts.app')

@section('title', 'Expense Management')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">Expense Management</h1>
                <p class="page-subtitle mb-0">Track and manage organizational expenses</p>
            </div>
            <div>
                <a href="{{ route('treasurer.expenses.create') }}" class="btn btn-success-custom">
                    <i class="fas fa-plus-circle me-2"></i> New Expense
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
                <h6 class="text-muted">Total Expenses</h6>
                <h3 class="text-danger">UGX {{ number_format($summary['total'] ?? 0, 0) }}</h3>
                <small class="text-muted">All time</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <h6 class="text-muted">Pending Approval</h6>
                <h3 class="text-warning">UGX {{ number_format($summary['pending_approval'] ?? 0, 0) }}</h3>
                <small class="text-muted">Awaiting approval</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <h6 class="text-muted">Approved</h6>
                <h3 class="text-info">UGX {{ number_format($summary['approved'] ?? 0, 0) }}</h3>
                <small class="text-muted">Ready for payment</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <h6 class="text-muted">Paid</h6>
                <h3 class="text-success">UGX {{ number_format($summary['paid'] ?? 0, 0) }}</h3>
                <small class="text-muted">Payment completed</small>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body-custom">
        <form action="{{ route('treasurer.expenses.index') }}" method="GET" class="row g-3">
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-control" id="status" name="status">
                    <option value="">All Status</option>
                    @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="category_id" class="form-label">Category</label>
                <select class="form-control" id="category_id" name="category_id">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label for="priority" class="form-label">Priority</label>
                <select class="form-control" id="priority" name="priority">
                    <option value="">All Priorities</option>
                    @foreach($priorities as $priority)
                    <option value="{{ $priority }}" {{ request('priority') == $priority ? 'selected' : '' }}>
                        {{ ucfirst($priority) }}
                    </option>
                    @endforeach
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

            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-filter me-2"></i> Filter
                    </button>
                    <a href="{{ route('treasurer.expenses.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Expenses Table -->
<div class="card-custom">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Expenses</h5>
        <div>
            <span class="badge bg-info me-2">Total: {{ $expenses->total() }}</span>
            <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Print
            </button>
        </div>
    </div>
    <div class="card-body-custom">
        @if($expenses->count() > 0)
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>Expense #</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Paid To</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $expense)
                    <tr>
                        <td>
                            <strong>{{ $expense->expense_number }}</strong><br>
                            <small class="text-muted">{{ $expense->payment_method }}</small>
                        </td>
                        <td>{{ $expense->expense_date->format('M d, Y') }}</td>
                        <td>{{ $expense->category->name }}</td>
                        <td>{{ Str::limit($expense->description, 40) }}</td>
                        <td class="text-danger">
                            <strong>UGX {{ number_format($expense->amount, 0) }}</strong>
                        </td>
                        <td>{{ Str::limit($expense->paid_to, 20) }}</td>
                        <td>{!! $expense->getPriorityBadge() !!}</td>
                        <td>{!! $expense->getStatusBadge() !!}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('treasurer.expenses.show', $expense) }}"
                                   class="btn btn-outline-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if($expense->status == 'pending_approval' && auth()->user()->can('approve', $expense))
                                <button class="btn btn-success"
                                        data-bs-toggle="modal"
                                        data-bs-target="#approveModal{{ $expense->id }}"
                                        title="Approve">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="btn btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#rejectModal{{ $expense->id }}"
                                        title="Reject">
                                    <i class="fas fa-times"></i>
                                </button>
                                @endif

                                @if($expense->status == 'approved')
                                <button class="btn btn-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#markPaidModal{{ $expense->id }}"
                                        title="Mark as paid">
                                    <i class="fas fa-money-bill"></i>
                                </button>
                                @endif

                                @if($expense->receipt_path)
                                <a href="{{ route('treasurer.expenses.download.receipt', $expense) }}"
                                   class="btn btn-outline-secondary" title="Download receipt">
                                    <i class="fas fa-download"></i>
                                </a>
                                @endif
                            </div>

                            <!-- Modals -->
                            @include('treasurer.expenses.modals.approve', ['expense' => $expense])
                            @include('treasurer.expenses.modals.reject', ['expense' => $expense])
                            @include('treasurer.expenses.modals.mark-paid', ['expense' => $expense])
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing {{ $expenses->firstItem() }} to {{ $expenses->lastItem() }} of {{ $expenses->total() }} entries
            </div>
            <div>
                {{ $expenses->links() }}
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No expenses found</h5>
            <p class="text-muted">Create your first expense or adjust your filters</p>
        </div>
        @endif
    </div>
</div>

<!-- Budget Monitor Link -->
<div class="card-custom mt-4">
    <div class="card-body-custom text-center">
        <h5 class="mb-3">Budget Monitoring</h5>
        <p class="text-muted mb-4">Track your expenses against allocated budgets</p>
        <a href="{{ route('treasurer.expenses.budgets.monitor') }}" class="btn btn-info">
            <i class="fas fa-chart-pie me-2"></i> View Budget Monitor
        </a>
    </div>
</div>
@endsection
