{{-- resources/views/member/contributions/index.blade.php --}}
@extends('layouts.app')

@section('title', 'My Contributions')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">My Contributions</h1>
                <p class="page-subtitle mb-0">Manage your savings contributions and withdrawals</p>
            </div>
            <div>
                <a href="{{ route('member.savings.create') }}" class="btn btn-success-custom">
                    <i class="fas fa-plus-circle me-2"></i> New Transaction
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <div class="avatar avatar-lg bg-success bg-opacity-10 rounded-circle p-3 d-inline-flex mb-3">
                    <i class="fas fa-piggy-bank text-success" style="font-size: 1.5rem;"></i>
                </div>
                <h4 class="mb-2">UGX {{ number_format($totalDeposits ?? 0, 0) }}</h4>
                <p class="text-muted mb-0">Total Deposits</p>
                <small class="text-success">
                    <i class="fas fa-check-circle me-1"></i> Verified only
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <div class="avatar avatar-lg bg-info bg-opacity-10 rounded-circle p-3 d-inline-flex mb-3">
                    <i class="fas fa-hand-holding-usd text-info" style="font-size: 1.5rem;"></i>
                </div>
                <h4 class="mb-2">UGX {{ number_format($totalWithdrawals ?? 0, 0) }}</h4>
                <p class="text-muted mb-0">Total Withdrawals</p>
                <small class="text-info">
                    <i class="fas fa-check-circle me-1"></i> Verified withdrawals
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <div class="avatar avatar-lg bg-warning bg-opacity-10 rounded-circle p-3 d-inline-flex mb-3">
                    <i class="fas fa-clock text-warning" style="font-size: 1.5rem;"></i>
                </div>
                <h4 class="mb-2">{{ $pendingRequests ?? 0 }}</h4>
                <p class="text-muted mb-0">Pending Requests</p>
                <small class="text-warning">
                    <i class="fas fa-hourglass-half me-1"></i> Awaiting approval
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body-custom">
        <form action="{{ route('member.savings.index') }}" method="GET" id="filterForm">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Transaction Type</label>
                    <select name="type" class="form-select" onchange="this.form.submit()">
                        <option value="">All Types</option>
                        <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>Deposit</option>
                        <option value="withdrawal" {{ request('type') == 'withdrawal' ? 'selected' : '' }}>Withdrawal</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" onchange="this.form.submit()">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex justify-content-between">
                        <button type="button" onclick="window.location='{{ route('member.savings.index') }}'" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i> Clear Filters
                        </button>
                        <a href="{{ route('member.savings.history') }}" class="btn btn-outline-primary">
                            <i class="fas fa-history me-1"></i> View Full History
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Contributions Table -->
<div class="card-custom">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Recent Transactions</h5>
        <div>
            <span class="badge bg-success">Deposits</span>
            <span class="badge bg-warning ms-2">Withdrawals</span>
        </div>
    </div>
    <div class="card-body-custom">
        @if($savings->count() > 0)
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Reference</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Status</th>
                        <th>Actions</th>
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
                        <td class="{{ $saving->transaction_type == 'deposit' ? 'text-success' : 'text-danger' }}">
                            UGX {{ number_format($saving->amount, 0) }}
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
                            <div class="btn-group btn-group-sm">
                                @if($saving->status == 'pending')
                                <button type="button" class="btn btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#cancelModal{{ $saving->id }}">
                                    <i class="fas fa-times"></i>
                                </button>

                                <!-- Cancel Modal -->
                                <div class="modal fade" id="cancelModal{{ $saving->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Cancel Request</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to cancel this {{ $saving->transaction_type }} request?</p>
                                                <p><strong>Amount:</strong> UGX {{ number_format($saving->amount, 0) }}</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form action="{{ route('member.savings.destroy', $saving) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                                    <button type="submit" class="btn btn-danger">Yes, Cancel</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <a href="{{ route('member.savings.show', $saving) }}" class="btn btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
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
            <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">No transactions found</h5>
            <p class="text-muted mb-4">You haven't made any contributions or withdrawals yet.</p>
            <a href="{{ route('member.savings.create') }}" class="btn btn-success-custom">
                <i class="fas fa-plus-circle me-2"></i> Make Your First Contribution
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Current Balance -->
<div class="card-custom mt-4">
    <div class="card-body-custom">
        <div class="row">
            <div class="col-md-8">
                <h5 class="mb-2">Current Savings Balance</h5>
                <h2 class="text-success mb-0">UGX {{ number_format($user->savings_balance ?? 0, 0) }}</h2>
                <p class="text-muted mb-0 mt-2">
                    <i class="fas fa-info-circle me-1"></i>
                    This is your available balance after all verified transactions
                </p>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-grid gap-2">
                    <a href="{{ route('member.savings.create') }}" class="btn btn-success-custom">
                        <i class="fas fa-plus-circle me-2"></i> Make Deposit
                    </a>
                    <a href="{{ route('member.savings.history') }}" class="btn btn-outline-primary">
                        <i class="fas fa-download me-2"></i> Download Statement
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-submit form on filter changes
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const filterInputs = filterForm.querySelectorAll('select, input[type="date"]');

        filterInputs.forEach(input => {
            input.addEventListener('change', function() {
                filterForm.submit();
            });
        });
    });
</script>
@endpush
