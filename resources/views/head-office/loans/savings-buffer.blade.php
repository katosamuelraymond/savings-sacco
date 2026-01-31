@extends('layouts.app')

@section('title', 'Loan Savings Buffer')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.show', $loan->id) }}">{{ $loan->loan_number }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Savings Buffer</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-piggy-bank me-2"></i>Loan Savings Buffer
            </h1>
            <div>
                <a href="{{ route('head-office.loans.show', $loan->id) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Loan
                </a>
            </div>
        </div>
        <p class="text-muted mb-0">Loan Number: {{ $loan->loan_number }} | Member: {{ $loan->member->full_name }}</p>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>Buffer Summary
                </h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <h2 class="text-primary">{{ number_format($loan->total_forced_savings, 2) }} UGX</h2>
                    <p class="text-muted mb-0">Total Savings Buffer</p>
                </div>

                <div class="row">
                    <div class="col-6">
                        <div class="border rounded p-3 mb-3">
                            <h5 class="mb-1">{{ number_format($loan->monthly_installment * 0.05, 2) }}</h5>
                            <small class="text-muted">Monthly Buffer</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3 mb-3">
                            <h5 class="mb-1">{{ $loan->installments_paid }}</h5>
                            <small class="text-muted">Installments Paid</small>
                        </div>
                    </div>
                </div>

                <div class="progress mb-3" style="height: 20px;">
                    @php
                        $bufferProgress = $loan->total_forced_savings > 0 ?
                            ($loan->total_forced_savings / ($loan->monthly_installment * 0.05 * $loan->term_months)) * 100 : 0;
                    @endphp
                    <div class="progress-bar bg-success" role="progressbar"
                         style="width: {{ $bufferProgress }}%">
                        {{ round($bufferProgress, 1) }}%
                    </div>
                </div>
                <small class="text-muted">Buffer Accumulation Progress</small>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    Buffer Transactions
                </h5>
            </div>
            <div class="card-body">
                @if($transactions->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Transactions Found</h5>
                    <p class="text-muted">No savings buffer transactions recorded for this loan.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Transaction Type</th>
                                <th>Amount</th>
                                <th>Before Balance</th>
                                <th>After Balance</th>
                                <th>Processed By</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $transaction->transaction_type == 'credit' ? 'success' : ($transaction->transaction_type == 'debit' ? 'danger' : 'info') }}">
                                        {{ ucfirst($transaction->transaction_type) }}
                                    </span>
                                </td>
                                <td>{{ number_format($transaction->amount, 2) }} UGX</td>
                                <td>{{ number_format($transaction->balance_before, 2) }} UGX</td>
                                <td>{{ number_format($transaction->balance_after, 2) }} UGX</td>
                                <td>{{ $transaction->processor->full_name ?? 'N/A' }}</td>
                                <td>{{ $transaction->notes ?? 'N/A' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $transactions->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Usage Statistics -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Buffer Usage Statistics
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-primary mb-1">{{ number_format($transactions->where('transaction_type', 'credit')->sum('amount'), 2) }}</h4>
                            <small class="text-muted">Total Credits</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-danger mb-1">{{ number_format($transactions->where('transaction_type', 'debit')->sum('amount'), 2) }}</h4>
                            <small class="text-muted">Total Debits</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-success mb-1">{{ number_format($loan->total_forced_savings, 2) }}</h4>
                            <small class="text-muted">Current Balance</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <h4 class="text-info mb-1">{{ $transactions->count() }}</h4>
                            <small class="text-muted">Total Transactions</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
