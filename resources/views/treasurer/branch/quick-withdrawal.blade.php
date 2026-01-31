@extends('layouts.app')

@section('title', 'Quick Withdrawal')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title mb-1">Quick Withdrawal</h1>
                <p class="page-subtitle mb-0">Process member cash withdrawal</p>
            </div>
            <div>
                <a href="{{ route('treasurer.branch.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">Withdrawal Information</h5>
            </div>
            <div class="card-body-custom">
                <form id="withdrawalForm" method="POST" action="{{ route('treasurer.branch.process.transaction') }}">
                    @csrf
                    <input type="hidden" name="transaction_type" value="withdrawal">
                    <input type="hidden" name="source" value="branch">

                    <div class="mb-3">
                        <label for="member_id" class="form-label">Select Member *</label>
                        <select class="form-control select2" id="member_id" name="member_id" required>
                            <option value="">-- Search member by name, number or phone --</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">
                                    {{ $member->member_number }} - {{ $member->first_name }} {{ $member->last_name }}
                                    (Balance: UGX {{ number_format($member->savings_balance, 0) }})
                                </option>
                            @endforeach
                        </select>
                        <div id="memberInfo" class="mt-2" style="display: none;">
                            <div class="alert alert-info py-2">
                                <div class="row">
                                    <div class="col-md-6">
                                        <small><strong>Phone:</strong> <span id="memberPhone"></span></small><br>
                                        <small><strong>ID:</strong> <span id="memberNationalId"></span></small>
                                    </div>
                                    <div class="col-md-6">
                                        <small><strong>Current Balance:</strong> <span id="memberBalance" class="text-success"></span></small><br>
                                        <small><strong>New Balance:</strong> <span id="memberNewBalance" class="text-warning fw-bold"></span></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Withdrawal Amount *</label>
                        <div class="input-group">
                            <span class="input-group-text">UGX</span>
                            <input type="number" class="form-control" id="amount" name="amount"
                                   min="1000" step="100" value="10000" required>
                            <button type="button" class="btn btn-outline-secondary" id="maxWithdrawBtn">
                                Max
                            </button>
                        </div>
                        <small class="text-muted">Minimum withdrawal: UGX 1,000</small>
                    </div>

                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method *</label>
                        <select class="form-control" id="payment_method" name="payment_method" required>
                            <option value="cash" selected>Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="mobile_money">Mobile Money</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category (Optional)</label>
                        <select class="form-control" id="category_id" name="category_id">
                            <option value="">-- Select category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description (Optional)</label>
                        <textarea class="form-control" id="description" name="description"
                                  rows="2" placeholder="e.g., Emergency withdrawal"></textarea>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label for="received_by" class="form-label">Paid By *</label>
                        <input type="text" class="form-control" id="received_by" name="received_by"
                               value="{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="witness_name" class="form-label">Witness Name *</label>
                        <input type="text" class="form-control" id="witness_name" name="witness_name" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="identity_verified" name="identity_verified" value="1" required>
                        <label class="form-check-label" for="identity_verified">
                            I have verified the member's identity and signature
                        </label>
                    </div>

                    @if($cashDrawer)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Cash Drawer Balance:</strong> UGX {{ number_format($cashDrawer->current_balance, 0) }}
                        <br>
                        <small>Ensure sufficient cash is available before processing withdrawal.</small>
                    </div>
                    @else
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Warning:</strong> No cash drawer is open. Please open a cash drawer first.
                    </div>
                    @endif

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning btn-lg" id="submitBtn"
                                {{ !$cashDrawer ? 'disabled' : '' }}>
                            <i class="fas fa-hand-holding-usd me-2"></i> Process Withdrawal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">Quick Guide</h5>
            </div>
            <div class="card-body-custom">
                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i> Withdrawal Process:</h6>
                    <ol class="mb-0">
                        <li>Verify member identity and signature</li>
                        <li>Check member account balance</li>
                        <li>Verify sufficient cash in drawer</li>
                        <li>Record transaction details</li>
                        <li>Count cash in presence of member and witness</li>
                        <li>Issue receipt to member</li>
                        <li>Hand cash to member</li>
                    </ol>
                </div>

                <div class="mt-3">
                    <h6>Today's Summary</h6>
                    <div class="row text-center">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted">Withdrawals Today</small>
                                <h4 class="text-warning mb-0">UGX {{ number_format($todayStats['withdrawals'] ?? 0, 0) }}</h4>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted">Transactions</small>
                                <h4 class="mb-0">{{ $todayStats['transactions'] ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <h6>Recent Withdrawals</h6>
                    <div class="list-group">
                        @forelse($recentTransactions->where('transaction_type', 'withdrawal')->take(5) as $transaction)
                        <div class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <small class="text-muted">{{ $transaction->user->first_name }} {{ $transaction->user->last_name }}</small>
                                <small class="text-warning">UGX {{ number_format($transaction->amount, 0) }}</small>
                            </div>
                            <small class="text-muted">{{ $transaction->created_at->format('h:i A') }} • {{ $transaction->reference_number }}</small>
                        </div>
                        @empty
                        <div class="text-center py-3">
                            <i class="fas fa-hand-holding-usd fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">No withdrawals today</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body text-center py-5">
                <i class="fas fa-check-circle fa-4x text-warning mb-4"></i>
                <h3>Withdrawal Successful!</h3>
                <p class="mb-4">Transaction has been processed successfully.</p>
                <div class="mb-4">
                    <p class="mb-1">Reference: <strong id="successReference"></strong></p>
                    <p class="mb-1">Amount: <strong id="successAmount" class="text-warning"></strong></p>
                    <p class="mb-1">New Balance: <strong id="successBalance" class="text-primary"></strong></p>
                </div>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-warning" id="printReceiptBtn">
                        <i class="fas fa-print me-2"></i> Print Receipt
                    </button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-plus-circle me-2"></i> New Withdrawal
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .select2-container--default .select2-selection--single {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        height: 38px;
        padding: 5px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Select2
        $('.select2').select2({
            placeholder: 'Search member...',
            width: '100%'
        });

        // Fetch member details on selection
        $('#member_id').on('change', function() {
            const memberId = $(this).val();
            const amount = parseFloat($('#amount').val()) || 0;

            if (memberId) {
                fetchMemberDetails(memberId, amount);
            } else {
                $('#memberInfo').hide();
            }
        });

        // Update new balance when amount changes
        $('#amount').on('input', function() {
            const memberId = $('#member_id').val();
            const amount = parseFloat($(this).val()) || 0;

            if (memberId) {
                fetchMemberDetails(memberId, amount);
            }
        });

        // Max withdrawal button
        $('#maxWithdrawBtn').on('click', function() {
            const memberId = $('#member_id').val();
            if (memberId) {
                fetch(`/treasurer/branch/member-lookup?q=${memberId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            const member = data[0];
                            const maxWithdrawal = member.balance;
                            $('#amount').val(maxWithdrawal);
                            fetchMemberDetails(memberId, maxWithdrawal);
                        }
                    })
                    .catch(error => console.error('Error:', error));
            } else {
                alert('Please select a member first');
            }
        });

        function fetchMemberDetails(memberId, amount) {
            fetch(`/treasurer/branch/member-lookup?q=${memberId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        const member = data[0];
                        $('#memberPhone').text(member.phone || 'N/A');
                        $('#memberNationalId').text(member.national_id || 'N/A');
                        $('#memberBalance').text('UGX ' + new Intl.NumberFormat().format(member.balance));

                        const newBalance = member.balance - amount;
                        $('#memberNewBalance').text('UGX ' + new Intl.NumberFormat().format(newBalance));

                        // Highlight if insufficient funds
                        if (newBalance < 0) {
                            $('#memberNewBalance').removeClass('text-warning').addClass('text-danger');
                        } else {
                            $('#memberNewBalance').removeClass('text-danger').addClass('text-warning');
                        }

                        // Disable submit if insufficient funds
                        const submitBtn = $('#submitBtn');
                        if (amount > member.balance) {
                            submitBtn.prop('disabled', true).attr('title', 'Insufficient member balance');
                        } else {
                            submitBtn.prop('disabled', false).removeAttr('title');
                        }

                        $('#memberInfo').show();
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Handle form submission
        $('#withdrawalForm').on('submit', function(e) {
            e.preventDefault();

            if (!$('#identity_verified').is(':checked')) {
                alert('Please verify member identity before proceeding');
                return;
            }

            const memberId = $('#member_id').val();
            const amount = parseFloat($('#amount').val());

            // Check drawer balance
            @if($cashDrawer)
            const drawerBalance = {{ $cashDrawer->current_balance ?? 0 }};
            if (amount > drawerBalance) {
                alert('Insufficient cash in drawer. Please check drawer balance.');
                return;
            }
            @endif

            const submitBtn = $('#submitBtn');
            submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Processing...');

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        // Update success modal
                        $('#successReference').text(response.receipt_number);
                        $('#successAmount').text('UGX ' + new Intl.NumberFormat().format(response.transaction.amount));
                        $('#successBalance').text('UGX ' + new Intl.NumberFormat().format(response.new_balance));

                        // Store receipt URL for printing
                        const receiptUrl = "{{ route('treasurer.branch.print.receipt', ':ref') }}".replace(':ref', response.receipt_number);
                        $('#printReceiptBtn').data('url', receiptUrl);

                        // Show success modal
                        const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                        successModal.show();

                        // Reset form
                        $('#withdrawalForm')[0].reset();
                        $('#memberInfo').hide();
                        $('.select2').val(null).trigger('change');
                    } else {
                        alert(response.message || 'An error occurred');
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        let errorMessage = 'Please fix the following errors:\n';
                        for (const field in errors) {
                            errorMessage += `\n• ${errors[field][0]}`;
                        }
                        alert(errorMessage);
                    } else {
                        alert('An error occurred while processing the withdrawal');
                    }
                },
                complete: function() {
                    submitBtn.prop('disabled', false).html('<i class="fas fa-hand-holding-usd me-2"></i> Process Withdrawal');
                }
            });
        });

        // Handle print receipt button
        $(document).on('click', '#printReceiptBtn', function() {
            const receiptUrl = $(this).data('url');
            if (receiptUrl) {
                window.open(receiptUrl, '_blank');
            }
        });

        // Reset form when success modal is hidden
        $('#successModal').on('hidden.bs.modal', function() {
            $('#withdrawalForm')[0].reset();
            $('#memberInfo').hide();
            $('.select2').val(null).trigger('change');
            $('#amount').val(10000);
        });
    });
</script>
@endpush
