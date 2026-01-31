@extends('layouts.app')

@section('title', 'Create Savings Transaction')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.index') }}">Savings</a></li>
                <li class="breadcrumb-item active" aria-current="page">Create Transaction</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Success Message with Receipt Printing -->
@if(session('success') && session('transaction_id'))
<div class="row mb-4" id="successSection">
    <div class="col-12">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-check-circle me-2"></i>Transaction Successful!
                </h5>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="text-success mb-3">Transaction Completed Successfully</h4>
                        <p class="mb-2"><strong>Transaction ID:</strong> {{ session('transaction_id') }}</p>
                        <p class="mb-2"><strong>Amount:</strong> UGX {{ number_format(session('amount'), 0) }}</p>
                        <p class="mb-2"><strong>Member:</strong> {{ session('member_name') }}</p>
                        <p class="mb-0"><strong>Type:</strong> {{ ucfirst(session('transaction_type')) }}</p>
                        @if(session('force_withdrawal'))
                        <div class="alert alert-warning mt-2 mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Head Office Authorization:</strong> Force withdrawal executed
                        </div>
                        @endif
                    </div>
                    <div class="col-md-4 text-end">
                        <button type="button" class="btn btn-success btn-lg me-2" data-bs-toggle="modal" data-bs-target="#receiptModal">
                            <i class="fas fa-receipt me-2"></i>View & Print Receipt
                        </button>
                        <a href="{{ route('head-office.savings.create') }}" class="btn btn-outline-success btn-lg">
                            <i class="fas fa-plus-circle me-2"></i>New Transaction
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Simple Receipt Modal with Only Buttons -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="receiptModalLabel">
                    <i class="fas fa-receipt me-2"></i>Receipt Options
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="fas fa-print fa-3x text-primary mb-3"></i>
                    <h5>Print or Download Receipt</h5>
                    <p class="text-muted">Choose an option to get your transaction receipt</p>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Close
                </button>
                <button type="button" class="btn btn-primary me-2" onclick="printReceipt()">
                    <i class="fas fa-print me-2"></i>Print Receipt
                </button>
                <button type="button" class="btn btn-success" onclick="downloadReceipt()">
                    <i class="fas fa-download me-2"></i>Download PDF
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Receipt Template for Printing -->
<div id="receiptTemplate" style="display: none;">
    <!-- Receipt content will be generated here -->
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i>Create Savings Transaction
                </h5>
                @if(auth()->user()->isHeadOffice())
                <span class="badge bg-primary">
                    <i class="fas fa-crown me-1"></i>Head Office Authority
                </span>
                @endif
                <button type="button" class="btn btn-sm btn-outline-primary" id="toggleMemberSearch">
                    <i class="fas fa-search me-1"></i>Search Member
                </button>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('head-office.savings.store') }}" method="POST" id="transactionForm">
                    @csrf

                    <!-- Head Office Authorization Banner -->
                    @if(auth()->user()->isHeadOffice())
                    <div class="alert alert-primary border-primary mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-crown fa-2x me-3"></i>
                            <div>
                                <h5 class="mb-1">Head Office Authority Active</h5>
                                <p class="mb-0">
                                    You have full authority to process withdrawals without limits or approval requirements.
                                    @if(auth()->user()->isHeadOfficeAdmin())
                                    <span class="badge bg-danger ms-2">Admin Level</span>
                                    @elseif(auth()->user()->isHeadOfficeManager())
                                    <span class="badge bg-warning ms-2">Manager Level</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Quick Member Search Section -->
                    <div class="card mb-4 border-primary" id="memberSearchCard" style="display: none;">
                        <div class="card-header bg-primary bg-opacity-10 border-primary">
                            <h6 class="mb-0">
                                <i class="fas fa-search me-2"></i>Quick Member Search
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" id="quickMemberSearch"
                                               placeholder="Search by name, member number, phone or email...">
                                        <button class="btn btn-primary" type="button" id="searchMemberBtn">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" id="searchBy">
                                        <option value="all">Search All</option>
                                        <option value="name">Name</option>
                                        <option value="member_number">Member Number</option>
                                        <option value="phone">Phone</option>
                                        <option value="email">Email</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-3" id="searchResults" style="max-height: 300px; overflow-y: auto; display: none;">
                                <div class="list-group" id="memberResultsList">
                                    <!-- Results will be loaded here -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 1: Member & Balance Information -->
                    <div class="section-card mb-4">
                        <div class="section-header">
                            <h6 class="mb-0"><i class="fas fa-user-circle me-2"></i>Member Information</h6>
                        </div>
                        <div class="section-body">
                            <div class="row g-3">
                                <!-- Member Selection -->
                                <div class="col-md-6">
                                    <label for="user_id" class="form-label">Member <span class="text-danger">*</span></label>
                                    <select class="form-select select2" id="user_id" name="user_id" required
                                            data-placeholder="Select or search for a member">
                                        <option value="">Select Member</option>
                                        @foreach($members as $member)
                                        <option value="{{ $member->id }}"
                                                data-balance="{{ $member->savingsBalance ? $member->savingsBalance->current_balance : 0 }}"
                                                data-available="{{ $member->savingsBalance ? $member->savingsBalance->available_balance : 0 }}"
                                                data-member-number="{{ $member->member_number ?? 'N/A' }}"
                                                data-phone="{{ $member->phone ?? 'N/A' }}"
                                                data-email="{{ $member->email ?? 'N/A' }}">
                                            {{ $member->full_name }} ({{ $member->member_number ?? 'N/A' }})
                                        </option>
                                        @endforeach
                                    </select>

                                    <!-- Member Details Card -->
                                    <div class="member-details mt-3" id="memberDetails" style="display: none;">
                                        <div class="card border-0 bg-light bg-opacity-50">
                                            <div class="card-body p-3">
                                                <div class="row g-2">
                                                    <div class="col-sm-6">
                                                        <small class="text-muted d-block"><i class="fas fa-id-badge me-1"></i>Member #</small>
                                                        <strong id="detailMemberNumber">-</strong>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <small class="text-muted d-block"><i class="fas fa-phone me-1"></i>Phone</small>
                                                        <strong id="detailPhone">-</strong>
                                                    </div>
                                                    <div class="col-12">
                                                        <small class="text-muted d-block"><i class="fas fa-envelope me-1"></i>Email</small>
                                                        <strong id="detailEmail">-</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Balance Display -->
                                <div class="col-md-6">
                                    <div class="card border-primary h-100">
                                        <div class="card-header bg-primary text-white py-2">
                                            <h6 class="mb-0">
                                                <i class="fas fa-wallet me-2"></i>Current Balance
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center g-2">
                                                <div class="col-6">
                                                    <div class="balance-box">
                                                        <small class="text-muted d-block mb-1">Total Balance</small>
                                                        <h4 class="text-primary mb-0" id="currentBalance">UGX 0</h4>
                                                        <small class="text-muted">All funds</small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="balance-box">
                                                        <small class="text-muted d-block mb-1">Available Balance</small>
                                                        <h4 class="text-success mb-0" id="availableBalance">UGX 0</h4>
                                                        <small class="text-muted">Withdrawable</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr class="my-2">
                                            <div class="text-center">
                                                <small class="text-muted"><i class="fas fa-clock me-1"></i>Last Updated: <span id="balanceUpdated">-</span></small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Transaction Details -->
                    <div class="section-card mb-4">
                        <div class="section-header">
                            <h6 class="mb-0"><i class="fas fa-exchange-alt me-2"></i>Transaction Details</h6>
                        </div>
                        <div class="section-body">
                            <div class="row g-3">
                                <!-- Transaction Type & Amount -->
                                <div class="col-md-6">
                                    <label for="transaction_type" class="form-label">Transaction Type <span class="text-danger">*</span></label>
                                    <select class="form-select" id="transaction_type" name="transaction_type" required>
                                        <option value="">Select Type</option>
                                        <option value="deposit" {{ old('transaction_type') == 'deposit' ? 'selected' : '' }}>Deposit</option>
                                        <option value="withdrawal" {{ old('transaction_type') == 'withdrawal' ? 'selected' : '' }}>Withdrawal</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">UGX</span>
                                        <input type="number" class="form-control" id="amount" name="amount"
                                               min="1" step="1" required
                                               value="{{ old('amount') }}"
                                               placeholder="0">
                                        <button class="btn btn-outline-secondary" type="button" id="maxWithdrawBtn" style="display: none;">
                                            Max
                                        </button>
                                    </div>
                                    <div class="mt-2">
                                        <small class="form-text d-flex align-items-center" id="amountStatus">
                                            <i class="fas fa-info-circle me-2"></i>
                                            <span>Enter transaction amount</span>
                                        </small>

                                        <!-- Head Office Force Withdrawal Option -->
                                        @if(auth()->user()->isHeadOffice())
                                        <div class="mt-2" id="forceWithdrawalSection" style="display: none;">
                                            <div class="card border-danger bg-danger bg-opacity-10">
                                                <div class="card-body p-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="force_withdrawal"
                                                               name="force_withdrawal" value="1" {{ old('force_withdrawal') ? 'checked' : '' }}>
                                                        <label class="form-check-label text-danger" for="force_withdrawal">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>Head Office: Force Withdrawal
                                                        </label>
                                                        <div class="form-text mt-1">
                                                            <small>Check to override insufficient balance (Head Office authority only)</small>
                                                        </div>
                                                        <div class="mt-2" id="overrideReasonSection" style="display: none;">
                                                            <label class="form-label small">Reason for Override:</label>
                                                            <textarea class="form-control form-control-sm" id="override_reason"
                                                                      name="override_reason" rows="2"
                                                                      placeholder="Provide reason for overriding normal limits...">{{ old('override_reason') }}</textarea>
                                                            <small class="text-muted">Required when using force withdrawal</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Branch & Date -->
                                <div class="col-md-6">
                                    <label for="branch_id" class="form-label">Branch <span class="text-danger">*</span></label>
                                    <select class="form-select" id="branch_id" name="branch_id" required>
                                        <option value="">Select Branch</option>
                                        @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="transaction_date" class="form-label">Transaction Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="transaction_date" name="transaction_date"
                                           value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                                </div>

                                <!-- Payment Method Section -->
                                <div class="col-md-12">
                                    <div class="card border-secondary-subtle">
                                        <div class="card-header bg-light py-2">
                                            <h6 class="mb-0"><i class="fas fa-credit-card me-2"></i>Payment Method</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                                                    <select class="form-select" id="payment_method" name="payment_method" required>
                                                        <option value="">Select Method</option>
                                                        @foreach($paymentMethods as $value => $label)
                                                        <option value="{{ $value }}" {{ old('payment_method') == $value ? 'selected' : '' }}>
                                                            {{ $label }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Note about receipts -->
                                                <div class="col-md-6">
                                                    <div class="alert alert-info mb-0 p-3">
                                                        <h6 class="mb-2"><i class="fas fa-receipt me-2"></i>Receipt Information</h6>
                                                        <p class="mb-0 small">
                                                            <strong>After successful transaction:</strong> A professional receipt will be generated.
                                                            You can view, print, or download it.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Category -->
                                <div class="col-md-6">
                                    <label for="category_id" class="form-label">Category</label>
                                    <select class="form-select" id="category_id" name="category_id">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Withdrawal Purpose (Conditional) -->
                                <div class="col-md-6 withdrawal-field" style="display: none;">
                                    <label for="withdrawal_purpose" class="form-label">Withdrawal Purpose</label>
                                    <select class="form-select" id="withdrawal_purpose" name="withdrawal_purpose">
                                        <option value="">Select Purpose</option>
                                        @foreach($withdrawalPurposes as $value => $label)
                                        <option value="{{ $value }}" {{ old('withdrawal_purpose') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Head Office: No Approval Required Section -->
                                @if(auth()->user()->isHeadOffice())
                                <div class="col-md-12 withdrawal-field" style="display: none;">
                                    <div class="alert alert-success border-success">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-shield-alt fa-2x me-3"></i>
                                            <div>
                                                <h6 class="mb-1">Head Office Authorization</h6>
                                                <p class="mb-0">
                                                    No approval required for Head Office transactions. All withdrawals are auto-approved.
                                                    <input type="hidden" name="requires_approval" value="0">
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <!-- Requires Approval (Conditional) for non-Head Office -->
                                <div class="col-md-6 withdrawal-field" style="display: none;">
                                    <div class="card border-warning bg-warning bg-opacity-10">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="requires_approval"
                                                       name="requires_approval" value="1"
                                                       {{ old('requires_approval') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="requires_approval">
                                                    <i class="fas fa-shield-alt me-1"></i>Requires Approval
                                                </label>
                                                <div class="form-text mt-1">
                                                    <small>Check if this withdrawal requires additional approval (e.g., large amount)</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Additional Information -->
                    <div class="section-card mb-4">
                        <div class="section-header">
                            <h6 class="mb-0"><i class="fas fa-file-alt me-2"></i>Additional Information</h6>
                        </div>
                        <div class="section-body">
                            <div class="row g-3">
                                <!-- Description -->
                                <div class="col-12">
                                    <label for="description" class="form-label">
                                        <i class="fas fa-align-left me-1"></i>Description
                                    </label>
                                    <textarea class="form-control" id="description" name="description" rows="3"
                                              placeholder="Optional description (e.g., Monthly savings deposit, Emergency withdrawal, etc.)">{{ old('description') }}</textarea>
                                    <div class="form-text">Optional: Add any relevant details about this transaction</div>
                                </div>

                                <!-- Approval Notes (Conditional) for non-Head Office -->
                                @if(!auth()->user()->isHeadOffice())
                                <div class="col-12 approval-field" style="display: none;">
                                    <label for="approval_notes" class="form-label">
                                        <i class="fas fa-sticky-note me-1"></i>Approval Notes
                                    </label>
                                    <textarea class="form-control" id="approval_notes" name="approval_notes" rows="2"
                                              placeholder="Provide reason for requiring approval...">{{ old('approval_notes') }}</textarea>
                                    <div class="form-text">Required if approval is needed</div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Recent Transactions Section -->
                    <div class="section-card mb-4" id="recentTransactionsCard" style="display: none;">
                        <div class="section-header">
                            <h6 class="mb-0"><i class="fas fa-history me-2"></i>Recent Transactions (Last 5)</h6>
                        </div>
                        <div class="section-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Amount</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recentTransactionsBody">
                                        <!-- Transactions will be loaded here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="section-footer text-center py-3">
                            <a href="#" id="viewAllTransactions" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-list me-1"></i>View All Transactions
                            </a>
                        </div>
                    </div>

                    <!-- Validation Messages -->
                    <div class="alert alert-warning border-warning" id="validationAlert" style="display: none;">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle me-3 fa-lg"></i>
                            <div>
                                <h6 class="mb-1">Validation Warning</h6>
                                <span id="validationMessage"></span>
                            </div>
                        </div>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger border-danger">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-circle me-3 fa-lg"></i>
                                <div>
                                    <h6 class="mb-1">Please fix the following errors:</h6>
                                    <ul class="mb-0 ps-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                        <a href="{{ route('head-office.savings.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                            <i class="fas fa-save me-2"></i>Create Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar with Guidelines -->
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Guidelines & Information
                </h5>
            </div>
            <div class="card-body-custom">
                <!-- Head Office Authority Information -->
                @if(auth()->user()->isHeadOffice())
                <div class="alert alert-primary border-primary mb-4">
                    <h6><i class="fas fa-crown me-2"></i>Head Office Authority</h6>
                    <ul class="mb-0 small">
                        <li><strong>Full Withdrawal Authority:</strong> No limits or approval requirements</li>
                        <li><strong>Force Withdrawal:</strong> Can override insufficient balances</li>
                        <li><strong>Auto-Approval:</strong> All transactions auto-approved</li>
                        <li><strong>No Daily/Monthly Limits:</strong> Unlimited transaction amounts</li>
                        <li><strong>Audit Trail:</strong> All actions logged with Head Office flag</li>
                    </ul>
                </div>
                @endif

                <!-- Receipt Information -->
                <div class="alert alert-info border-info mb-4">
                    <h6><i class="fas fa-receipt me-2"></i>Receipt Information</h6>
                    <p class="mb-2">After successful transactions:</p>
                    <ul class="mb-0 small">
                        <li><strong>System-generated receipt:</strong> Automatic receipt number</li>
                        <li><strong>Print receipt:</strong> Professional receipt design</li>
                        <li><strong>For cash transactions:</strong> Always print receipt</li>
                        <li><strong>Member copy:</strong> Give printed receipt to member</li>
                        <li><strong>Office copy:</strong> Keep for your records</li>
                    </ul>
                </div>

                <div class="alert alert-warning">
                    <h6><i class="fas fa-lightbulb me-2"></i>Important Notes:</h6>
                    <ul class="mb-0">
                        <li>Minimum transaction amount: UGX 1</li>
                        <li>Maximum transaction amount: UGX 10,000,000,000</li>
                        <li>Always print receipt for cash transactions</li>
                        @if(!auth()->user()->isHeadOffice())
                        <li>Withdrawals over UGX 50,000,000 require approval</li>
                        @endif
                        <li>Verify member balance before withdrawal</li>
                        <li>Transactions are auto-verified by Head Office</li>
                    </ul>
                </div>

                <!-- Quick Balance Check -->
                <div class="mt-4">
                    <h6><i class="fas fa-search-dollar me-2"></i>Quick Balance Check:</h6>
                    <div class="input-group mb-3">
                        <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                        <input type="text" class="form-control" id="checkMember" placeholder="Enter member number">
                        <button class="btn btn-outline-primary" type="button" id="checkBalanceBtn">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <div id="balanceResult" class="mt-2"></div>
                </div>

                <!-- Today's Statistics -->
                <div class="mt-4">
                    <h6><i class="fas fa-chart-bar me-2"></i>Today's Statistics:</h6>
                    <div class="list-group">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-arrow-down text-success me-2"></i>Total Deposits</span>
                            <span class="badge bg-success rounded-pill" id="todayDeposits">UGX 0</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-arrow-up text-danger me-2"></i>Total Withdrawals</span>
                            <span class="badge bg-danger rounded-pill" id="todayWithdrawals">UGX 0</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-exchange-alt text-primary me-2"></i>Transactions Count</span>
                            <span class="badge bg-primary rounded-pill" id="todayCount">0</span>
                        </div>
                    </div>
                </div>

                <!-- Transaction Limits -->
                <div class="mt-4">
                    <h6><i class="fas fa-tachometer-alt me-2"></i>Transaction Limits:</h6>
                    <div class="card border-0 bg-light">
                        <div class="card-body p-3">
                            <div class="row g-2">
                                <div class="col-6">
                                    <small class="text-muted d-block">Min Deposit</small>
                                    <strong>UGX 1</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Min Withdrawal</small>
                                    <strong>UGX 1</strong>
                                </div>
                                @if(auth()->user()->isHeadOffice())
                                <div class="col-12 mt-2">
                                    <small class="text-muted d-block">Head Office</small>
                                    <strong class="text-primary">NO LIMITS</strong>
                                </div>
                                @else
                                <div class="col-12 mt-2">
                                    <small class="text-muted d-block">Approval Required</small>
                                    <strong class="text-warning">Over UGX 50M</strong>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Fix layout spacing */
    .row {
        margin-left: -8px;
        margin-right: -8px;
    }

    .col-lg-8, .col-lg-4 {
        padding-left: 8px;
        padding-right: 8px;
    }

    /* Card styling */
    .card-custom {
        background: #fff;
        border-radius: 8px;
        border: 1px solid #dee2e6;
        margin-bottom: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .card-header-custom {
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        padding: 12px 16px;
        border-radius: 8px 8px 0 0;
    }

    .card-body-custom {
        padding: 16px;
    }

    /* Section cards */
    .section-card {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        margin-bottom: 16px;
    }

    .section-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: 1px solid #dee2e6;
        padding: 10px 16px;
        border-radius: 6px 6px 0 0;
        color: #495057;
        font-size: 0.95rem;
    }

    .section-body {
        padding: 16px;
    }

    .section-footer {
        background: #f8f9fa;
        border-top: 1px solid #dee2e6;
        padding: 12px 16px;
        border-radius: 0 0 6px 6px;
    }

    /* Simple Modal Styling */
    .modal-sm {
        max-width: 400px;
    }

    /* Head Office specific styles */
    .head-office-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
        padding: 4px 8px;
        font-size: 0.75rem;
    }

    .force-withdrawal-warning {
        border-left: 3px solid #dc3545;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.8; }
        100% { opacity: 1; }
    }

    /* Select2 styling */
    .select2-container--bootstrap-5 .select2-selection--single {
        height: calc(1.5em + 0.75rem + 2px);
        padding: 0.375rem 0.75rem;
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        padding-left: 0;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
        height: 100%;
    }

    /* Balance boxes */
    .balance-box {
        padding: 8px;
        background: #fff;
        border-radius: 5px;
        border: 1px solid #e9ecef;
    }

    .balance-box h4 {
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 2px;
    }

    .balance-box small {
        font-size: 0.75rem;
    }

    /* Member search results */
    .member-search-result {
        cursor: pointer;
        transition: all 0.2s;
        border-left: 2px solid transparent;
        padding: 8px 12px;
        border-bottom: 1px solid #f0f0f0;
    }

    .member-search-result:hover {
        background-color: #f8f9fa;
        border-left-color: #0d6efd;
        transform: translateX(1px);
    }

    .member-search-result h6 {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 2px;
    }

    /* Table styling */
    #recentTransactionsBody tr {
        font-size: 0.8rem;
        transition: background-color 0.2s;
    }

    #recentTransactionsBody tr:hover {
        background-color: #f8f9fa;
    }

    /* Badge styling - Improved */
    .badge {
        font-weight: 600;
        padding: 3px 6px;
        font-size: 0.7rem;
        border-radius: 4px;
        line-height: 1.2;
    }

    .badge.bg-success {
        background-color: #198754 !important;
    }

    .badge.bg-danger {
        background-color: #dc3545 !important;
    }

    .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #000;
    }

    .badge.bg-primary {
        background-color: #0d6efd !important;
    }

    .badge.bg-secondary {
        background-color: #6c757d !important;
    }

    /* Form validation */
    #amountStatus {
        padding: 5px 8px;
        background: #f8f9fa;
        border-radius: 4px;
        margin-top: 6px;
        font-size: 0.85rem;
    }

    #amountStatus .text-success {
        color: #198754 !important;
        font-weight: 500;
    }

    #amountStatus .text-warning {
        color: #ffc107 !important;
        font-weight: 500;
    }

    #amountStatus .text-danger {
        color: #dc3545 !important;
        font-weight: 500;
    }

    /* Currency display */
    #currentBalance, #availableBalance {
        font-weight: 700;
        letter-spacing: 0.3px;
        font-size: 1rem;
    }

    #currentBalance .currency, #availableBalance .currency {
        font-size: 0.7em;
        font-weight: 400;
    }

    /* Input groups */
    .input-group-text {
        background-color: #f8f9fa;
        border-color: #ced4da;
        font-size: 0.875rem;
    }

    /* Alert styling */
    .alert {
        border-radius: 6px;
        border: 1px solid;
        padding: 12px 16px;
        margin-bottom: 12px;
    }

    .alert ul {
        padding-left: 20px;
        margin-bottom: 0;
    }

    .alert ul li {
        margin-bottom: 2px;
        font-size: 0.875rem;
    }

    /* Button styling */
    .btn {
        border-radius: 5px;
        font-weight: 500;
        padding: 6px 12px;
        font-size: 0.875rem;
    }

    .btn-outline-primary:hover {
        transform: translateY(-1px);
        transition: all 0.2s;
    }

    /* List group */
    .list-group-item {
        border: 1px solid #e9ecef;
        padding: 8px 12px;
        font-size: 0.875rem;
    }

    /* Form label styling */
    .form-label {
        font-weight: 500;
        margin-bottom: 4px;
        font-size: 0.875rem;
    }

    /* Input field spacing */
    .form-control, .form-select {
        padding: 6px 12px;
        font-size: 0.875rem;
        border-radius: 5px;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-body-custom {
            padding: 12px;
        }

        .card-header-custom {
            padding: 10px 12px;
            font-size: 0.9rem;
        }

        .section-body, .section-header {
            padding: 12px;
        }

        h5 {
            font-size: 1rem;
        }
        h6 {
            font-size: 0.9rem;
        }

        .col-md-6 {
            margin-bottom: 12px;
        }

        .balance-box h4 {
            font-size: 1rem;
        }

        .row {
            margin-left: -6px;
            margin-right: -6px;
        }

        .col-lg-8, .col-lg-4 {
            padding-left: 6px;
            padding-right: 6px;
        }
    }

    @media (max-width: 576px) {
        .card-custom {
            border-radius: 6px;
            margin-bottom: 12px;
        }

        .btn {
            width: 100%;
            margin-bottom: 8px;
            padding: 8px 12px;
        }

        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 8px;
        }

        .row {
            margin-left: -4px;
            margin-right: -4px;
        }

        .col-lg-8, .col-lg-4 {
            padding-left: 4px;
            padding-right: 4px;
        }
    }

    /* Spacing utilities */
    .mb-1 {
        margin-bottom: 0.25rem !important;
    }
    .mb-2 {
        margin-bottom: 0.5rem !important;
    }
    .mb-3 {
        margin-bottom: 0.75rem !important;
    }
    .mb-4 {
        margin-bottom: 1rem !important;
    }
    .mt-1 {
        margin-top: 0.25rem !important;
    }
    .mt-2 {
        margin-top: 0.5rem !important;
    }
    .mt-3 {
        margin-top: 0.75rem !important;
    }
    .mt-4 {
        margin-top: 1rem !important;
    }
    .py-2 {
        padding-top: 0.5rem !important;
        padding-bottom: 0.5rem !important;
    }
    .py-3 {
        padding-top: 0.75rem !important;
        padding-bottom: 0.75rem !important;
    }
    .px-3 {
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
    }
    .gap-2 {
        gap: 0.5rem !important;
    }
    .gap-3 {
        gap: 0.75rem !important;
    }

    /* Font sizing */
    small, .small {
        font-size: 0.8rem !important;
    }
    .form-text {
        font-size: 0.75rem !important;
    }
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
    // Initialize jsPDF
    const { jsPDF } = window.jspdf;

    // Check if user is Head Office
    const isHeadOffice = {{ auth()->user()->isHeadOffice() ? 'true' : 'false' }};
    const userRole = '{{ auth()->user()->role }}';

    // Helper function to format UGX amounts
    function formatUGX(amount) {
        if (typeof amount !== 'number') {
            amount = parseFloat(amount) || 0;
        }

        // If amount is 0 or very small
        if (amount === 0) return 'UGX 0';

        // For large amounts, use K, M, B notation
        if (amount >= 1000000000) {
            return 'UGX ' + (amount / 1000000000).toFixed(1).replace(/\.0$/, '') + 'B';
        }
        if (amount >= 1000000) {
            return 'UGX ' + (amount / 1000000).toFixed(1).replace(/\.0$/, '') + 'M';
        }
        if (amount >= 1000) {
            return 'UGX ' + (amount / 1000).toFixed(1).replace(/\.0$/, '') + 'K';
        }

        // For amounts less than 1000, show full number
        return 'UGX ' + amount.toLocaleString('en-US');
    }

    // Helper function to format UGX with commas for receipts
    function formatUGXFull(amount) {
        if (typeof amount !== 'number') {
            amount = parseFloat(amount) || 0;
        }
        return 'UGX ' + amount.toLocaleString('en-US');
    }

    // Helper function to get numeric value from formatted UGX string
    function parseUGX(ugxString) {
        if (!ugxString) return 0;
        // Remove UGX, commas, and spaces
        const numericString = ugxString.replace(/UGX|,|\s/g, '');
        // Handle K, M, B notation
        if (ugxString.includes('K')) {
            return parseFloat(numericString) * 1000;
        }
        if (ugxString.includes('M')) {
            return parseFloat(numericString) * 1000000;
        }
        if (ugxString.includes('B')) {
            return parseFloat(numericString) * 1000000000;
        }
        return parseFloat(numericString) || 0;
    }

    $(document).ready(function() {
        console.log('Transaction page loaded');
        console.log('Head Office Authority:', isHeadOffice);
        console.log('User Role:', userRole);

        // If success message exists and there's a transaction, auto-open receipt modal
        @if(session('success') && session('transaction_id'))
            setTimeout(function() {
                var receiptModal = new bootstrap.Modal(document.getElementById('receiptModal'));
                receiptModal.show();
            }, 1000);
        @endif

        // Initialize Select2 with search
        $('.select2').select2({
            theme: 'bootstrap-5',
            placeholder: 'Select or search for a member',
            width: '100%',
            minimumInputLength: 1,
            ajax: {
                url: '{{ route("head-office.savings.search-members") }}',
                type: 'POST',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        _token: '{{ csrf_token() }}',
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.results
                    };
                },
                cache: true
            }
        });

        // Toggle member search card
        $('#toggleMemberSearch').click(function() {
            var $icon = $(this).find('i');
            $('#memberSearchCard').slideToggle(300, function() {
                if ($(this).is(':visible')) {
                    $icon.removeClass('fa-search').addClass('fa-times');
                    $('#quickMemberSearch').focus();
                } else {
                    $icon.removeClass('fa-times').addClass('fa-search');
                }
            });
        });

        // Quick member search
        $('#searchMemberBtn').click(function() {
            performQuickSearch();
        });

        $('#quickMemberSearch').keypress(function(e) {
            if (e.which == 13) {
                performQuickSearch();
                return false;
            }
        });

        function performQuickSearch() {
            var searchTerm = $('#quickMemberSearch').val().trim();
            var searchBy = $('#searchBy').val();

            if (!searchTerm) {
                $('#searchResults').hide();
                showToast('Please enter search term', 'warning');
                return;
            }

            $.ajax({
                url: '{{ route("head-office.savings.search-members") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    search: searchTerm,
                    search_by: searchBy,
                    quick: true
                },
                beforeSend: function() {
                    $('#memberResultsList').html(`
                        <div class="text-center p-3">
                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span class="ms-2">Searching members...</span>
                        </div>
                    `);
                    $('#searchResults').show();
                },
                success: function(response) {
                    if (response.results && response.results.length > 0) {
                        var html = '';
                        $.each(response.results, function(index, member) {
                            var balance = parseFloat(member.balance) || 0;
                            var available = parseFloat(member.available) || 0;

                            html += `
                            <a href="#" class="list-group-item list-group-item-action member-search-result"
                               data-member-id="${member.id}"
                               data-balance="${balance}"
                               data-available="${available}"
                               data-member-number="${member.member_number || 'N/A'}"
                               data-phone="${member.phone || 'N/A'}"
                               data-email="${member.email || 'N/A'}">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">${member.text}</h6>
                                        <small class="text-muted">
                                            <i class="fas fa-id-badge me-1"></i>${member.member_number || 'N/A'}
                                            <i class="fas fa-phone ms-2 me-1"></i>${member.phone || 'N/A'}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <div class="text-success fw-bold">${formatUGX(balance)}</div>
                                        <small class="text-muted">Available: ${formatUGX(available)}</small>
                                    </div>
                                </div>
                            </a>
                            `;
                        });
                        $('#memberResultsList').html(html);
                    } else {
                        $('#memberResultsList').html(`
                            <div class="text-center p-3 text-muted">
                                <i class="fas fa-user-slash fa-lg mb-2"></i>
                                <p class="mb-0">No members found</p>
                                <small>Try a different search term</small>
                            </div>
                        `);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Search error:', error);
                    $('#memberResultsList').html(`
                        <div class="text-center p-3 text-danger">
                            <i class="fas fa-exclamation-triangle fa-lg mb-2"></i>
                            <p class="mb-0">Error searching members</p>
                            <small>Please try again</small>
                        </div>
                    `);
                }
            });
        }

        // Select member from search results
        $(document).on('click', '.member-search-result', function(e) {
            e.preventDefault();
            var memberId = $(this).data('member-id');
            var memberText = $(this).find('h6').text().trim();

            // Set the select2 value
            if ($('#user_id').find('option[value="' + memberId + '"]').length === 0) {
                var newOption = new Option(memberText, memberId, true, true);
                $('#user_id').append(newOption);
            }

            $('#user_id').val(memberId).trigger('change');

            // Update member details
            updateMemberDetails(
                $(this).data('balance'),
                $(this).data('available'),
                $(this).data('member-number'),
                $(this).data('phone'),
                $(this).data('email')
            );

            // Hide search results
            $('#searchResults').slideUp();
            $('#quickMemberSearch').val('');

            // Show success message
            showToast('Member selected successfully', 'success');
        });

        // Update member details when select2 changes
        $('#user_id').on('change', function() {
            var selected = $(this).find('option:selected');
            var memberId = $(this).val();

            if (memberId && memberId !== '') {
                var balance = parseFloat(selected.data('balance')) || 0;
                var available = parseFloat(selected.data('available')) || 0;
                var memberNumber = selected.data('member-number') || 'N/A';
                var phone = selected.data('phone') || 'N/A';
                var email = selected.data('email') || 'N/A';

                updateMemberDetails(balance, available, memberNumber, phone, email);

                // Load recent transactions
                loadRecentTransactions(memberId);
            } else {
                hideMemberDetails();
            }

            checkWithdrawalEligibility();
        });

        function updateMemberDetails(balance, available, memberNumber, phone, email) {
            // Format numbers
            balance = parseFloat(balance) || 0;
            available = parseFloat(available) || 0;

            // Update balance display with formatting
            $('#currentBalance').html(formatUGX(balance));
            $('#availableBalance').html(formatUGX(available));
            $('#balanceUpdated').text('Just now');

            // Update member details
            $('#detailMemberNumber').text(memberNumber);
            $('#detailPhone').text(phone);
            $('#detailEmail').text(email);
            $('#memberDetails').slideDown();

            // Show recent transactions card
            $('#recentTransactionsCard').slideDown();

            // Show/hide max withdrawal button
            if ($('#transaction_type').val() === 'withdrawal' && available > 0) {
                $('#maxWithdrawBtn').show();
            } else {
                $('#maxWithdrawBtn').hide();
            }
        }

        function hideMemberDetails() {
            $('#currentBalance').text('UGX 0');
            $('#availableBalance').text('UGX 0');
            $('#balanceUpdated').text('-');
            $('#memberDetails').slideUp();
            $('#recentTransactionsCard').slideUp();
            $('#maxWithdrawBtn').hide();
        }

        // Load recent transactions
        function loadRecentTransactions(memberId) {
            $.ajax({
                url: '{{ route("head-office.savings.recent-transactions") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    user_id: memberId,
                    limit: 5
                },
                beforeSend: function() {
                    $('#recentTransactionsBody').html(`
                        <tr>
                            <td colspan="5" class="text-center py-2">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <span class="ms-2">Loading transactions...</span>
                            </td>
                        </tr>
                    `);
                },
                success: function(response) {
                    if (response.success && response.transactions && response.transactions.length > 0) {
                        var html = '';
                        $.each(response.transactions, function(index, transaction) {
                            var typeBadge = transaction.type === 'deposit' ?
                                '<span class="badge bg-success">Deposit</span>' :
                                '<span class="badge bg-danger">Withdrawal</span>';

                            var statusClass = 'secondary';
                            if (transaction.status === 'completed') statusClass = 'success';
                            else if (transaction.status === 'pending') statusClass = 'warning';
                            else if (transaction.status === 'verified') statusClass = 'info';

                            var statusBadge = `<span class="badge bg-${statusClass}">${transaction.status}</span>`;

                            // Format amount
                            var amount = parseFloat(transaction.amount) || 0;
                            var formattedAmount = formatUGX(amount);

                            html += `
                            <tr>
                                <td>${transaction.date}</td>
                                <td>${typeBadge}</td>
                                <td class="${transaction.type === 'deposit' ? 'text-success' : 'text-danger'} fw-bold">
                                    ${transaction.type === 'deposit' ? '+' : '-'}${formattedAmount}
                                </td>
                                <td>${transaction.description || '-'}</td>
                                <td>${statusBadge}</td>
                            </tr>
                            `;
                        });
                        $('#recentTransactionsBody').html(html);

                        // Update view all link
                        $('#viewAllTransactions').attr('href',
                            '{{ route("head-office.savings.index") }}?user=' + memberId
                        );
                    } else {
                        $('#recentTransactionsBody').html(`
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                <i class="fas fa-inbox fa-lg mb-2"></i>
                                <p class="mb-0">No recent transactions found</p>
                            </td>
                        </tr>
                        `);
                    }
                },
                error: function() {
                    $('#recentTransactionsBody').html(`
                    <tr>
                        <td colspan="5" class="text-center text-danger py-3">
                            <i class="fas fa-exclamation-triangle fa-lg mb-2"></i>
                            <p class="mb-0">Error loading transactions</p>
                        </td>
                    </tr>
                    `);
                }
            });
        }

        // Load today's statistics
        function loadTodayStatistics() {
            $.ajax({
                url: '{{ route("head-office.savings.today-statistics") }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        var deposits = parseFloat(response.deposits) || 0;
                        var withdrawals = parseFloat(response.withdrawals) || 0;

                        $('#todayDeposits').text(formatUGX(deposits));
                        $('#todayWithdrawals').text(formatUGX(withdrawals));
                        $('#todayCount').text(response.count || 0);
                    }
                },
                error: function() {
                    // Silently fail for statistics
                    console.log('Failed to load today statistics');
                }
            });
        }

        // Max withdrawal button
        $('#maxWithdrawBtn').click(function() {
            var availableText = $('#availableBalance').text();
            var available = parseUGX(availableText);

            if (available > 0) {
                $('#amount').val(available).trigger('input');
                showToast('Maximum available amount set', 'info');
            }
        });

        // Function to show/hide fields based on transaction type
        function toggleTransactionFields() {
            var type = $('#transaction_type').val();

            if (type === 'withdrawal') {
                $('.withdrawal-field').slideDown();
                $('.withdrawal-required').show();
                $('#withdrawal_purpose').prop('required', true);

                // Show max button if member has available balance
                var availableText = $('#availableBalance').text();
                var available = parseUGX(availableText);
                if (available > 0) {
                    $('#maxWithdrawBtn').show();
                }

                // For Head Office, hide approval fields
                if (isHeadOffice) {
                    $('.approval-field').hide();
                    $('#requires_approval').prop('checked', false);
                }
            } else {
                $('.withdrawal-field').slideUp();
                $('.withdrawal-required').hide();
                $('#maxWithdrawBtn').hide();
                $('#withdrawal_purpose').prop('required', false);
                $('#withdrawal_purpose').val('');
                $('#requires_approval').prop('checked', false);
                $('.approval-field').slideUp();
            }

            updateAmountStatus();
        }

        // Update amount status message
        function updateAmountStatus() {
            var type = $('#transaction_type').val();
            var amount = parseFloat($('#amount').val()) || 0;
            var availableText = $('#availableBalance').text();
            var available = parseUGX(availableText);

            if (type === 'withdrawal' && amount > 0) {
                if (amount > available) {
                    if (isHeadOffice) {
                        // For Head Office, show force withdrawal option instead of blocking
                        var difference = amount - available;
                        $('#amountStatus').html(`
                            <span class="text-danger">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                Amount exceeds available balance by ${formatUGX(difference)}
                            </span>
                        `);
                        // Show force withdrawal section for Head Office
                        $('#forceWithdrawalSection').slideDown();
                        // Don't disable submit - Head Office can force
                        $('#submitBtn').prop('disabled', false).removeClass('disabled');
                    } else {
                        // For non-Head Office, block and disable
                        $('#amountStatus').html('<span class="text-danger"><i class="fas fa-exclamation-circle me-1"></i> Amount exceeds available balance</span>');
                        $('#submitBtn').prop('disabled', true).addClass('disabled');
                    }
                } else if (amount > 50000000) { // UGX 50M
                    if (isHeadOffice) {
                        // Head Office: No approval needed
                        $('#amountStatus').html('<span class="text-success"><i class="fas fa-check-circle me-1"></i> Valid amount (Head Office - No approval needed)</span>');
                        $('#requires_approval').prop('checked', false);
                        toggleApprovalNotes();
                        $('#submitBtn').prop('disabled', false).removeClass('disabled');
                        hideValidation();
                    } else {
                        // Non-Head Office: Approval needed
                        $('#amountStatus').html('<span class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i> Requires approval (over UGX 50M)</span>');
                        $('#requires_approval').prop('checked', true);
                        toggleApprovalNotes();
                        $('#submitBtn').prop('disabled', false).removeClass('disabled');
                        hideValidation();
                    }
                } else if (amount >= 1) {
                    $('#amountStatus').html('<span class="text-success"><i class="fas fa-check-circle me-1"></i> Valid amount</span>');
                    $('#submitBtn').prop('disabled', false).removeClass('disabled');
                    hideValidation();
                } else {
                    $('#amountStatus').html('<span class="text-danger"><i class="fas fa-exclamation-circle me-1"></i> Minimum UGX 1</span>');
                    $('#submitBtn').prop('disabled', true).addClass('disabled');
                }

                // Hide force withdrawal if amount is within available balance
                if (amount <= available) {
                    $('#forceWithdrawalSection').slideUp();
                    $('#force_withdrawal').prop('checked', false);
                    toggleOverrideReason();
                }
            } else if (type === 'deposit' && amount > 0) {
                if (amount >= 1) {
                    $('#amountStatus').html('<span class="text-success"><i class="fas fa-check-circle me-1"></i> Valid amount</span>');
                    $('#submitBtn').prop('disabled', false).removeClass('disabled');
                } else {
                    $('#amountStatus').html('<span class="text-danger"><i class="fas fa-exclamation-circle me-1"></i> Minimum UGX 1</span>');
                    $('#submitBtn').prop('disabled', true).addClass('disabled');
                }
            } else {
                $('#amountStatus').html('<span class="text-muted"><i class="fas fa-info-circle me-1"></i> Enter transaction amount</span>');
                $('#submitBtn').prop('disabled', false).removeClass('disabled');
            }
        }

        // Function to show/hide approval notes field
        function toggleApprovalNotes() {
            if ($('#requires_approval').is(':checked')) {
                $('.approval-field').slideDown();
            } else {
                $('.approval-field').slideUp();
            }
        }

        // Toggle override reason field
        $('#force_withdrawal').change(function() {
            toggleOverrideReason();
        });

        function toggleOverrideReason() {
            if ($('#force_withdrawal').is(':checked')) {
                $('#overrideReasonSection').slideDown();
                $('#override_reason').prop('required', true);
            } else {
                $('#overrideReasonSection').slideUp();
                $('#override_reason').prop('required', false);
            }
        }

        // Function to check withdrawal eligibility
        function checkWithdrawalEligibility() {
            var type = $('#transaction_type').val();
            var amount = parseFloat($('#amount').val()) || 0;
            var availableText = $('#availableBalance').text();
            var available = parseUGX(availableText);
            var forceWithdrawal = $('#force_withdrawal').is(':checked');

            if (type === 'withdrawal' && amount > 0) {
                if (amount > available) {
                    if (isHeadOffice && forceWithdrawal) {
                        // Head Office can force withdrawal with reason
                        showValidation('This is a force withdrawal. Please provide a reason for overriding normal limits.');
                        $('#submitBtn').prop('disabled', false).removeClass('disabled');
                    } else if (isHeadOffice) {
                        // Head Office can choose to force withdrawal
                        showValidation('Amount exceeds available balance. Head Office can use "Force Withdrawal" to proceed.');
                        $('#forceWithdrawalSection').slideDown();
                        $('#submitBtn').prop('disabled', false).removeClass('disabled');
                    } else {
                        // Non-Head Office blocked
                        showValidation('Withdrawal amount exceeds available balance. Available: ' + formatUGX(available));
                        $('#submitBtn').prop('disabled', true).addClass('disabled');
                    }
                } else if (amount > 50000000) { // UGX 50M
                    if (isHeadOffice) {
                        showValidation('Head Office: No approval required regardless of amount.');
                        $('#requires_approval').prop('checked', false);
                        toggleApprovalNotes();
                        $('#submitBtn').prop('disabled', false).removeClass('disabled');
                        hideValidation();
                    } else {
                        showValidation('Withdrawals over UGX 50M require approval. The "Requires Approval" checkbox will be checked automatically.');
                        $('#requires_approval').prop('checked', true);
                        toggleApprovalNotes();
                        $('#submitBtn').prop('disabled', false).removeClass('disabled');
                        hideValidation();
                    }
                } else {
                    hideValidation();
                    $('#submitBtn').prop('disabled', false).removeClass('disabled');
                }
            } else {
                hideValidation();
                $('#submitBtn').prop('disabled', false).removeClass('disabled');
            }

            updateAmountStatus();
        }

        // Function to show validation message
        function showValidation(message) {
            $('#validationMessage').text(message);
            $('#validationAlert').slideDown();
        }

        // Function to hide validation message
        function hideValidation() {
            $('#validationAlert').slideUp();
        }

        // Check balance function
        $('#checkBalanceBtn').click(function() {
            var memberNumber = $('#checkMember').val().trim();
            if (!memberNumber) {
                $('#balanceResult').html('<div class="alert alert-warning py-2">Please enter a member number</div>');
                return;
            }

            $.ajax({
                url: '{{ route("head-office.savings.check-balance") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    member_number: memberNumber
                },
                beforeSend: function() {
                    $('#balanceResult').html(`
                        <div class="alert alert-info py-2">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                            Checking balance...
                        </div>
                    `);
                },
                success: function(response) {
                    if (response.success) {
                        var balance = parseFloat(response.balance) || 0;
                        var available = parseFloat(response.available) || 0;

                        $('#balanceResult').html(`
                            <div class="alert alert-success py-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-2">${response.member_name}</h6>
                                        <p class="mb-1"><strong>Member #:</strong> ${response.member_number}</p>
                                        <p class="mb-1"><strong>Total Balance:</strong> ${formatUGX(balance)}</p>
                                        <p class="mb-0"><strong>Available Balance:</strong> ${formatUGX(available)}</p>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectMemberByNumber('${response.member_number}')">
                                        Select
                                    </button>
                                </div>
                            </div>
                        `);
                    } else {
                        $('#balanceResult').html(`
                            <div class="alert alert-danger py-2">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                ${response.message || 'Member not found'}
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#balanceResult').html(`
                        <div class="alert alert-danger py-2">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Error checking balance. Please try again.
                        </div>
                    `);
                }
            });
        });

        // Helper function to select member by member number
        window.selectMemberByNumber = function(memberNumber) {
            // Find and select the member
            var $option = $('#user_id').find('option').filter(function() {
                return $(this).text().includes(memberNumber);
            }).first();

            if ($option.length > 0) {
                $('#user_id').val($option.val()).trigger('change');
                showToast('Member selected', 'success');
            } else {
                showToast('Member not found in dropdown', 'warning');
            }
        };

        // Helper function to show toast messages
        function showToast(message, type = 'info') {
            // Create toast element
            var toastId = 'toast-' + Date.now();
            var bgClass = type === 'success' ? 'bg-success' :
                         type === 'warning' ? 'bg-warning' :
                         type === 'danger' ? 'bg-danger' : 'bg-info';

            var toastHtml = `
                <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            `;

            // Add to container
            var $container = $('#toastContainer');
            if ($container.length === 0) {
                $container = $('<div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>');
                $('body').append($container);
            }

            $container.append(toastHtml);

            // Show toast
            var toast = new bootstrap.Toast(document.getElementById(toastId));
            toast.show();

            // Remove after hidden
            document.getElementById(toastId).addEventListener('hidden.bs.toast', function () {
                $(this).remove();
            });
        }

        // Event Listeners
        $('#transaction_type').change(function() {
            toggleTransactionFields();
            checkWithdrawalEligibility();
        });

        $('#requires_approval').change(function() {
            toggleApprovalNotes();
        });

        $('#amount').on('input', function() {
            checkWithdrawalEligibility();
        });

        // Form submission
        $('#transactionForm').submit(function(e) {
            var type = $('#transaction_type').val();
            var amount = parseFloat($('#amount').val()) || 0;
            var availableText = $('#availableBalance').text();
            var available = parseUGX(availableText);
            var forceWithdrawal = $('#force_withdrawal').is(':checked');
            var overrideReason = $('#override_reason').val();

            // Final validation
            if (type === 'withdrawal' && amount > available) {
                if (isHeadOffice && forceWithdrawal) {
                    if (!overrideReason || overrideReason.trim() === '') {
                        e.preventDefault();
                        showValidation('Please provide a reason for forcing this withdrawal.');
                        $('html, body').animate({
                            scrollTop: $('#validationAlert').offset().top - 100
                        }, 500);
                        return false;
                    }
                    // Allow forced withdrawal for Head Office
                } else if (!isHeadOffice) {
                    e.preventDefault();
                    showValidation('Cannot submit: Withdrawal amount exceeds available balance.');
                    $('html, body').animate({
                        scrollTop: $('#validationAlert').offset().top - 100
                    }, 500);
                    return false;
                }
            }

            // Show loading on submit button
            var $submitBtn = $('#submitBtn');
            var originalText = $submitBtn.html();
            $submitBtn.prop('disabled', true).html(`
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Processing...
            `);

            // Allow form to submit
            return true;
        });

        // Initialize
        toggleTransactionFields();
        toggleApprovalNotes();
        loadTodayStatistics();

        // Restore old values if validation failed
        @if(old('user_id'))
            setTimeout(function() {
                $('#user_id').val('{{ old("user_id") }}').trigger('change');
            }, 500);
        @endif
        @if(old('transaction_type'))
            $('#transaction_type').val('{{ old("transaction_type") }}').trigger('change');
        @endif
        @if(old('payment_method'))
            $('#payment_method').val('{{ old("payment_method") }}').trigger('change');
        @endif
        @if(old('force_withdrawal'))
            $('#force_withdrawal').prop('checked', true).trigger('change');
        @endif
    });

    // Generate professional receipt HTML
    function generateReceiptHTML() {
        const transactionId = '{{ session("transaction_id") }}' || 'TRN-' + Date.now();
        const memberName = '{{ session("member_name") }}' || 'N/A';
        const memberNumber = '{{ session("member_number") }}' || 'N/A';
        const amount = parseFloat('{{ session("amount") }}') || 0;
        const transactionType = '{{ session("transaction_type") }}' || 'deposit';
        const paymentMethod = '{{ session("payment_method") }}' || 'cash';
        const transactionDate = new Date().toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
        const transactionTime = new Date().toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });
        const previousBalance = parseFloat('{{ session("previous_balance") }}') || 0;
        const newBalance = parseFloat('{{ session("new_balance") }}') || 0;
        const branchName = '{{ session("branch_name") }}' || 'Head Office';
        const tellerName = '{{ auth()->user()->name ?? "System" }}';
        const isForceWithdrawal = {{ session('force_withdrawal') ? 'true' : 'false' }};
        const isHeadOfficeTransaction = {{ session('is_head_office_transaction') ? 'true' : 'false' }};

        return `
            <div class="receipt-container" id="printableReceipt">
                ${isForceWithdrawal ? '<div class="receipt-watermark">FORCE WITHDRAWAL</div>' : ''}
                ${isHeadOfficeTransaction ? '<div class="receipt-watermark">HEAD OFFICE</div>' : ''}

                <div class="receipt-header">
                    <div class="receipt-company">COOPERATIVE BANK LTD</div>
                    <div class="receipt-title">${isHeadOfficeTransaction ? 'HEAD OFFICE' : ''} TRANSACTION RECEIPT</div>
                    <div class="receipt-address">Kampala Road, Kampala</div>
                    <div class="receipt-address">Tel: 0414-123456 | Email: info@cbl.co.ug</div>
                    <div class="receipt-subtitle">Branch: ${branchName}</div>
                </div>

                <div class="receipt-body">
                    <div class="receipt-row">
                        <span><strong>Receipt No:</strong></span>
                        <span><strong>${transactionId}</strong></span>
                    </div>
                    <div class="receipt-row">
                        <span>Date:</span>
                        <span>${transactionDate}</span>
                    </div>
                    <div class="receipt-row">
                        <span>Time:</span>
                        <span>${transactionTime}</span>
                    </div>

                    <div class="receipt-divider"></div>

                    <div class="receipt-row">
                        <span>Member Name:</span>
                        <span><strong>${memberName}</strong></span>
                    </div>
                    <div class="receipt-row">
                        <span>Member Number:</span>
                        <span>${memberNumber}</span>
                    </div>

                    <div class="receipt-divider"></div>

                    <div class="receipt-row">
                        <span>Transaction Type:</span>
                        <span class="${transactionType === 'deposit' ? 'deposit-text' : 'withdrawal-text'}">
                            <strong>${transactionType.toUpperCase()}</strong>
                        </span>
                    </div>
                    <div class="receipt-row">
                        <span>Payment Method:</span>
                        <span>${paymentMethod.toUpperCase()}</span>
                    </div>
                    <div class="receipt-row">
                        <span>Amount:</span>
                        <span><strong>${formatUGXFull(amount)}</strong></span>
                    </div>

                    ${isForceWithdrawal ? `
                    <div class="force-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        FORCE WITHDRAWAL - HEAD OFFICE AUTHORIZED
                    </div>
                    ` : ''}

                    <div class="receipt-divider"></div>

                    <div class="receipt-row">
                        <span>Previous Balance:</span>
                        <span>${formatUGXFull(previousBalance)}</span>
                    </div>
                    <div class="receipt-row">
                        <span>Transaction Amount:</span>
                        <span class="${transactionType === 'deposit' ? 'deposit-text' : 'withdrawal-text'}">
                            ${transactionType === 'deposit' ? '+' : '-'}${formatUGXFull(amount)}
                        </span>
                    </div>
                    <div class="receipt-row receipt-total">
                        <span>New Balance:</span>
                        <span><strong>${formatUGXFull(newBalance)}</strong></span>
                    </div>

                    <div class="receipt-divider"></div>

                    <div class="receipt-row">
                        <span>Processed By:</span>
                        <span><strong>${tellerName}</strong></span>
                    </div>
                    <div class="receipt-row">
                        <span>Authorization:</span>
                        <span><strong>${isHeadOfficeTransaction ? 'HEAD OFFICE' : 'BRANCH MANAGER'}</strong></span>
                    </div>

                    <div class="receipt-barcode">
                        *${transactionId}*
                    </div>

                    <div class="receipt-signature">
                        <div class="signature-line"></div>
                        <div class="signature-label">Authorized Signature</div>
                    </div>

                    ${isHeadOfficeTransaction || isForceWithdrawal ? `
                    <div class="receipt-stamp">
                        <div class="stamp-text">
                            ${isForceWithdrawal ? 'FORCE' : 'HEAD OFFICE'}<br>
                            AUTHORIZED
                        </div>
                    </div>
                    ` : ''}
                </div>

                <div class="receipt-footer">
                    <p><strong>Thank you for banking with us!</strong></p>
                    <p><em>This receipt is computer generated and valid without signature</em></p>
                    <p>Keep this receipt for your records</p>
                    <p>Customer Care: 0800-100-200</p>
                    <p>www.cbl.co.ug</p>
                </div>
            </div>
        `;
    }

    // Print receipt function
    function printReceipt() {
        const receiptHTML = generateReceiptHTML();

        // Create a new window for printing
        const printWindow = window.open('', '_blank', 'width=500,height=700');

        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Transaction Receipt - ${'{{ session("transaction_id") }}'}</title>
                <style>
                    @import url('https://fonts.googleapis.com/css2?family=Courier+New:wght@400;700&display=swap');
                    @import url('https://fonts.googleapis.com/css2?family=Libre+Barcode+128&display=swap');

                    body {
                        font-family: 'Courier New', monospace;
                        margin: 0;
                        padding: 0;
                        background: #fff;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        min-height: 100vh;
                    }

                    .receipt-container {
                        width: 400px;
                        max-width: 100%;
                        background: white;
                        padding: 25px;
                        border: 3px solid #000;
                        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                        margin: 20px auto;
                        position: relative;
                        overflow: hidden;
                    }

                    .receipt-watermark {
                        position: absolute;
                        opacity: 0.08;
                        font-size: 80px;
                        transform: rotate(-45deg);
                        z-index: 0;
                        pointer-events: none;
                        color: #000;
                        top: 35%;
                        left: 10%;
                        font-weight: bold;
                        white-space: nowrap;
                    }

                    .receipt-header {
                        text-align: center;
                        border-bottom: 3px dashed #000;
                        padding-bottom: 20px;
                        margin-bottom: 20px;
                        position: relative;
                        z-index: 1;
                    }

                    .receipt-company {
                        font-size: 20px;
                        font-weight: bold;
                        margin: 0 0 10px 0;
                        text-transform: uppercase;
                        letter-spacing: 1px;
                    }

                    .receipt-title {
                        font-size: 18px;
                        font-weight: bold;
                        margin: 0 0 5px 0;
                        text-transform: uppercase;
                        color: #000;
                    }

                    .receipt-address {
                        font-size: 11px;
                        margin: 3px 0;
                        color: #666;
                        line-height: 1.3;
                    }

                    .receipt-subtitle {
                        font-size: 12px;
                        margin: 8px 0 0 0;
                        color: #333;
                        font-weight: bold;
                    }

                    .receipt-body {
                        font-size: 13px;
                        line-height: 1.5;
                        position: relative;
                        z-index: 1;
                    }

                    .receipt-row {
                        display: flex;
                        justify-content: space-between;
                        margin-bottom: 10px;
                        padding-bottom: 8px;
                        border-bottom: 1px dashed #ccc;
                    }

                    .receipt-row strong {
                        font-weight: bold;
                    }

                    .receipt-divider {
                        border-top: 3px dashed #000;
                        margin: 20px 0;
                        height: 0;
                    }

                    .receipt-total {
                        font-size: 16px;
                        font-weight: bold;
                        margin-top: 20px;
                        padding-top: 15px;
                        border-top: 3px solid #000;
                    }

                    .receipt-footer {
                        text-align: center;
                        margin-top: 25px;
                        font-size: 10px;
                        color: #666;
                        border-top: 2px solid #ccc;
                        padding-top: 15px;
                        position: relative;
                        z-index: 1;
                    }

                    .receipt-signature {
                        margin-top: 30px;
                        padding-top: 15px;
                        border-top: 2px dashed #000;
                    }

                    .signature-line {
                        width: 200px;
                        border-bottom: 2px solid #000;
                        margin: 20px auto 5px auto;
                    }

                    .signature-label {
                        font-size: 11px;
                        text-align: center;
                        margin-top: 5px;
                        font-weight: bold;
                    }

                    .receipt-stamp {
                        position: relative;
                        margin: 25px auto;
                        width: 140px;
                        height: 140px;
                        border: 3px solid #dc3545;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        transform: rotate(-15deg);
                        opacity: 0.9;
                        background: rgba(255, 255, 255, 0.9);
                    }

                    .stamp-text {
                        text-align: center;
                        font-weight: bold;
                        color: #dc3545;
                        font-size: 14px;
                        text-transform: uppercase;
                        line-height: 1.3;
                    }

                    .receipt-barcode {
                        text-align: center;
                        margin: 20px 0;
                        padding: 15px;
                        font-family: 'Libre Barcode 128', 'Courier New', monospace;
                        font-size: 40px;
                        letter-spacing: 3px;
                        background: #f8f9fa;
                        border-radius: 8px;
                        border: 1px solid #ccc;
                    }

                    .deposit-text {
                        color: #198754 !important;
                        font-weight: bold;
                    }

                    .withdrawal-text {
                        color: #dc3545 !important;
                        font-weight: bold;
                    }

                    .force-warning {
                        background-color: #f8d7da;
                        border: 3px solid #dc3545;
                        padding: 12px;
                        margin: 15px 0;
                        border-radius: 8px;
                        text-align: center;
                        font-weight: bold;
                        color: #721c24;
                        font-size: 13px;
                    }

                    @media print {
                        @page {
                            size: auto;
                            margin: 10mm;
                        }

                        body {
                            margin: 0;
                            padding: 0;
                            background: white !important;
                        }

                        .receipt-container {
                            width: 380px !important;
                            max-width: 100% !important;
                            margin: 0 auto !important;
                            padding: 20px !important;
                            border: 2px solid #000 !important;
                            box-shadow: none !important;
                            page-break-inside: avoid;
                        }

                        .no-print {
                            display: none !important;
                        }
                    }
                </style>
            </head>
            <body>
                ${receiptHTML}
                <script>
                    window.onload = function() {
                        // Auto-print after a short delay
                        setTimeout(function() {
                            window.print();
                            // Close window after printing (with delay for print dialog)
                            setTimeout(function() {
                                window.close();
                            }, 500);
                        }, 250);
                    };

                    // Also allow manual printing
                    window.addEventListener('afterprint', function() {
                        setTimeout(function() {
                            window.close();
                        }, 100);
                    });
                <\/script>
            </body>
            </html>
        `);

        printWindow.document.close();
    }

    // Download receipt as PDF
    function downloadReceipt() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({
            orientation: 'portrait',
            unit: 'mm',
            format: [80, 297] // Standard receipt size
        });

        const transactionId = '{{ session("transaction_id") }}' || 'TRN-' + Date.now();
        const memberName = '{{ session("member_name") }}' || 'N/A';
        const memberNumber = '{{ session("member_number") }}' || 'N/A';
        const amount = parseFloat('{{ session("amount") }}') || 0;
        const transactionType = '{{ session("transaction_type") }}' || 'deposit';
        const paymentMethod = '{{ session("payment_method") }}' || 'cash';
        const transactionDate = new Date().toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
        const transactionTime = new Date().toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });
        const previousBalance = parseFloat('{{ session("previous_balance") }}') || 0;
        const newBalance = parseFloat('{{ session("new_balance") }}') || 0;
        const branchName = '{{ session("branch_name") }}' || 'Head Office';
        const tellerName = '{{ auth()->user()->name ?? "System" }}';
        const isForceWithdrawal = {{ session('force_withdrawal') ? 'true' : 'false' }};
        const isHeadOfficeTransaction = {{ session('is_head_office_transaction') ? 'true' : 'false' }};

        let yPos = 10;

        // Company header
        doc.setFontSize(12);
        doc.setFont('helvetica', 'bold');
        doc.text('COOPERATIVE BANK LTD', 40, yPos, { align: 'center' });
        yPos += 6;

        doc.setFontSize(10);
        doc.setFont('helvetica', 'normal');
        doc.text(`${isHeadOfficeTransaction ? 'HEAD OFFICE' : ''} TRANSACTION RECEIPT`, 40, yPos, { align: 'center' });
        yPos += 5;

        doc.setFontSize(8);
        doc.text('Kampala Road, Kampala', 40, yPos, { align: 'center' });
        yPos += 3;
        doc.text('Tel: 0414-123456 | Email: info@cbl.co.ug', 40, yPos, { align: 'center' });
        yPos += 3;
        doc.text(`Branch: ${branchName}`, 40, yPos, { align: 'center' });
        yPos += 8;

        // Divider line
        doc.setLineWidth(0.5);
        doc.line(10, yPos, 70, yPos);
        yPos += 5;

        // Receipt number and date
        doc.setFont('helvetica', 'bold');
        doc.text('Receipt No:', 10, yPos);
        doc.text(transactionId, 70, yPos, { align: 'right' });
        yPos += 5;

        doc.setFont('helvetica', 'normal');
        doc.text('Date:', 10, yPos);
        doc.text(transactionDate, 70, yPos, { align: 'right' });
        yPos += 4;

        doc.text('Time:', 10, yPos);
        doc.text(transactionTime, 70, yPos, { align: 'right' });
        yPos += 8;

        // Member details
        doc.setFont('helvetica', 'bold');
        doc.text('Member Name:', 10, yPos);
        doc.text(memberName, 70, yPos, { align: 'right' });
        yPos += 4;

        doc.setFont('helvetica', 'normal');
        doc.text('Member Number:', 10, yPos);
        doc.text(memberNumber, 70, yPos, { align: 'right' });
        yPos += 8;

        // Divider line
        doc.line(10, yPos, 70, yPos);
        yPos += 5;

        // Transaction details
        doc.text('Transaction Type:', 10, yPos);
        doc.setFont('helvetica', 'bold');
        doc.text(transactionType.toUpperCase(), 70, yPos, { align: 'right' });
        yPos += 4;

        doc.setFont('helvetica', 'normal');
        doc.text('Payment Method:', 10, yPos);
        doc.text(paymentMethod.toUpperCase(), 70, yPos, { align: 'right' });
        yPos += 4;

        doc.text('Amount:', 10, yPos);
        doc.setFont('helvetica', 'bold');
        doc.text(formatUGXFull(amount), 70, yPos, { align: 'right' });
        yPos += 8;

        // Force withdrawal warning
        if (isForceWithdrawal) {
            doc.setFillColor(248, 215, 218);
            doc.roundedRect(10, yPos, 60, 8, 2, 2, 'F');
            doc.setFontSize(7);
            doc.setTextColor(114, 28, 36);
            doc.text('FORCE WITHDRAWAL - HEAD OFFICE AUTHORIZED', 40, yPos + 5, { align: 'center' });
            doc.setTextColor(0, 0, 0);
            doc.setFontSize(8);
            yPos += 12;
        }

        // Divider line
        doc.line(10, yPos, 70, yPos);
        yPos += 5;

        // Balance details
        doc.text('Previous Balance:', 10, yPos);
        doc.text(formatUGXFull(previousBalance), 70, yPos, { align: 'right' });
        yPos += 4;

        doc.text('Transaction Amount:', 10, yPos);
        doc.text(`${transactionType === 'deposit' ? '+' : '-'}${formatUGXFull(amount)}`, 70, yPos, { align: 'right' });
        yPos += 4;

        // Total line
        doc.setLineWidth(0.5);
        doc.line(10, yPos, 70, yPos);
        yPos += 5;

        doc.setFont('helvetica', 'bold');
        doc.text('New Balance:', 10, yPos);
        doc.text(formatUGXFull(newBalance), 70, yPos, { align: 'right' });
        yPos += 8;

        // Divider line
        doc.line(10, yPos, 70, yPos);
        yPos += 5;

        // Processed by
        doc.setFont('helvetica', 'normal');
        doc.text('Processed By:', 10, yPos);
        doc.setFont('helvetica', 'bold');
        doc.text(tellerName, 70, yPos, { align: 'right' });
        yPos += 4;

        doc.setFont('helvetica', 'normal');
        doc.text('Authorization:', 10, yPos);
        doc.setFont('helvetica', 'bold');
        doc.text(isHeadOfficeTransaction ? 'HEAD OFFICE' : 'BRANCH MANAGER', 70, yPos, { align: 'right' });
        yPos += 8;

        // Barcode
        doc.setFontSize(16);
        doc.text(`*${transactionId}*`, 40, yPos, { align: 'center' });
        yPos += 10;

        // Signature line
        doc.setLineWidth(0.5);
        doc.line(25, yPos, 55, yPos);
        yPos += 3;
        doc.setFontSize(7);
        doc.text('Authorized Signature', 40, yPos, { align: 'center' });
        yPos += 8;

        // Stamp if needed
        if (isHeadOfficeTransaction || isForceWithdrawal) {
            doc.setDrawColor(220, 53, 69);
            doc.setLineWidth(0.5);
            doc.circle(40, yPos + 8, 12);
            doc.setFontSize(6);
            doc.setTextColor(220, 53, 69);
            doc.text(isForceWithdrawal ? 'FORCE' : 'HEAD OFFICE', 40, yPos + 6, { align: 'center' });
            doc.text('AUTHORIZED', 40, yPos + 9, { align: 'center' });
            doc.setTextColor(0, 0, 0);
            yPos += 20;
        }

        // Footer
        doc.setFontSize(7);
        doc.setFont('helvetica', 'normal');
        doc.text('Thank you for banking with us!', 40, yPos, { align: 'center' });
        yPos += 3;
        doc.text('This receipt is computer generated', 40, yPos, { align: 'center' });
        yPos += 3;
        doc.text('and valid without signature', 40, yPos, { align: 'center' });
        yPos += 3;
        doc.text('Keep this receipt for your records', 40, yPos, { align: 'center' });
        yPos += 3;
        doc.text('Customer Care: 0800-100-200', 40, yPos, { align: 'center' });
        yPos += 3;
        doc.text('www.cbl.co.ug', 40, yPos, { align: 'center' });

        // Save the PDF
        const filename = `Receipt_${transactionId}_${new Date().getTime()}.pdf`;
        doc.save(filename);
    }

    // If success section exists, scroll to it
    @if(session('success') && session('transaction_id'))
    $(document).ready(function() {
        $('html, body').animate({
            scrollTop: $('#successSection').offset().top - 20
        }, 1000);
    });
    @endif
</script>
@endpush
