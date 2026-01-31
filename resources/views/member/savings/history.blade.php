{{-- resources/views/member/contributions/history.blade.php --}}
@extends('layouts.app')

@section('title', 'Contribution History')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">Contribution History</h1>
                <p class="page-subtitle mb-0">Complete history of all your savings transactions</p>
            </div>
            <div>
                <a href="{{ route('member.savings.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Contributions
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body-custom">
        <form action="{{ route('member.savings.history') }}" method="GET" id="historyFilterForm">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Transaction Type</label>
                    <select name="type" class="form-select" onchange="this.form.submit()">
                        <option value="">All Types</option>
                        <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>Deposits</option>
                        <option value="withdrawal" {{ request('type') == 'withdrawal' ? 'selected' : '' }}>Withdrawals</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Year</label>
                    <select name="year" class="form-select" onchange="this.form.submit()">
                        <option value="">All Years</option>
                        @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Month</label>
                    <select name="month" class="form-select" onchange="this.form.submit()">
                        <option value="">All Months</option>
                        @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                        </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="button" onclick="window.location='{{ route('member.savings.history') }}'"
                                class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Clear
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Yearly Summary -->
@if(!empty($yearlySummary))
<div class="card-custom mb-4">
    <div class="card-header-custom">
        <h5 class="mb-0">Yearly Summary</h5>
    </div>
    <div class="card-body-custom">
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th class="text-end">Total Deposits</th>
                        <th class="text-end">Total Withdrawals</th>
                        <th class="text-end">Net Savings</th>
                        <th class="text-end">Growth</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $prevYearNet = 0;
                        $yearsArray = array_keys($yearlySummary);
                        sort($yearsArray);
                    @endphp

                    @foreach($yearsArray as $year)
                    @php
                        $summary = $yearlySummary[$year];
                        $growth = ($prevYearNet > 0) ? (($summary['net'] - $prevYearNet) / $prevYearNet) * 100 : 0;
                        $prevYearNet = $summary['net'];
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $year }}</strong>
                        </td>
                        <td class="text-end text-success">
                            <strong>UGX {{ number_format($summary['deposits'], 0) }}</strong>
                        </td>
                        <td class="text-end text-danger">
                            <strong>UGX {{ number_format($summary['withdrawals'], 0) }}</strong>
                        </td>
                        <td class="text-end">
                            <strong>UGX {{ number_format($summary['net'], 0) }}</strong>
                        </td>
                        <td class="text-end">
                            @if($growth > 0)
                            <span class="badge bg-success">
                                <i class="fas fa-arrow-up me-1"></i>{{ number_format($growth, 1) }}%
                            </span>
                            @elseif($growth < 0)
                            <span class="badge bg-danger">
                                <i class="fas fa-arrow-down me-1"></i>{{ number_format(abs($growth), 1) }}%
                            </span>
                            @else
                            <span class="badge bg-secondary">0%</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Transaction History -->
<div class="card-custom">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Transaction History</h5>
        <div>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="exportToPDF()">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </button>
        </div>
    </div>
    <div class="card-body-custom">
        @if($savings->count() > 0)
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0" id="historyTable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Ref #</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th class="text-end">Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Verified By</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($savings as $saving)
                    <tr>
                        <td>{{ $saving->transaction_date->format('M d, Y') }}</td>
                        <td>
                            <small class="text-muted">{{ $saving->reference_number }}</small>
                        </td>
                        <td>
                            @if($saving->transaction_type == 'deposit')
                            <span class="badge bg-success">Deposit</span>
                            @else
                            <span class="badge bg-warning">Withdrawal</span>
                            @endif
                        </td>
                        <td>
                            {{ $saving->description ?? ($saving->transaction_type == 'deposit' ? 'Savings Contribution' : 'Savings Withdrawal') }}
                            @if($saving->rejection_reason)
                            <br>
                            <small class="text-danger">
                                <i class="fas fa-times-circle me-1"></i> {{ $saving->rejection_reason }}
                            </small>
                            @endif
                        </td>
                        <td class="text-end {{ $saving->transaction_type == 'deposit' ? 'text-success' : 'text-danger' }}">
                            <strong>UGX {{ number_format($saving->amount, 0) }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $saving->payment_method)) }}</span>
                        </td>
                        <td>
                            @if($saving->status == 'verified')
                            <span class="badge bg-success">Verified</span>
                            @if($saving->verified_at)
                            <br>
                            <small class="text-muted">
                                {{ $saving->verified_at->format('M d, Y') }}
                            </small>
                            @endif
                            @elseif($saving->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                            @else
                            <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td>
                            @if($saving->verifiedBy)
                            {{ $saving->verifiedBy->name }}
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                @if(request()->hasAny(['type', 'year', 'month']))
                <tfoot>
                    <tr class="table-light">
                        <td colspan="4" class="text-end"><strong>Filtered Total:</strong></td>
                        <td class="text-end">
                            @php
                                $filteredDeposits = $savings->where('transaction_type', 'deposit')->sum('amount');
                                $filteredWithdrawals = $savings->where('transaction_type', 'withdrawal')->sum('amount');
                                $filteredNet = $filteredDeposits - $filteredWithdrawals;
                            @endphp
                            <div class="text-success">Deposits: UGX {{ number_format($filteredDeposits, 0) }}</div>
                            <div class="text-danger">Withdrawals: UGX {{ number_format($filteredWithdrawals, 0) }}</div>
                            <div class="text-primary">Net: UGX {{ number_format($filteredNet, 0) }}</div>
                        </td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Showing {{ $savings->firstItem() }} to {{ $savings->lastItem() }} of {{ $savings->total() }} entries
            </div>
            <div>
                {{ $savings->links() }}
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-history fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No transaction history found</h5>
            <p class="text-muted mb-4">Your transaction history will appear here.</p>
            <a href="{{ route('member.savings.create') }}" class="btn btn-success-custom">
                <i class="fas fa-plus-circle me-2"></i> Make Your First Contribution
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Export Section -->
<div class="card-custom mt-4">
    <div class="card-body-custom">
        <h5 class="mb-3"><i class="fas fa-download me-2"></i> Export Statement</h5>
        <div class="row">
            <div class="col-md-8">
                <p class="text-muted mb-0">
                    Download your contribution statement for record keeping or official purposes.
                </p>
            </div>
            <div class="col-md-4">
                <div class="d-grid gap-2">
                    <button type="button" onclick="exportToPDF()" class="btn btn-outline-danger">
                        <i class="fas fa-file-pdf me-2"></i> Export as PDF
                    </button>
                    <button type="button" onclick="exportToExcel()" class="btn btn-outline-success">
                        <i class="fas fa-file-excel me-2"></i> Export as Excel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function exportToPDF() {
        // In production, this would call an API endpoint
        alert('PDF export feature will be available soon. For now, you can print this page.');
        window.print();
    }

    function exportToExcel() {
        // In production, this would call an API endpoint
        alert('Excel export feature will be available soon.');
    }

    // Print page
    function printStatement() {
        window.print();
    }
</script>
@endpush
