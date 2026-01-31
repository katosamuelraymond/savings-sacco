@extends('layouts.app')

@section('title', 'Quick Deposit')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="page-title mb-1">Quick Deposit</h1>
                <p class="page-subtitle mb-0">Process member cash deposit</p>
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
    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">Deposit Information</h5>
            </div>
            <div class="card-body-custom">
                <form id="depositForm" method="POST" action="{{ route('treasurer.branch.process.transaction') }}">
                    @csrf
                    <input type="hidden" name="transaction_type" value="deposit">
                    <input type="hidden" name="source" value="branch">
                    <input type="hidden" id="selected_member_id" name="member_id" value="">

                    <!-- Member Search Section -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Search Member *</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="member_search"
                                   placeholder="Enter member number, name, or phone..."
                                   autocomplete="off">
                            <button class="btn btn-primary" type="button" id="search_member_btn">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                        <div class="form-text text-muted">
                            Search by: Member Number, Name, or Phone
                        </div>

                        <!-- Search Results Container -->
                        <div id="search_results" class="mt-3" style="display: none;">
                            <div class="card border">
                                <div class="card-header bg-light py-2">
                                    <small class="fw-bold">Search Results</small>
                                </div>
                                <div class="card-body p-0">
                                    <div id="members_list" class="list-group list-group-flush"
                                         style="max-height: 300px; overflow-y: auto;">
                                        <!-- Members will be loaded here -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Selected Member Info -->
                        <div id="memberInfo" class="mt-3" style="display: none;">
                            <div class="alert alert-success">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-2">
                                            <i class="fas fa-user-check me-2"></i> Selected Member
                                        </h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1">
                                                    <strong>Member #:</strong>
                                                    <span id="display_memberNumber">-</span>
                                                </p>
                                                <p class="mb-1">
                                                    <strong>Name:</strong>
                                                    <span id="display_memberName">-</span>
                                                </p>
                                                <p class="mb-1">
                                                    <strong>Phone:</strong>
                                                    <span id="display_memberPhone">-</span>
                                                </p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1">
                                                    <strong>Current Balance:</strong>
                                                </p>
                                                <h4 class="text-success" id="display_memberBalance">UGX 0</h4>
                                                <p class="mb-0">
                                                    <strong>New Balance:</strong>
                                                </p>
                                                <h5 class="text-primary" id="display_newBalance">UGX 0</h5>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                            onclick="clearMemberSelection()">
                                        <i class="fas fa-times me-1"></i> Change
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Amount Section -->
                    <div class="mb-4">
                        <label for="amount" class="form-label fw-bold">Deposit Amount *</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text bg-light">UGX</span>
                            <input type="number" class="form-control form-control-lg"
                                   id="amount" name="amount" min="1000" step="100"
                                   value="10000" required>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Minimum deposit: UGX 1,000</small>
                        </div>
                        <div>
                            <small class="d-block mb-2">Quick Amounts:</small>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach([5000, 10000, 20000, 50000, 100000] as $quickAmount)
                                    <button type="button" class="btn btn-outline-primary quick-amount-btn"
                                            data-amount="{{ $quickAmount }}">
                                        UGX {{ number_format($quickAmount) }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="payment_method" class="form-label fw-bold">Payment Method *</label>
                            <select class="form-control" id="payment_method" name="payment_method" required>
                                <option value="cash" selected>Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="mobile_money">Mobile Money</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label fw-bold">Category</label>
                            <select class="form-control" id="category_id" name="category_id">
                                <option value="">-- Select category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Description (Optional)</label>
                        <textarea class="form-control" id="description" name="description"
                                  rows="2" placeholder="e.g., Monthly savings deposit"></textarea>
                    </div>

                    <hr class="my-4">

                    <!-- Verification Details -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="received_by" class="form-label fw-bold">Received By *</label>
                            <input type="text" class="form-control" id="received_by" name="received_by"
                                   value="{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}"
                                   readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="witness_name" class="form-label fw-bold">Witness Name *</label>
                            <input type="text" class="form-control" id="witness_name" name="witness_name"
                                   placeholder="Enter witness name" required>
                        </div>
                    </div>

                    <!-- Payment Reference -->
                    <div class="mb-4">
                        <label for="payment_reference" class="form-label fw-bold">Payment Reference (Optional)</label>
                        <input type="text" class="form-control" id="payment_reference" name="payment_reference"
                               placeholder="e.g., MTN Mobile Money transaction ID">
                    </div>

                    <!-- Identity Verification -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="identity_verified"
                                   name="identity_verified" value="1" required>
                            <label class="form-check-label fw-bold" for="identity_verified">
                                <i class="fas fa-id-card me-2"></i> I have verified the member's identity
                            </label>
                        </div>
                    </div>

                    <!-- Cash Drawer Status -->
                    @if($cashDrawer)
                        <div class="alert alert-info mb-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-cash-register fa-2x me-3"></i>
                                <div>
                                    <h6 class="mb-1">Cash Drawer Open</h6>
                                    <p class="mb-0">Current Balance:
                                        <strong>UGX {{ number_format($cashDrawer->current_balance, 0) }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-danger mb-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                                <div>
                                    <h6 class="mb-1">No Cash Drawer Open</h6>
                                    <p class="mb-0">Please open a cash drawer before processing deposits</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Submit Button -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg py-3" id="submitBtn"
                                {{ !$cashDrawer ? 'disabled' : '' }}>
                            <i class="fas fa-check-circle me-2"></i> Process Deposit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">Today's Summary</h5>
            </div>
            <div class="card-body-custom">
                <div class="row text-center mb-4">
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted d-block">Deposits Today</small>
                            <h4 class="text-success mb-0">
                                UGX {{ number_format($todayStats['deposits'] ?? 0, 0) }}
                            </h4>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted d-block">Transactions</small>
                            <h4 class="mb-0">{{ $todayStats['transactions'] ?? 0 }}</h4>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="border-bottom pb-2">
                        <i class="fas fa-info-circle me-2"></i> Process Guide
                    </h6>
                    <ol class="ps-3 mb-0">
                        <li class="mb-2">Search and select member</li>
                        <li class="mb-2">Verify member identity</li>
                        <li class="mb-2">Enter deposit amount</li>
                        <li class="mb-2">Collect cash from member</li>
                        <li class="mb-2">Record transaction details</li>
                        <li>Issue receipt to member</li>
                    </ol>
                </div>

                <div>
                    <h6 class="border-bottom pb-2">
                        <i class="fas fa-history me-2"></i> Recent Deposits
                    </h6>
                    <div class="list-group">
                        @forelse($recentTransactions->where('transaction_type', 'deposit')->take(5) as $transaction)
                            <div class="list-group-item border-0 px-0 py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="d-block text-muted">
                                            {{ $transaction->user->first_name }} {{ $transaction->user->last_name }}
                                        </small>
                                        <small class="text-muted">
                                            {{ $transaction->created_at->format('h:i A') }}
                                        </small>
                                    </div>
                                    <span class="badge bg-success">
                                        UGX {{ number_format($transaction->amount, 0) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="fas fa-money-bill-wave fa-2x text-muted mb-3"></i>
                                <p class="text-muted mb-0">No deposits today</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-check-circle fa-5x text-success"></i>
                </div>
                <h3 class="mb-3">Deposit Successful!</h3>
                <p class="text-muted mb-4">Transaction has been processed successfully.</p>

                <div class="alert alert-light mb-4 text-start">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Reference:</small>
                            <p class="mb-2"><strong id="successReference">-</strong></p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Amount:</small>
                            <p class="mb-2"><strong id="successAmount" class="text-success">-</strong></p>
                        </div>
                        <div class="col-12">
                            <small class="text-muted">New Balance:</small>
                            <p class="mb-0"><strong id="successBalance" class="text-primary">-</strong></p>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-success" id="printReceiptBtn">
                        <i class="fas fa-print me-2"></i> Print Receipt
                    </button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-plus-circle me-2"></i> New Deposit
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.quick-amount-btn {
    min-width: 100px;
    padding: 8px 12px;
    border-radius: 6px;
    font-weight: 500;
}

.quick-amount-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.member-item {
    cursor: pointer;
    transition: all 0.2s;
    border-left: 3px solid transparent;
}

.member-item:hover {
    background-color: #f8f9fa;
    border-left-color: #0d6efd;
}

#submitBtn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.form-control:focus {
    border-color: #146c43;
    box-shadow: 0 0 0 0.2rem rgba(20, 108, 67, 0.25);
}
</style>
@endpush

@push('scripts')
<script>
class QuickDeposit {
    constructor() {
        this.selectedMember = null;
        this.searchTimeout = null;

        // URLs
        this.searchUrl = "{{ route('treasurer.branch.search.members') }}";
        this.memberDetailsUrl = "{{ route('treasurer.branch.member.details', '') }}";
        this.printReceiptUrl = "{{ route('treasurer.branch.print.receipt', '') }}";

        this.init();
    }

    init() {
        this.bindEvents();
        console.log('Quick Deposit initialized');
    }

    bindEvents() {
        // Search input
        const searchInput = document.getElementById('member_search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => this.handleSearchInput(e));
            searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.performSearch(e.target.value.trim());
                }
            });
        }

        // Search button
        const searchBtn = document.getElementById('search_member_btn');
        if (searchBtn) {
            searchBtn.addEventListener('click', () => {
                const term = searchInput.value.trim();
                if (term.length >= 2) this.performSearch(term);
            });
        }

        // Quick amount buttons
        document.querySelectorAll('.quick-amount-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const amount = e.target.getAttribute('data-amount');
                document.getElementById('amount').value = amount;
                this.updateNewBalance();
            });
        });

        // Amount input
        const amountInput = document.getElementById('amount');
        if (amountInput) {
            amountInput.addEventListener('input', () => this.updateNewBalance());
        }

        // Form submission
        const form = document.getElementById('depositForm');
        if (form) {
            form.addEventListener('submit', (e) => this.handleSubmit(e));
        }

        // Print receipt
        document.addEventListener('click', (e) => {
            if (e.target.closest('#printReceiptBtn')) {
                const url = document.getElementById('printReceiptBtn').getAttribute('data-url');
                if (url) window.open(url, '_blank');
            }
        });

        // Reset form when modal closes
        const modal = document.getElementById('successModal');
        if (modal) {
            modal.addEventListener('hidden.bs.modal', () => {
                form.reset();
                document.getElementById('amount').value = 10000;
                this.clearMemberSelection();
            });
        }
    }

    handleSearchInput(e) {
        clearTimeout(this.searchTimeout);
        const term = e.target.value.trim();

        if (term.length < 2) {
            document.getElementById('search_results').style.display = 'none';
            return;
        }

        this.searchTimeout = setTimeout(() => {
            this.performSearch(term);
        }, 300);
    }

    performSearch(term) {
        const membersList = document.getElementById('members_list');
        const searchResults = document.getElementById('search_results');

        if (!membersList || !searchResults) return;

        // Show loading
        membersList.innerHTML = `
            <div class="text-center py-4">
                <i class="fas fa-spinner fa-spin fa-2x text-muted"></i>
                <p class="mt-2 text-muted">Searching members...</p>
            </div>
        `;
        searchResults.style.display = 'block';

        // Perform search
        fetch(`${this.searchUrl}?search=${encodeURIComponent(term)}`)
            .then(response => {
                if (!response.ok) throw new Error('Network error');
                return response.json();
            })
            .then(members => {
                if (!members.length) {
                    membersList.innerHTML = `
                        <div class="text-center py-4">
                            <i class="fas fa-user-times fa-2x text-muted"></i>
                            <p class="mt-2 text-muted">No members found</p>
                        </div>
                    `;
                    return;
                }

                // Display results
                membersList.innerHTML = members.map(member => `
                    <div class="list-group-item member-item"
                         onclick="quickDeposit.selectMember(${member.id})">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">${member.first_name} ${member.last_name}</h6>
                                <div class="small text-muted">
                                    <span class="me-3">
                                        <i class="fas fa-id-card me-1"></i> ${member.member_number || 'N/A'}
                                    </span>
                                    <span>
                                        <i class="fas fa-phone me-1"></i> ${member.phone || 'N/A'}
                                    </span>
                                </div>
                                <div class="small">
                                    <i class="fas fa-wallet me-1"></i>
                                    UGX ${new Intl.NumberFormat().format(member.savings_balance || 0)}
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-muted"></i>
                        </div>
                    </div>
                `).join('');
            })
            .catch(error => {
                console.error('Search error:', error);
                membersList.innerHTML = `
                    <div class="text-center py-4 text-danger">
                        <i class="fas fa-exclamation-circle fa-2x"></i>
                        <p class="mt-2">Error searching members</p>
                    </div>
                `;
            });
    }

    selectMember(memberId) {
        console.log('Selecting member:', memberId);

        fetch(`${this.memberDetailsUrl}/${memberId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.selectedMember = data.member;
                    this.displayMemberInfo(data.member);
                    document.getElementById('selected_member_id').value = memberId;

                    // Hide search results
                    document.getElementById('search_results').style.display = 'none';
                    document.getElementById('member_search').value = '';
                } else {
                    alert(data.message || 'Member not found');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error fetching member details');
            });
    }

    displayMemberInfo(member) {
        const memberInfo = document.getElementById('memberInfo');
        if (!memberInfo) return;

        // Update display elements
        document.getElementById('display_memberNumber').textContent = member.member_number || 'N/A';
        document.getElementById('display_memberName').textContent = `${member.first_name} ${member.last_name}`;
        document.getElementById('display_memberPhone').textContent = member.phone || 'N/A';
        document.getElementById('display_memberBalance').textContent =
            `UGX ${new Intl.NumberFormat().format(member.savings_balance || 0)}`;

        // Update new balance
        this.updateNewBalance();

        // Show member info
        memberInfo.style.display = 'block';
    }

    updateNewBalance() {
        if (!this.selectedMember) return;

        const amountInput = document.getElementById('amount');
        if (!amountInput) return;

        const amount = parseFloat(amountInput.value) || 0;
        const newBalance = (this.selectedMember.savings_balance || 0) + amount;

        document.getElementById('display_newBalance').textContent =
            `UGX ${new Intl.NumberFormat().format(newBalance)}`;
    }

    clearMemberSelection() {
        this.selectedMember = null;
        document.getElementById('selected_member_id').value = '';
        document.getElementById('memberInfo').style.display = 'none';
        document.getElementById('member_search').value = '';
        document.getElementById('member_search').focus();
    }

    async handleSubmit(e) {
        e.preventDefault();

        // Validation
        if (!this.selectedMember) {
            alert('Please select a member first');
            return;
        }

        const identityVerified = document.getElementById('identity_verified');
        if (!identityVerified.checked) {
            alert('Please verify member identity before proceeding');
            return;
        }

        // Disable submit button
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';

        try {
            const formData = new FormData(e.target);

            const response = await fetch(e.target.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            });

            const data = await response.json();

            if (data.success) {
                // Update success modal
                document.getElementById('successReference').textContent = data.receipt_number;
                document.getElementById('successAmount').textContent =
                    `UGX ${new Intl.NumberFormat().format(data.transaction.amount)}`;
                document.getElementById('successBalance').textContent =
                    `UGX ${new Intl.NumberFormat().format(data.new_balance)}`;

                // Store receipt URL
                const receiptUrl = `${this.printReceiptUrl}/${data.receipt_number}`;
                document.getElementById('printReceiptBtn').setAttribute('data-url', receiptUrl);

                // Show success modal
                const modal = new bootstrap.Modal(document.getElementById('successModal'));
                modal.show();

            } else {
                alert(data.message || 'Error processing deposit');
            }

        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred while processing the deposit');
        } finally {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.quickDeposit = new QuickDeposit();

    // Make clearMemberSelection available globally
    window.clearMemberSelection = () => window.quickDeposit.clearMemberSelection();
});
</script>
@endpush
