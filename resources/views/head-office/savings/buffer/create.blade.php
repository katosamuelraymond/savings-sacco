@extends('layouts.app')

@section('title', 'Create Buffer Transaction')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.index') }}">Savings</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.buffer.transactions') }}">Buffer Transactions</a></li>
                <li class="breadcrumb-item active" aria-current="page">Create</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-exchange-alt me-2"></i>Create Buffer Transaction
                </h5>
            </div>
            <div class="card-body-custom">
                <!-- Display validation errors -->
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Success message if any -->
                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('head-office.savings.buffer.store') }}" method="POST" id="bufferForm">
                    @csrf

                    <!-- Hidden fields for buffer transaction -->
                    <input type="hidden" name="is_buffer_transaction" value="1">
                    <input type="hidden" name="transaction_type" value="withdrawal">

                    <!-- Step 1: Select Member -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-user me-2"></i>Step 1: Select Member
                        </h6>

                        <div class="mb-3">
                            <label for="member_search" class="form-label">Search Member *</label>
                            <input type="text" class="form-control" id="member_search"
                                   placeholder="Enter member number, name, or phone...">
                            <div class="form-text">Start typing to search for members with active loans</div>
                        </div>

                        <div id="member_results" class="mb-3" style="display: none; max-height: 300px; overflow-y: auto;">
                            <label class="form-label">Select Member</label>
                            <div class="list-group" id="member_list"></div>
                        </div>

                        <!-- Selected Member Info -->
                        <div id="selected_member" class="alert alert-info p-3" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 id="member_name" class="mb-1 fw-bold"></h6>
                                    <p class="mb-0 small">
                                        <span id="member_number" class="me-3"></span>
                                        <span id="member_balance"></span>
                                    </p>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="clear_member">
                                    <i class="fas fa-times me-1"></i> Change
                                </button>
                            </div>
                            <input type="hidden" id="user_id" name="user_id" value="">
                        </div>

                        <!-- Error container for member selection -->
                        <div id="member_error" class="alert alert-danger mt-2" style="display: none;"></div>
                    </div>

                    <!-- Step 2: Select Loan -->
                    <div class="mb-4" id="loan_section" style="display: none;">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-file-invoice-dollar me-2"></i>Step 2: Select Loan
                        </h6>

                        <div class="mb-3">
                            <label for="loan_id" class="form-label">Select Loan *</label>
                            <select class="form-select" id="loan_id" name="loan_id" required disabled>
                                <option value="">Select a loan...</option>
                            </select>
                            <div class="form-text" id="loan_loading" style="display: none;">
                                <i class="fas fa-spinner fa-spin me-1"></i> Loading loans...
                            </div>
                            <div class="form-text" id="no_loans" style="display: none;">
                                <i class="fas fa-exclamation-triangle me-1"></i> No active loans found for this member
                            </div>
                        </div>

                        <!-- Loan Details -->
                        <div id="loan_details" class="alert alert-light p-3" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <small class="text-muted">Loan Number</small>
                                        <div class="fw-bold" id="loan_number"></div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Loan Balance</small>
                                        <div class="fw-bold" id="loan_balance"></div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Due Amount</small>
                                        <div class="fw-bold text-danger" id="loan_due"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-2">
                                        <small class="text-muted">Installment Amount</small>
                                        <div class="fw-bold" id="loan_installment"></div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Next Payment Date</small>
                                        <div class="fw-bold" id="loan_next_payment"></div>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Loan Type</small>
                                        <div class="fw-bold" id="loan_type"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Error container for loans -->
                        <div id="loan_error" class="alert alert-danger mt-2" style="display: none;"></div>
                    </div>

                    <!-- Step 3: Transaction Details -->
                    <div class="mb-4" id="transaction_section" style="display: none;">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-money-bill-wave me-2"></i>Step 3: Transaction Details
                        </h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="buffer_transaction_type" class="form-label">Transaction Type *</label>
                                <select class="form-select" id="buffer_transaction_type" name="buffer_transaction_type" required>
                                    <option value="">Select type...</option>
                                    <option value="payment_cover">Payment Cover (Full Loan Payment)</option>
                                    <option value="partial_cover">Partial Cover (Partial Payment)</option>
                                    <option value="overdue_cover">Overdue Cover</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">Amount *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="amount" name="amount"
                                           min="1" step="0.01" required readonly>
                                </div>
                                <div class="form-text">
                                    Available savings: <span id="available_balance" class="fw-bold">$0.00</span>
                                    | Max allowed: <span id="max_amount" class="fw-bold text-danger">$0.00</span>
                                </div>
                            </div>
                        </div>

                        <!-- Auto-calculate options -->
                        <div class="mb-3" id="auto_calculate_options" style="display: none;">
                            <label class="form-label">Quick Select Amount:</label>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary" data-action="full_due">Full Due Amount</button>
                                <button type="button" class="btn btn-outline-primary" data-action="installment">Installment Amount</button>
                                <button type="button" class="btn btn-outline-primary" data-action="half_due">50% of Due</button>
                                <button type="button" class="btn btn-outline-primary" data-action="clear">Clear</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"
                                      placeholder="Add any notes about this buffer transaction..."></textarea>
                        </div>

                        <!-- Transaction Preview -->
                        <div id="transaction_preview" class="alert alert-warning p-3" style="display: none;">
                            <h6 class="alert-heading mb-3">
                                <i class="fas fa-eye me-1"></i> Transaction Preview
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">From Savings Account:</small>
                                    <div class="fw-bold text-danger" id="preview_savings">-$0.00</div>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">To Loan Account:</small>
                                    <div class="fw-bold text-success" id="preview_loan">+$0.00</div>
                                </div>
                            </div>
                            <hr class="my-2">
                            <div class="small text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                This will create a withdrawal from savings and apply it to the selected loan.
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Confirmation -->
                    <div class="mb-4" id="confirmation_section" style="display: none;">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-check-circle me-2"></i>Step 4: Confirmation
                        </h6>

                        <div class="alert alert-success">
                            <i class="fas fa-info-circle me-2"></i>
                            Review the transaction details below before proceeding.
                        </div>

                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <small class="text-muted">Member Information</small>
                                            <div class="fw-bold" id="confirm_member"></div>
                                            <small class="text-muted" id="confirm_member_details"></small>
                                        </div>
                                        <div class="mb-3">
                                            <small class="text-muted">Savings Balance</small>
                                            <div class="fw-bold" id="confirm_balance"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <small class="text-muted">Loan Information</small>
                                            <div class="fw-bold" id="confirm_loan"></div>
                                            <small class="text-muted" id="confirm_loan_details"></small>
                                        </div>
                                        <div class="mb-3">
                                            <small class="text-muted">Loan Balance</small>
                                            <div class="fw-bold" id="confirm_loan_balance"></div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <small class="text-muted">Transaction Type</small>
                                            <div class="fw-bold" id="confirm_type"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <small class="text-muted">Amount</small>
                                            <div class="fw-bold text-danger fs-5" id="confirm_amount"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <div class="mb-2">
                                            <small class="text-muted">Notes</small>
                                            <div class="fw-normal text-muted" id="confirm_notes"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="confirm_action" name="confirm_action" value="1" required>
                                <label class="form-check-label fw-bold" for="confirm_action">
                                    I confirm that I want to create this buffer transaction and authorize the transfer from savings to loan account.
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('head-office.savings.buffer.transactions') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-success" id="submit_btn" disabled>
                            <i class="fas fa-check me-1"></i> Create Buffer Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.list-group-item {
    cursor: pointer;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
    margin-bottom: 2px;
}

.list-group-item:hover {
    background-color: #f8f9fa;
    border-left-color: #007bff;
    transform: translateX(3px);
}

.list-group-item.active {
    background-color: #e3f2fd;
    border-left-color: #007bff;
    color: #007bff;
    border-color: #dee2e6;
}

#selected_member {
    border-left: 4px solid #007bff;
    background-color: #f0f8ff;
}

#loan_details, #transaction_preview {
    border-left: 4px solid #ffc107;
    background-color: #fffdf6;
}

#confirmation_section .card {
    border-left: 4px solid #28a745;
}

/* Loading animation */
.spinner-border {
    vertical-align: middle;
}

/* Button group styling */
.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .btn-group {
        flex-wrap: wrap;
    }

    .btn-group-sm .btn {
        margin-bottom: 5px;
    }
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    let selectedUser = null;
    let selectedLoan = null;
    let availableBalance = 0;
    let searchTimeout = null;
    let userLoans = [];

    // Search members with debounce
    $('#member_search').on('input', function() {
        const query = $(this).val().trim();

        // Clear previous timeout
        if (searchTimeout) {
            clearTimeout(searchTimeout);
        }

        // Hide previous results
        $('#member_results').hide();
        $('#member_error').hide();

        if (query.length < 2) {
            return;
        }

        // Show loading indicator
        $('#member_list').html(`
            <div class="list-group-item">
                <div class="text-center text-muted py-3">
                    <i class="fas fa-spinner fa-spin me-2"></i>
                    Searching members...
                </div>
            </div>
        `);
        $('#member_results').show();

        // Set timeout for debouncing
        searchTimeout = setTimeout(() => {
            searchMembers(query);
        }, 500);
    });

    function searchMembers(query) {
        $.ajax({
            url: '{{ route("head-office.savings.search-members") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                search: query,
                with_loans: true,
                search_by: 'all'
            },
            success: function(response) {
                if (response.results && response.results.length > 0) {
                    showMemberResults(response.results);
                } else {
                    $('#member_list').html(`
                        <div class="list-group-item">
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-user-slash me-1"></i>
                                No members found with active loans
                            </div>
                        </div>
                    `);
                    $('#member_results').show();
                }
            },
            error: function(xhr) {
                let errorMsg = 'Error searching members';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }

                $('#member_list').html(`
                    <div class="list-group-item">
                        <div class="text-center text-danger py-3">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            ${errorMsg}
                        </div>
                    </div>
                `);
                $('#member_results').show();
            }
        });
    }

    function showMemberResults(results) {
        let html = '';
        results.forEach(member => {
            // Extract member information safely
            const memberName = member.text.split('(')[0]?.trim() || 'Unknown';
            const memberDetails = member.text.split('(')[1] ? member.text.split('(')[1].replace(')', '') : member.member_number || 'N/A';

            html += `
                <div class="list-group-item member-item"
                     data-user-id="${member.id}"
                     data-user-name="${memberName}"
                     data-member-number="${member.member_number || 'N/A'}"
                     data-phone="${member.phone || 'N/A'}"
                     data-email="${member.email || 'N/A'}"
                     data-balance="${member.balance || 0}"
                     data-available="${member.available || 0}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">${memberName}</h6>
                            <small class="text-muted d-block">
                                <i class="fas fa-id-card me-1"></i> ${member.member_number || 'N/A'}
                                ${memberDetails ? '• ' + memberDetails : ''}
                            </small>
                            <small class="text-muted d-block">
                                <i class="fas fa-phone me-1"></i> ${member.phone || 'N/A'}
                            </small>
                        </div>
                        <div class="text-end ms-3">
                            <div class="fw-bold text-primary">${formatCurrency(member.balance || 0)}</div>
                            <small class="text-success">Available: ${formatCurrency(member.available || 0)}</small>
                        </div>
                    </div>
                </div>
            `;
        });
        $('#member_list').html(html);
        $('#member_results').show();
    }

    // Select member when clicked
    $(document).on('click', '.member-item', function() {
        const userId = $(this).data('user-id');
        const userName = $(this).data('user-name');
        const memberNumber = $(this).data('member-number');
        const phone = $(this).data('phone');
        const email = $(this).data('email');
        const balance = parseFloat($(this).data('balance')) || 0;
        const available = parseFloat($(this).data('available')) || 0;

        selectMember({
            id: userId,
            name: userName,
            member_number: memberNumber,
            phone: phone,
            email: email,
            balance: balance,
            available: available
        });
    });

    function selectMember(memberData) {
        selectedUser = memberData;
        availableBalance = selectedUser.available;

        // Update UI
        $('#selected_member').show();
        $('#member_name').text(selectedUser.name);
        $('#member_number').html(`<i class="fas fa-id-card me-1"></i> ${selectedUser.member_number}`);
        $('#member_balance').html(`<i class="fas fa-piggy-bank me-1"></i> Total: ${formatCurrency(selectedUser.balance)} | Available: ${formatCurrency(selectedUser.available)}`);
        $('#user_id').val(selectedUser.id);

        // Hide search results and clear search
        $('#member_results').hide();
        $('#member_search').val('');
        $('#member_error').hide();

        // Show loan section and load loans
        $('#loan_section').show();
        loadUserLoans(selectedUser.id);
    }

    // Clear selected member
    $('#clear_member').click(function() {
        clearSelection();
    });

    function clearSelection() {
        selectedUser = null;
        selectedLoan = null;
        availableBalance = 0;
        userLoans = [];

        $('#selected_member').hide();
        $('#loan_section').hide();
        $('#transaction_section').hide();
        $('#confirmation_section').hide();
        $('#submit_btn').prop('disabled', true);

        $('#user_id').val('');
        $('#loan_id').html('<option value="">Select a loan...</option>').prop('disabled', true);
        $('#loan_details').hide();
        $('#transaction_preview').hide();
        $('#amount').val('').prop('readonly', true);
        $('#auto_calculate_options').hide();
        $('#no_loans').hide();
        $('#loan_loading').hide();
        $('#available_balance').text('$0.00');
        $('#max_amount').text('$0.00');
    }

    // Load user's loans
    function loadUserLoans(userId) {
        $('#loan_id').prop('disabled', true);
        $('#loan_details').hide();
        $('#no_loans').hide();
        $('#loan_loading').show();
        $('#loan_error').hide();

        $.ajax({
            url: '{{ route("head-office.savings.member-loans") }}',
            method: 'GET',
            data: {
                user_id: userId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#loan_loading').hide();

                if (response.success && response.loans && response.loans.length > 0) {
                    userLoans = response.loans;

                    // Populate loan dropdown
                    $('#loan_id').html('<option value="">Select a loan...</option>');
                    userLoans.forEach(loan => {
                        const loanDisplay = `${loan.loan_number} - Balance: ${formatCurrency(loan.balance)}`;
                        $('#loan_id').append(`
                            <option value="${loan.id}"
                                    data-balance="${loan.balance}"
                                    data-due="${loan.due_amount || 0}"
                                    data-installment="${loan.installment || 0}"
                                    data-next-payment="${loan.next_payment || ''}"
                                    data-loan-number="${loan.loan_number}"
                                    data-loan-type="${loan.loan_type || 'Standard'}">
                                ${loanDisplay}
                            </option>
                        `);
                    });
                    $('#loan_id').prop('disabled', false);
                    $('#no_loans').hide();
                } else {
                    $('#loan_id').html('<option value="">No active loans found</option>');
                    $('#no_loans').show();
                    $('#loan_error').text(response.message || 'No loans found').show();
                }
            },
            error: function(xhr) {
                $('#loan_loading').hide();
                let errorMsg = 'Error loading loans';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }
                $('#loan_error').text(errorMsg).show();
                $('#loan_id').html('<option value="">Error loading loans</option>');
            }
        });
    }

    // Loan selection changed
    $('#loan_id').change(function() {
        const loanId = $(this).val();
        const selectedOption = $(this).find('option:selected');

        if (!loanId) {
            $('#loan_details').hide();
            $('#transaction_section').hide();
            $('#confirmation_section').hide();
            selectedLoan = null;
            return;
        }

        // Find loan from stored loans
        const loanData = userLoans.find(loan => parseInt(loan.id) === parseInt(loanId));

        if (loanData) {
            selectedLoan = {
                id: loanData.id,
                loan_number: loanData.loan_number,
                balance: parseFloat(loanData.balance) || 0,
                due_amount: parseFloat(loanData.due_amount) || 0,
                installment: parseFloat(loanData.installment) || 0,
                next_payment: loanData.next_payment,
                loan_type: loanData.loan_type || 'Standard'
            };

            // Show loan details
            $('#loan_details').show();
            $('#loan_number').text(selectedLoan.loan_number);
            $('#loan_balance').text(formatCurrency(selectedLoan.balance));
            $('#loan_due').text(formatCurrency(selectedLoan.due_amount));
            $('#loan_installment').text(formatCurrency(selectedLoan.installment));
            $('#loan_next_payment').text(selectedLoan.next_payment ? formatDate(selectedLoan.next_payment) : 'N/A');
            $('#loan_type').text(selectedLoan.loan_type);

            // Show transaction section
            $('#transaction_section').show();
            $('#available_balance').text(formatCurrency(availableBalance));

            // Calculate max amount (minimum of available balance and loan balance)
            const maxAmount = Math.min(availableBalance, selectedLoan.balance);
            $('#max_amount').text(formatCurrency(maxAmount));
            $('#amount').attr('max', maxAmount).prop('readonly', false);

            // Show auto-calculate options
            $('#auto_calculate_options').show();

            // Reset amount and preview
            $('#amount').val('');
            $('#transaction_preview').hide();
            $('#confirmation_section').hide();
            $('#submit_btn').prop('disabled', true);
        }
    });

    // Auto-calculate amount buttons
    $(document).on('click', '[data-action]', function() {
        const action = $(this).data('action');
        let amount = 0;

        if (!selectedLoan) return;

        switch(action) {
            case 'full_due':
                amount = selectedLoan.due_amount || 0;
                break;
            case 'installment':
                amount = selectedLoan.installment || 0;
                break;
            case 'half_due':
                amount = (selectedLoan.due_amount || 0) / 2;
                break;
            case 'clear':
                amount = 0;
                break;
        }

        // Ensure amount doesn't exceed max
        const maxAmount = Math.min(availableBalance, selectedLoan.balance);
        amount = Math.min(amount, maxAmount);

        if (amount > 0) {
            $('#amount').val(amount.toFixed(2));
            updateTransactionPreview();
        } else {
            $('#amount').val('');
            $('#transaction_preview').hide();
            $('#confirmation_section').hide();
        }
    });

    // Amount input changed
    $('#amount').on('input', function() {
        updateTransactionPreview();
    });

    // Transaction type changed
    $('#buffer_transaction_type').change(function() {
        updateTransactionPreview();
    });

    function updateTransactionPreview() {
        const amount = parseFloat($('#amount').val()) || 0;
        const transactionType = $('#buffer_transaction_type').val();

        if (amount > 0 && transactionType && selectedLoan) {
            // Check if amount is valid
            const maxAmount = Math.min(availableBalance, selectedLoan.balance);

            if (amount > maxAmount) {
                $('#transaction_preview').hide();
                $('#confirmation_section').hide();
                alert(`Amount cannot exceed ${formatCurrency(maxAmount)}`);
                $('#amount').val('');
                return;
            }

            if (amount < 1) {
                $('#transaction_preview').hide();
                $('#confirmation_section').hide();
                return;
            }

            // Update preview
            $('#transaction_preview').show();
            $('#preview_savings').text(`-${formatCurrency(amount)}`);
            $('#preview_loan').text(`+${formatCurrency(amount)} to ${selectedLoan.loan_number}`);

            // Update and show confirmation
            updateConfirmation();
            $('#confirmation_section').show();
        } else {
            $('#transaction_preview').hide();
            $('#confirmation_section').hide();
        }

        updateSubmitButton();
    }

    function updateConfirmation() {
        if (!selectedUser || !selectedLoan) return;

        const amount = parseFloat($('#amount').val()) || 0;
        const transactionType = $('#buffer_transaction_type').val();
        const notes = $('#notes').val();

        // Update confirmation details
        $('#confirm_member').text(selectedUser.name);
        $('#confirm_member_details').text(`ID: ${selectedUser.member_number} | Phone: ${selectedUser.phone}`);
        $('#confirm_balance').text(`${formatCurrency(selectedUser.balance)} (${formatCurrency(selectedUser.available)} available)`);

        $('#confirm_loan').text(selectedLoan.loan_number);
        $('#confirm_loan_details').text(`${selectedLoan.loan_type} | Next Payment: ${selectedLoan.next_payment ? formatDate(selectedLoan.next_payment) : 'N/A'}`);
        $('#confirm_loan_balance').text(formatCurrency(selectedLoan.balance));

        // Map transaction type to readable format
        const typeMap = {
            'payment_cover': 'Payment Cover (Full)',
            'partial_cover': 'Partial Cover',
            'overdue_cover': 'Overdue Cover'
        };
        $('#confirm_type').text(typeMap[transactionType] || transactionType);

        $('#confirm_amount').text(formatCurrency(amount));
        $('#confirm_notes').text(notes || 'No notes provided');
    }

    // Confirm checkbox changed
    $('#confirm_action, #buffer_transaction_type, #amount, #notes').on('change input', function() {
        updateSubmitButton();
    });

    function updateSubmitButton() {
        const amount = parseFloat($('#amount').val()) || 0;
        const transactionType = $('#buffer_transaction_type').val();
        const isConfirmed = $('#confirm_action').is(':checked');
        const hasUser = $('#user_id').val();
        const hasLoan = $('#loan_id').val();

        const isValid = amount > 0 &&
                       transactionType &&
                       hasUser &&
                       hasLoan &&
                       isConfirmed;

        $('#submit_btn').prop('disabled', !isValid);
    }

    // Form submission validation
    $('#bufferForm').submit(function(e) {
        if (!validateForm()) {
            e.preventDefault();
            return false;
        }

        // Show loading state
        $('#submit_btn').prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-1"></span>
            Processing Transaction...
        `);

        return true;
    });

    function validateForm() {
        const amount = parseFloat($('#amount').val()) || 0;
        const maxAmount = Math.min(availableBalance, selectedLoan ? selectedLoan.balance : 0);

        // Check required fields
        const errors = [];

        if (!selectedUser) {
            errors.push('Please select a member');
        }

        if (!selectedLoan) {
            errors.push('Please select a loan');
        }

        if (!$('#buffer_transaction_type').val()) {
            errors.push('Please select transaction type');
        }

        if (amount <= 0) {
            errors.push('Please enter a valid amount');
        }

        if (amount > maxAmount) {
            errors.push(`Amount cannot exceed ${formatCurrency(maxAmount)}`);
        }

        if (!$('#confirm_action').is(':checked')) {
            errors.push('Please confirm the transaction');
        }

        // Show errors if any
        if (errors.length > 0) {
            alert('Please fix the following errors:\n\n• ' + errors.join('\n• '));
            return false;
        }

        return true;
    }

    // Utility functions
    function formatCurrency(amount) {
        if (isNaN(amount) || amount === null || amount === undefined) return '$0.00';
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(amount);
    }

    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        try {
            const date = new Date(dateString);
            if (isNaN(date.getTime())) return dateString;
            return date.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric'
            });
        } catch (e) {
            return dateString;
        }
    }
});
</script>
@endpush
