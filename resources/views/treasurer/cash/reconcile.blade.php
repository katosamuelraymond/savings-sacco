@extends('layouts.app')

@section('title', 'Cash Reconciliation')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">Cash Reconciliation</h1>
                <p class="page-subtitle mb-0">Daily cash count and reconciliation</p>
            </div>
            <div>
                <button class="btn btn-success-custom" data-bs-toggle="modal" data-bs-target="#newReconciliationModal">
                    <i class="fas fa-plus-circle me-2"></i> New Reconciliation
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Reconciliation Form -->
<div class="card-custom mb-4">
    <div class="card-header-custom">
        <h5 class="mb-0">Cash Reconciliation for {{ $date }}</h5>
    </div>
    <div class="card-body-custom">
        <form action="{{ route('treasurer.cash.reconcile') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date" value="{{ $date }}">
            </div>
            <div class="col-md-3">
                <label for="drawer_id" class="form-label">Cash Drawer</label>
                <select class="form-control" id="drawer_id" name="drawer_id">
                    <option value="">All Drawers</option>
                    @foreach($cashDrawers as $drawer)
                    <option value="{{ $drawer->id }}" {{ $selectedDrawer && $selectedDrawer->id == $drawer->id ? 'selected' : '' }}>
                        {{ $drawer->drawer_name }} ({{ $drawer->assignedUser->name ?? 'Unassigned' }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-2"></i> Filter
                </button>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <button type="button" class="btn btn-success-custom w-100" onclick="window.location.reload()">
                    <i class="fas fa-sync-alt me-2"></i> Refresh
                </button>
            </div>
        </form>

        @if($selectedDrawer)
        <div class="row">
            <!-- Cash Summary -->
            <div class="col-lg-6 mb-4">
                <div class="card-custom h-100">
                    <div class="card-header-custom">
                        <h6 class="mb-0">Cash Summary</h6>
                    </div>
                    <div class="card-body-custom">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Opening Balance:</strong></td>
                                    <td class="text-end">UGX {{ number_format($selectedDrawer->opening_balance, 0) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Cash In (Deposits):</strong></td>
                                    <td class="text-end text-success">UGX {{ number_format($cashIn ?? 0, 0) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Cash Out (Withdrawals):</strong></td>
                                    <td class="text-end text-danger">UGX {{ number_format($cashOut ?? 0, 0) }}</td>
                                </tr>
                                <tr class="table-active">
                                    <td><strong>Expected Balance:</strong></td>
                                    <td class="text-end fw-bold">
                                        UGX {{ number_format(($selectedDrawer->opening_balance + ($cashIn ?? 0) - ($cashOut ?? 0)), 0) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Actual Balance:</strong></td>
                                    <td class="text-end">
                                        <input type="number" class="form-control form-control-sm text-end"
                                               id="actualBalance"
                                               value="{{ $selectedDrawer->current_balance }}">
                                    </td>
                                </tr>
                                <tr class="{{ ($selectedDrawer->current_balance - ($selectedDrawer->opening_balance + ($cashIn ?? 0) - ($cashOut ?? 0))) != 0 ? 'table-warning' : 'table-success' }}">
                                    <td><strong>Variance:</strong></td>
                                    <td class="text-end fw-bold" id="varianceDisplay">
                                        UGX {{ number_format($selectedDrawer->current_balance - ($selectedDrawer->opening_balance + ($cashIn ?? 0) - ($cashOut ?? 0)), 0) }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cash Transactions -->
            <div class="col-lg-6 mb-4">
                <div class="card-custom h-100">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Cash Transactions</h6>
                        <small class="text-muted">{{ $cashTransactions->count() ?? 0 }} transactions</small>
                    </div>
                    <div class="card-body-custom" style="max-height: 300px; overflow-y: auto;">
                        @if($cashTransactions && $cashTransactions->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($cashTransactions as $transaction)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <small class="text-muted">{{ $transaction->transaction_date->format('H:i') }}</small>
                                        <div class="fw-bold">{{ $transaction->user->first_name }} {{ $transaction->user->last_name }}</div>
                                        <small>{{ $transaction->transaction_type == 'deposit' ? 'Deposit' : 'Withdrawal' }}</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="{{ $transaction->transaction_type == 'deposit' ? 'text-success' : 'text-danger' }}">
                                            UGX {{ number_format($transaction->amount, 0) }}
                                        </div>
                                        <small class="text-muted">{{ $transaction->reference_number }}</small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-money-bill-wave fa-2x text-muted mb-3"></i>
                            <p class="text-muted">No cash transactions</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Reconciliation Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-between">
                    <div>
                        <button class="btn btn-outline-secondary" onclick="calculateVariance()">
                            <i class="fas fa-calculator me-2"></i> Calculate Variance
                        </button>
                    </div>
                    <div>
                        <button class="btn btn-success-custom" data-bs-toggle="modal" data-bs-target="#submitReconciliationModal">
                            <i class="fas fa-check-circle me-2"></i> Submit Reconciliation
                        </button>
                        <button class="btn btn-danger">
                            <i class="fas fa-times-circle me-2"></i> Report Discrepancy
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-cash-register fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Select a cash drawer to view reconciliation</h5>
            <p class="text-muted">Or open a new cash drawer to start operations</p>
        </div>
        @endif
    </div>
</div>

<!-- Recent Reconciliations -->
@if($selectedDrawer)
<div class="card-custom">
    <div class="card-header-custom">
        <h5 class="mb-0">Recent Reconciliations</h5>
    </div>
    <div class="card-body-custom">
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Opening Balance</th>
                        <th>Closing Balance</th>
                        <th>Expected Balance</th>
                        <th>Variance</th>
                        <th>Status</th>
                        <th>Verified By</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $reconciliations = \App\Models\CashReconciliation::where('cash_drawer_id', $selectedDrawer->id)
                            ->orderBy('reconciliation_date', 'desc')
                            ->take(10)
                            ->get();
                    @endphp
                    @foreach($reconciliations as $reconciliation)
                    <tr>
                        <td>{{ $reconciliation->reconciliation_date->format('M d, Y') }}</td>
                        <td>UGX {{ number_format($reconciliation->opening_balance, 0) }}</td>
                        <td>UGX {{ number_format($reconciliation->closing_balance, 0) }}</td>
                        <td>UGX {{ number_format($reconciliation->expected_balance, 0) }}</td>
                        <td class="{{ $reconciliation->variance == 0 ? 'text-success' : 'text-danger' }}">
                            UGX {{ number_format($reconciliation->variance, 0) }}
                        </td>
                        <td>
                            <span class="badge bg-{{ $reconciliation->status == 'verified' ? 'success' : 'warning' }}">
                                {{ ucfirst($reconciliation->status) }}
                            </span>
                        </td>
                        <td>{{ $reconciliation->verifier->name ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Modals -->
@include('treasurer.cash.modals.new-reconciliation')
@include('treasurer.cash.modals.submit-reconciliation')
@endsection

@push('scripts')
<script>
    function calculateVariance() {
        const opening = {{ $selectedDrawer ? $selectedDrawer->opening_balance : 0 }};
        const cashIn = {{ $cashIn ?? 0 }};
        const cashOut = {{ $cashOut ?? 0 }};
        const actual = parseFloat(document.getElementById('actualBalance').value) || 0;

        const expected = opening + cashIn - cashOut;
        const variance = actual - expected;

        document.getElementById('varianceDisplay').textContent = 'UGX ' + variance.toLocaleString();

        // Highlight row
        const varianceRow = document.querySelector('tr.table-warning, tr.table-success');
        varianceRow.className = variance != 0 ? 'table-warning' : 'table-success';
    }

    document.getElementById('actualBalance').addEventListener('input', calculateVariance);
</script>
@endpush
