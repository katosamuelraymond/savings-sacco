{{-- resources/views/treasurer/contributions/verify.blade.php --}}
@extends('layouts.app')

@section('title', 'Verify Transactions')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">Verify Transactions</h1>
                <p class="page-subtitle mb-0">Review and verify pending savings transactions</p>
            </div>
            <div>
                <a href="{{ route('treasurer.savings.record') }}" class="btn btn-success-custom">
                    <i class="fas fa-plus-circle me-2"></i> Record Manual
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
                <div class="avatar avatar-lg bg-warning bg-opacity-10 rounded-circle p-3 d-inline-flex mb-3">
                    <i class="fas fa-clock text-warning" style="font-size: 1.5rem;"></i>
                </div>
                <h4 class="mb-2">{{ $pendingSavings->total() ?? 0 }}</h4>
                <p class="text-muted mb-0">Pending Transactions</p>
                <small class="text-warning">
                    <i class="fas fa-hourglass-half me-1"></i> Awaiting verification
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <div class="avatar avatar-lg bg-success bg-opacity-10 rounded-circle p-3 d-inline-flex mb-3">
                    <i class="fas fa-piggy-bank text-success" style="font-size: 1.5rem;"></i>
                </div>
                <h4 class="mb-2">UGX {{ number_format($pendingDeposits ?? 0, 0) }}</h4>
                <p class="text-muted mb-0">Pending Deposits</p>
                <small class="text-success">
                    <i class="fas fa-arrow-up me-1"></i> To be added
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <div class="avatar avatar-lg bg-danger bg-opacity-10 rounded-circle p-3 d-inline-flex mb-3">
                    <i class="fas fa-hand-holding-usd text-danger" style="font-size: 1.5rem;"></i>
                </div>
                <h4 class="mb-2">UGX {{ number_format($pendingWithdrawals ?? 0, 0) }}</h4>
                <p class="text-muted mb-0">Pending Withdrawals</p>
                <small class="text-danger">
                    <i class="fas fa-arrow-down me-1"></i> To be deducted
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-custom mb-4">
    <div class="card-body-custom">
        <form action="{{ route('treasurer.savings.verify') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="type" class="form-label">Transaction Type</label>
                <select class="form-control" id="type" name="type">
                    <option value="">All Types</option>
                    <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>Deposits</option>
                    <option value="withdrawal" {{ request('type') == 'withdrawal' ? 'selected' : '' }}>Withdrawals</option>
                </select>
            </div>

            <div class="col-md-3">
                <label for="date_from" class="form-label">From Date</label>
                <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
            </div>

            <div class="col-md-3">
                <label for="date_to" class="form-label">To Date</label>
                <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-filter me-2"></i> Filter
                    </button>
                    <a href="{{ route('treasurer.savings.verify') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Pending Transactions Table -->
<div class="card-custom">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Pending Transactions</h5>
        <div>
            <span class="badge bg-success">Deposits</span>
            <span class="badge bg-warning ms-2">Withdrawals</span>
        </div>
    </div>
    <div class="card-body-custom">
        @if($pendingSavings->count() > 0)
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Payment Method</th>
                        <th>Description</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingSavings as $saving)
                    <tr>
                        <td>
                            <strong>{{ $saving->user->first_name }} {{ $saving->user->last_name }}</strong><br>
                            <small class="text-muted">{{ $saving->user->member_number }}</small>
                        </td>
                        <td>
                            @if($saving->transaction_type == 'deposit')
                            <span class="badge bg-success">Deposit</span>
                            @else
                            <span class="badge bg-warning">Withdrawal</span>
                            @endif
                        </td>
                        <td class="{{ $saving->transaction_type == 'deposit' ? 'text-success' : 'text-danger' }}">
                            <strong>UGX {{ number_format($saving->amount, 0) }}</strong><br>
                            <small class="text-muted">Balance: UGX {{ number_format($saving->user->savings_balance, 0) }}</small>
                        </td>
                        <td>{{ $saving->transaction_date->format('M d, Y') }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $saving->payment_method)) }}</span>
                        </td>
                        <td>{{ $saving->description ?? 'No description' }}</td>
                        <td>
                            {{ $saving->created_at->format('M d, Y') }}<br>
                            <small class="text-muted">{{ $saving->created_at->format('h:i A') }}</small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <!-- Verify Button -->
                                <button type="button" class="btn btn-success verify-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#verifyModal"
                                        data-id="{{ $saving->id }}"
                                        data-member="{{ $saving->user->first_name }} {{ $saving->user->last_name }}"
                                        data-type="{{ $saving->transaction_type == 'deposit' ? 'Deposit' : 'Withdrawal' }}"
                                        data-transaction-type="{{ $saving->transaction_type }}"
                                        data-amount="UGX {{ number_format($saving->amount, 0) }}"
                                        data-date="{{ $saving->transaction_date->format('M d, Y') }}"
                                        data-current-payment-method="{{ $saving->payment_method }}">
                                    <i class="fas fa-check"></i>
                                </button>

                                <!-- Reject Button -->
                                <button type="button" class="btn btn-danger reject-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#rejectModal"
                                        data-id="{{ $saving->id }}"
                                        data-member="{{ $saving->user->first_name }} {{ $saving->user->last_name }}"
                                        data-type="{{ $saving->transaction_type == 'deposit' ? 'Deposit' : 'Withdrawal' }}"
                                        data-amount="UGX {{ number_format($saving->amount, 0) }}">
                                    <i class="fas fa-times"></i>
                                </button>

                                <!-- View Details Button -->
                                <a href="{{ route('member.savings.show', $saving) }}" class="btn btn-info" target="_blank">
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
                Showing {{ $pendingSavings->firstItem() }} to {{ $pendingSavings->lastItem() }} of {{ $pendingSavings->total() }} entries
            </div>
            <div>
                {{ $pendingSavings->links() }}
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
            <h5 class="text-success">No pending transactions</h5>
            <p class="text-muted mb-4">All transactions have been verified.</p>
            <a href="{{ route('treasurer.dashboard') }}" class="btn btn-success-custom">
                <i class="fas fa-tachometer-alt me-2"></i> Return to Dashboard
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Verify Modal -->
<div class="modal fade" id="verifyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verify Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="verifyForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to verify this transaction?</p>
                    <div class="alert alert-info" id="verifyDetails">
                        <strong>Details:</strong><br>
                        Member: <span id="verifyMember"></span><br>
                        Type: <span id="verifyType"></span><br>
                        Amount: <span id="verifyAmount"></span><br>
                        Date: <span id="verifyDate"></span><br>
                        Current Payment Method: <span id="currentPaymentMethod"></span>
                    </div>

                    <!-- Payment method field for withdrawals -->
                    <div id="paymentMethodField" style="display: none;">
                        <div class="mb-3">
                            <label for="actual_payment_method" class="form-label">Payment Method *</label>
                            <select class="form-control" id="actual_payment_method" name="actual_payment_method">
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="mobile_money">Mobile Money</option>
                            </select>
                            <small class="text-muted">If different from member's selected method</small>
                        </div>
                        <div class="mb-3">
                            <label for="payment_reference" class="form-label">Payment Reference (Optional)</label>
                            <input type="text" class="form-control" id="payment_reference"
                                   name="payment_reference" placeholder="e.g., MTN-12345, Check #456">
                        </div>
                    </div>

                    <!-- For deposits, still allow notes -->
                    <div id="depositNotesField" style="display: none;">
                        <div class="mb-3">
                            <label for="verification_notes" class="form-label">Verification Notes (Optional)</label>
                            <textarea class="form-control" id="verification_notes"
                                      name="verification_notes" rows="2"
                                      placeholder="Any additional notes about this verification..."></textarea>
                        </div>
                    </div>

                    <input type="hidden" name="action" value="verify">
                    <input type="hidden" id="transactionTypeInput" name="transaction_type">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Yes, Verify</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Please provide a reason for rejecting this transaction:</p>
                    <div class="alert alert-warning mb-3" id="rejectDetails">
                        <strong>Details:</strong><br>
                        Member: <span id="rejectMember"></span><br>
                        Type: <span id="rejectType"></span><br>
                        Amount: <span id="rejectAmount"></span>
                    </div>
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Rejection Reason *</label>
                        <textarea class="form-control" id="rejection_reason"
                                  name="rejection_reason" rows="3" required
                                  placeholder="Enter reason for rejection..."></textarea>
                        <small class="text-muted">This will be sent to the member</small>
                    </div>
                    <input type="hidden" name="action" value="reject">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Transaction</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    .modal-backdrop {
        z-index: 1040 !important;
    }
    .modal {
        z-index: 1050 !important;
    }
    .table-custom td, .table-custom th {
        vertical-align: middle;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Verify button click handler
        document.querySelectorAll('.verify-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const transactionType = this.getAttribute('data-transaction-type'); // 'deposit' or 'withdrawal'
                const currentPaymentMethod = this.getAttribute('data-current-payment-method');

                const form = document.getElementById('verifyForm');
                form.action = "{{ route('treasurer.savings.verify.action', '') }}/" + id;

                // Populate modal details
                document.getElementById('verifyMember').textContent = this.getAttribute('data-member');
                document.getElementById('verifyType').textContent = this.getAttribute('data-type');
                document.getElementById('verifyAmount').textContent = this.getAttribute('data-amount');
                document.getElementById('verifyDate').textContent = this.getAttribute('data-date');
                document.getElementById('currentPaymentMethod').textContent = currentPaymentMethod.replace('_', ' ');
                document.getElementById('transactionTypeInput').value = transactionType;

                // Show/hide payment method field for withdrawals
                const paymentMethodField = document.getElementById('paymentMethodField');
                const depositNotesField = document.getElementById('depositNotesField');

                if (transactionType === 'withdrawal') {
                    paymentMethodField.style.display = 'block';
                    depositNotesField.style.display = 'block';
                    document.getElementById('actual_payment_method').required = true;
                    // Set default value to current payment method
                    document.getElementById('actual_payment_method').value = currentPaymentMethod;
                } else {
                    paymentMethodField.style.display = 'none';
                    depositNotesField.style.display = 'block';
                    document.getElementById('actual_payment_method').required = false;
                }

                // Reset form fields
                document.getElementById('verification_notes').value = '';
                document.getElementById('payment_reference').value = '';
            });
        });

        // Reject button click handler
        document.querySelectorAll('.reject-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const form = document.getElementById('rejectForm');
                form.action = "{{ route('treasurer.savings.verify.action', '') }}/" + id;

                // Clear previous rejection reason
                document.getElementById('rejection_reason').value = '';

                // Populate modal details
                document.getElementById('rejectMember').textContent = this.getAttribute('data-member');
                document.getElementById('rejectType').textContent = this.getAttribute('data-type');
                document.getElementById('rejectAmount').textContent = this.getAttribute('data-amount');
            });
        });

        // Reset modal when closed
        const verifyModal = document.getElementById('verifyModal');
        const rejectModal = document.getElementById('rejectModal');

        if (verifyModal) {
            verifyModal.addEventListener('hidden.bs.modal', function() {
                document.getElementById('verifyForm').action = '#';
                document.getElementById('verification_notes').value = '';
                document.getElementById('payment_reference').value = '';
            });
        }

        if (rejectModal) {
            rejectModal.addEventListener('hidden.bs.modal', function() {
                document.getElementById('rejectForm').action = '#';
                document.getElementById('rejection_reason').value = '';
            });
        }

        // Form validation before submit
        document.getElementById('verifyForm').addEventListener('submit', function(e) {
            const transactionType = document.getElementById('transactionTypeInput').value;
            const paymentMethod = document.getElementById('actual_payment_method');

            if (transactionType === 'withdrawal' && !paymentMethod.value) {
                e.preventDefault();
                alert('Payment method is required for withdrawal verification');
                paymentMethod.focus();
            }
        });
    });
</script>
@endpush
