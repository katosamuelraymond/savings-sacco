{{-- resources/views/member/contributions/request.blade.php --}}
@extends('layouts.app')

@section('title', 'New Contribution Request')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">New Transaction Request</h5>
            </div>
            <div class="card-body-custom">
                @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                </div>
                @endif

                <form action="{{ route('member.savings.store') }}" method="POST" id="transactionForm">
                    @csrf

                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Select Transaction Type</h6>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="transaction_type"
                                           id="deposit" value="deposit" checked>
                                    <label class="form-check-label" for="deposit">
                                        <i class="fas fa-plus-circle me-1 text-success"></i> Deposit
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="transaction_type"
                                           id="withdrawal" value="withdrawal">
                                    <label class="form-check-label" for="withdrawal">
                                        <i class="fas fa-minus-circle me-1 text-warning"></i> Withdrawal
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Current Balance Display -->
                    <div class="alert alert-info mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-piggy-bank me-2"></i>
                                <strong>Current Balance:</strong> UGX {{ number_format($user->savings_balance ?? 0, 0) }}
                            </div>
                            <div id="withdrawalLimit" class="d-none">
                                <strong>Max Withdrawal:</strong> <span id="maxWithdrawalAmount">UGX 0</span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- Amount -->
                        <div class="col-md-6">
                            <label for="amount" class="form-label">Amount (UGX) *</label>
                            <div class="input-group">
                                <span class="input-group-text">UGX</span>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror"
                                       id="amount" name="amount" min="1000" step="1000"
                                       placeholder="Enter amount" value="{{ old('amount') }}" required>
                                @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Minimum amount: UGX 1,000</small>
                        </div>

                        <!-- Transaction Date -->
                        <div class="col-md-6">
                            <label for="transaction_date" class="form-label">Transaction Date *</label>
                            <input type="date" class="form-control @error('transaction_date') is-invalid @enderror"
                                   id="transaction_date" name="transaction_date"
                                   value="{{ old('transaction_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                            @error('transaction_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Payment Method -->
                        <div class="col-md-6">
                            <label for="payment_method" class="form-label">Payment Method *</label>
                            <select class="form-select @error('payment_method') is-invalid @enderror"
                                    id="payment_method" name="payment_method" required>
                                <option value="">Select method</option>
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                <option value="mobile_money" {{ old('payment_method') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                            </select>
                            @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Reference Number -->
                        <div class="col-md-6">
                            <label for="reference_number" class="form-label">Reference Number (Optional)</label>
                            <input type="text" class="form-control @error('reference_number') is-invalid @enderror"
                                   id="reference_number" name="reference_number"
                                   placeholder="e.g., TRX123456" value="{{ old('reference_number') }}">
                            @error('reference_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Leave blank to auto-generate</small>
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label for="description" class="form-label">Description (Optional)</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="3"
                                      placeholder="Enter transaction description">{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="form-check mt-4 mb-3">
                        <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox"
                               id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            I confirm that the information provided is accurate and complete.
                            I understand that this request will be reviewed by the treasurer before processing.
                        </label>
                        @error('terms')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('member.savings.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Contributions
                        </a>
                        <button type="submit" class="btn btn-success-custom">
                            <i class="fas fa-paper-plane me-2"></i> Submit Request
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Important Notes -->
        <div class="card-custom mt-4">
            <div class="card-body-custom">
                <h6 class="mb-3"><i class="fas fa-info-circle me-2 text-info"></i> Important Information</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Deposits:</strong> Will be added to your savings balance once verified by the treasurer
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Withdrawals:</strong> Must not exceed your current savings balance
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Processing:</strong> Requests are typically processed within 24-48 hours
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Verification:</strong> You may be required to provide proof of payment
                    </li>
                    <li>
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Contact:</strong> For urgent inquiries, please contact the treasurer
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const depositRadio = document.getElementById('deposit');
        const withdrawalRadio = document.getElementById('withdrawal');
        const amountInput = document.getElementById('amount');
        const withdrawalLimitDiv = document.getElementById('withdrawalLimit');
        const maxWithdrawalSpan = document.getElementById('maxWithdrawalAmount');
        const currentBalance = {{ $user->savings_balance ?? 0 }};

        // Update max withdrawal amount
        function updateWithdrawalLimit() {
            if (withdrawalRadio.checked) {
                withdrawalLimitDiv.classList.remove('d-none');
                maxWithdrawalSpan.textContent = 'UGX ' + currentBalance.toLocaleString();
                amountInput.max = currentBalance;
            } else {
                withdrawalLimitDiv.classList.add('d-none');
                amountInput.removeAttribute('max');
            }
        }

        // Check amount validity for withdrawals
        function checkAmount() {
            if (withdrawalRadio.checked && amountInput.value) {
                const amount = parseFloat(amountInput.value);
                if (amount > currentBalance) {
                    amountInput.setCustomValidity('Amount exceeds available balance');
                } else {
                    amountInput.setCustomValidity('');
                }
            } else {
                amountInput.setCustomValidity('');
            }
        }

        // Event listeners
        depositRadio.addEventListener('change', updateWithdrawalLimit);
        withdrawalRadio.addEventListener('change', updateWithdrawalLimit);
        amountInput.addEventListener('input', checkAmount);

        // Set max date to today
        document.getElementById('transaction_date').max = new Date().toISOString().split('T')[0];

        // Auto-generate reference number if empty
        const referenceInput = document.getElementById('reference_number');
        const form = document.getElementById('transactionForm');

        form.addEventListener('submit', function(e) {
            if (!referenceInput.value.trim()) {
                const prefix = depositRadio.checked ? 'DEP-' : 'WDL-';
                const timestamp = Date.now().toString().slice(-6);
                referenceInput.value = prefix + timestamp;
            }

            // Validate amount for withdrawals
            if (withdrawalRadio.checked) {
                const amount = parseFloat(amountInput.value);
                if (amount > currentBalance) {
                    e.preventDefault();
                    alert('Withdrawal amount cannot exceed your current balance of UGX ' + currentBalance.toLocaleString());
                    return false;
                }
            }
        });

        // Initialize
        updateWithdrawalLimit();
    });
</script>
@endpush
