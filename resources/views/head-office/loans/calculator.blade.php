@extends('layouts.app')

@section('title', 'Loan Calculator')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.loans.index') }}">Loans</a></li>
                <li class="breadcrumb-item active" aria-current="page">Calculator</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="page-title mb-0">
                <i class="fas fa-calculator me-2"></i>Loan Calculator
            </h1>
            <div>
                <a href="{{ route('head-office.loans.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Loans
                </a>
            </div>
        </div>
        <p class="text-muted mb-0">Calculate loan terms, payments, and forced savings</p>
    </div>
</div>

<div class="row">
    <!-- Calculator Form -->
    <div class="col-md-6">
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-sliders-h me-2"></i>Loan Parameters
                </h5>
            </div>
            <div class="card-body">
                <form id="loanCalculatorForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="principal_amount" class="form-label">Principal Amount (UGX)</label>
                            <input type="number"
                                   class="form-control"
                                   id="principal_amount"
                                   name="principal_amount"
                                   value="500000"
                                   min="1000"
                                   step="1000"
                                   required>
                            <div class="form-text">Minimum: 1,000 UGX</div>
                        </div>

                        <div class="col-md-6">
                            <label for="interest_rate" class="form-label">Interest Rate (% per annum)</label>
                            <input type="number"
                                   step="0.1"
                                   class="form-control"
                                   id="interest_rate"
                                   name="interest_rate"
                                   value="{{ $loanSettings->interest_rate ?? ($loanSettings->forced_savings_percentage * 2) }}"
                                   min="1"
                                   max="100"
                                   required>
                            <div class="form-text">Annual interest rate</div>
                        </div>

                        <div class="col-md-6">
                            <label for="term_months" class="form-label">Loan Term (Months)</label>
                            <input type="number"
                                   class="form-control"
                                   id="term_months"
                                   name="term_months"
                                   value="12"
                                   min="1"
                                   max="60"
                                   required>
                            <div class="form-text">Maximum: 60 months (5 years)</div>
                        </div>

                        <div class="col-md-6">
                            <label for="grace_period_days" class="form-label">Grace Period (Days)</label>
                            <input type="number"
                                   class="form-control"
                                   id="grace_period_days"
                                   name="grace_period_days"
                                   value="{{ $loanSettings->grace_period_days }}"
                                   min="0"
                                   max="30"
                                   required>
                            <div class="form-text">Days before first payment</div>
                        </div>

                        <div class="col-md-12">
                            <label for="loan_product_id" class="form-label">Loan Product (Optional)</label>
                            <select class="form-select" id="loan_product_id" name="loan_product_id">
                                <option value="">Select loan product...</option>
                                @foreach($loanProducts as $product)
                                <option value="{{ $product->id }}"
                                        data-min-amount="{{ $product->min_amount }}"
                                        data-max-amount="{{ $product->max_amount }}"
                                        data-interest-rate="{{ $product->interest_rate }}"
                                        data-min-term="{{ $product->min_term_months }}"
                                        data-max-term="{{ $product->max_term_months }}">
                                    {{ $product->name }} ({{ $product->interest_rate }}% - {{ number_format($product->min_amount) }} to {{ number_format($product->max_amount) }})
                                </option>
                                @endforeach
                            </select>
                            <div class="form-text">Select a product to auto-fill parameters</div>
                        </div>

                        <div class="col-6">
                            <button type="button" class="btn btn-outline-secondary w-100" onclick="loadExample()">
                                <i class="fas fa-file-alt me-2"></i> Load Example
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-danger w-100" onclick="resetForm()">
                                <i class="fas fa-redo me-2"></i> Reset Form
                            </button>
                        </div>

                        <div class="col-12">
                            <div class="d-grid">
                                <button type="button"
                                        class="btn btn-primary"
                                        onclick="calculateLoan()">
                                    <i class="fas fa-calculator me-2"></i> Calculate Loan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Current Settings -->
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-cog me-2"></i>Current System Settings
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="border rounded p-3 mb-3">
                            <small class="text-muted">Grace Period</small>
                            <h5 class="mb-0">{{ $loanSettings->grace_period_days }} days</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3 mb-3">
                            <small class="text-muted">Forced Savings</small>
                            <h5 class="mb-0">{{ $loanSettings->forced_savings_percentage }}%</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">Branch Manager Limit</small>
                            <h5 class="mb-0">{{ number_format($loanSettings->branch_manager_limit) }}</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="border rounded p-3">
                            <small class="text-muted">Head Office Limit</small>
                            <h5 class="mb-0">{{ number_format($loanSettings->head_office_limit) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Display -->
    <div class="col-md-6">
        <div class="card-custom mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Calculation Results
                </h5>
            </div>
            <div class="card-body">
                <div id="loadingSpinner" class="text-center py-5" style="display: none;">
                    <i class="fas fa-spinner fa-spin fa-3x text-primary mb-3"></i>
                    <p>Calculating...</p>
                </div>

                <div id="resultsContainer" style="display: none;">
                    <!-- Results will be displayed here -->
                </div>

                <div id="emptyState" class="text-center py-5">
                    <i class="fas fa-calculator fa-3x text-muted mb-3"></i>
                    <h4>No Calculation Yet</h4>
                    <p class="text-muted">Enter loan parameters and click "Calculate Loan" to see results.</p>
                </div>
            </div>
        </div>

        <!-- Amortization Schedule Preview -->
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calendar-alt me-2"></i>Amortization Schedule Preview
                </h5>
            </div>
            <div class="card-body">
                <div id="schedulePreview" class="text-center py-4">
                    <i class="fas fa-table fa-2x text-muted mb-3"></i>
                    <p class="text-muted">Schedule will appear here after calculation</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Forced Savings Calculator -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-piggy-bank me-2"></i>Forced Savings Calculator
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="monthly_payment" class="form-label">Monthly Payment (UGX)</label>
                            <input type="number"
                                   class="form-control"
                                   id="monthly_payment"
                                   value="100000"
                                   min="1000"
                                   step="1000">
                        </div>
                        <div class="mb-3">
                            <label for="savings_percentage" class="form-label">Forced Savings Percentage</label>
                            <input type="number"
                                   step="0.1"
                                   class="form-control"
                                   id="savings_percentage"
                                   value="{{ $loanSettings->forced_savings_percentage }}"
                                   min="0"
                                   max="20">
                        </div>
                        <div class="mb-3">
                            <label for="loan_term" class="form-label">Loan Term (Months)</label>
                            <input type="number"
                                   class="form-control"
                                   id="loan_term"
                                   value="12"
                                   min="1"
                                   max="60">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button"
                                        class="btn btn-outline-primary w-100"
                                        onclick="calculateForcedSavings()">
                                    <i class="fas fa-calculator me-2"></i> Calculate
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button"
                                        class="btn btn-outline-secondary w-100"
                                        onclick="resetSavingsForm()">
                                    <i class="fas fa-redo me-2"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div id="savingsResults" class="text-center py-4">
                            <i class="fas fa-piggy-bank fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Forced savings results will appear here</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Loan Scenarios -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>Quick Loan Scenarios
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="border rounded p-3 text-center hover-shadow cursor-pointer" onclick="loadScenario(500000, 12, 12)">
                            <div class="text-primary mb-2">
                                <i class="fas fa-home fa-2x"></i>
                            </div>
                            <h6>Small Business</h6>
                            <p class="text-muted small mb-0">500K at 12% for 1 year</p>
                            <small class="text-muted">Monthly: ~44,333 UGX</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3 text-center hover-shadow cursor-pointer" onclick="loadScenario(1000000, 10, 24)">
                            <div class="text-success mb-2">
                                <i class="fas fa-store fa-2x"></i>
                            </div>
                            <h6>Retail Shop</h6>
                            <p class="text-muted small mb-0">1M at 10% for 2 years</p>
                            <small class="text-muted">Monthly: ~46,145 UGX</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3 text-center hover-shadow cursor-pointer" onclick="loadScenario(3000000, 8, 36)">
                            <div class="text-warning mb-2">
                                <i class="fas fa-tractor fa-2x"></i>
                            </div>
                            <h6>Agriculture</h6>
                            <p class="text-muted small mb-0">3M at 8% for 3 years</p>
                            <small class="text-muted">Monthly: ~93,885 UGX</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="border rounded p-3 text-center hover-shadow cursor-pointer" onclick="loadScenario(5000000, 9, 48)">
                            <div class="text-danger mb-2">
                                <i class="fas fa-truck fa-2x"></i>
                            </div>
                            <h6>Transport</h6>
                            <p class="text-muted small mb-0">5M at 9% for 4 years</p>
                            <small class="text-muted">Monthly: ~124,426 UGX</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .hover-shadow:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        transition: all 0.2s ease;
        transform: translateY(-2px);
    }
    .cursor-pointer {
        cursor: pointer;
    }
</style>
@endpush

@push('scripts')
<script>
    // Format currency helper
    function formatCurrency(amount) {
        if (typeof amount === 'string') {
            amount = parseFloat(amount.replace(/,/g, ''));
        }
        return new Intl.NumberFormat('en-UG', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(amount);
    }

    // Format number helper
    function formatNumber(num) {
        if (typeof num === 'string') {
            num = parseFloat(num.replace(/,/g, ''));
        }
        return new Intl.NumberFormat('en-UG', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(num);
    }

    // Show alert function
    function showAlert(message, type) {
        // Remove any existing alerts
        const existingAlert = document.querySelector('.alert');
        if (existingAlert) {
            existingAlert.remove();
        }

        // Create alert HTML
        const alertHTML = `
            <div class="alert alert-${type} alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;

        // Insert alert after the breadcrumb
        document.querySelector('.row.mb-4').insertAdjacentHTML('afterend', alertHTML);

        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    }

    // Input validation
    function validateInputs() {
        const principal = document.getElementById('principal_amount').value;
        const interest = document.getElementById('interest_rate').value;
        const term = document.getElementById('term_months').value;

        if (!principal || principal < 1000) {
            showAlert('Principal amount must be at least 1,000 UGX', 'warning');
            document.getElementById('principal_amount').focus();
            return false;
        }

        if (!interest || interest < 1 || interest > 100) {
            showAlert('Interest rate must be between 1% and 100%', 'warning');
            document.getElementById('interest_rate').focus();
            return false;
        }

        if (!term || term < 1 || term > 60) {
            showAlert('Loan term must be between 1 and 60 months', 'warning');
            document.getElementById('term_months').focus();
            return false;
        }

        return true;
    }

    // Load example
    function loadExample() {
        document.getElementById('principal_amount').value = 1000000;
        document.getElementById('interest_rate').value = 12;
        document.getElementById('term_months').value = 24;
        document.getElementById('grace_period_days').value = 14;
        document.getElementById('loan_product_id').value = '';
        showAlert('Example loan loaded. Click "Calculate Loan" to see results.', 'info');
    }

    // Reset form
    function resetForm() {
        document.getElementById('principal_amount').value = 500000;
        document.getElementById('interest_rate').value = "{{ $loanSettings->interest_rate ?? ($loanSettings->forced_savings_percentage * 2) }}";
        document.getElementById('term_months').value = 12;
        document.getElementById('grace_period_days').value = "{{ $loanSettings->grace_period_days }}";
        document.getElementById('loan_product_id').value = '';
        document.getElementById('resultsContainer').style.display = 'none';
        document.getElementById('schedulePreview').innerHTML = `
            <i class="fas fa-table fa-2x text-muted mb-3"></i>
            <p class="text-muted">Schedule will appear here after calculation</p>
        `;
        document.getElementById('emptyState').style.display = 'block';
        showAlert('Form reset to default values', 'info');
    }

    // Load scenario
    function loadScenario(principal, interest, term) {
        document.getElementById('principal_amount').value = principal;
        document.getElementById('interest_rate').value = interest;
        document.getElementById('term_months').value = term;
        document.getElementById('grace_period_days').value = "{{ $loanSettings->grace_period_days }}";
        document.getElementById('loan_product_id').value = '';
        showAlert(`Scenario loaded: ${formatCurrency(principal)} UGX at ${interest}% for ${term} months`, 'info');
        calculateLoan();
    }

    // Auto-fill form when loan product is selected
    document.getElementById('loan_product_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const minAmount = selectedOption.dataset.minAmount;
            const maxAmount = selectedOption.dataset.maxAmount;
            const interestRate = selectedOption.dataset.interestRate;
            const minTerm = selectedOption.dataset.minTerm;
            const maxTerm = selectedOption.dataset.maxTerm;

            // Set form values
            document.getElementById('principal_amount').value = minAmount;
            document.getElementById('interest_rate').value = interestRate;
            document.getElementById('term_months').value = minTerm;

            // Update validation constraints
            document.getElementById('principal_amount').min = minAmount;
            document.getElementById('principal_amount').max = maxAmount;
            document.getElementById('term_months').min = minTerm;
            document.getElementById('term_months').max = maxTerm;

            // Show info message
            showAlert(`Product selected: ${selectedOption.text}. Amount range: ${formatCurrency(minAmount)} - ${formatCurrency(maxAmount)} UGX. Term: ${minTerm} - ${maxTerm} months.`, 'info');
        }
    });

    // Calculate loan
    function calculateLoan() {
        if (!validateInputs()) return;

        const form = document.getElementById('loanCalculatorForm');
        const formData = new FormData(form);

        // Show loading spinner
        document.getElementById('loadingSpinner').style.display = 'block';
        document.getElementById('emptyState').style.display = 'none';
        document.getElementById('resultsContainer').style.display = 'none';

        // Make AJAX request
        fetch("{{ route('head-office.loans.calculate') }}", {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Hide loading spinner
            document.getElementById('loadingSpinner').style.display = 'none';

            if (data.success) {
                displayResults(data.data);
                generateSchedulePreview(data.data);
                showAlert('Loan calculated successfully!', 'success');
            } else {
                showAlert(data.errors ? Object.values(data.errors).join(', ') : 'Please check your input values.', 'danger');
                document.getElementById('emptyState').style.display = 'block';
            }
        })
        .catch(error => {
            document.getElementById('loadingSpinner').style.display = 'none';
            document.getElementById('emptyState').style.display = 'block';
            showAlert('Error calculating loan. Please try again.', 'danger');
            console.error('Error:', error);
        });
    }

    // Display calculation results
    function displayResults(data) {
        const resultsContainer = document.getElementById('resultsContainer');

        // Ensure numbers are formatted
        const formattedData = {
            principal_amount: formatCurrency(data.principal_amount || data.principal_amount_raw),
            total_interest: formatCurrency(data.total_interest || data.total_interest_raw),
            total_amount: formatCurrency(data.total_amount || data.total_amount_raw),
            monthly_installment: formatCurrency(data.monthly_installment || data.monthly_installment_raw),
            grace_period_days: data.grace_period_days,
            grace_period_end_date: data.grace_period_end_date,
            first_payment_date: data.first_payment_date,
            forced_savings_per_payment: formatCurrency(data.forced_savings_per_payment || data.forced_savings_per_payment_raw),
            total_forced_savings: formatCurrency(data.total_forced_savings || data.total_forced_savings_raw),
            term_months: data.term_months,
            maturity_date: data.maturity_date
        };

        const resultsHTML = `
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Principal Amount</small>
                        <h4 class="mb-0">${formattedData.principal_amount} UGX</h4>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Total Interest</small>
                        <h4 class="mb-0">${formattedData.total_interest} UGX</h4>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Total Amount</small>
                        <h4 class="mb-0 text-primary">${formattedData.total_amount} UGX</h4>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Monthly Installment</small>
                        <h4 class="mb-0">${formattedData.monthly_installment} UGX</h4>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Grace Period</small>
                        <h4 class="mb-0">${formattedData.grace_period_days} days</h4>
                        <small class="text-muted">Ends: ${formattedData.grace_period_end_date}</small>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">First Payment</small>
                        <h4 class="mb-0">${formattedData.first_payment_date}</h4>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Forced Savings per Payment</small>
                        <h4 class="mb-0 text-success">${formattedData.forced_savings_per_payment} UGX</h4>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted">Total Forced Savings</small>
                        <h4 class="mb-0 text-success">${formattedData.total_forced_savings} UGX</h4>
                    </div>
                </div>
            </div>

            <div class="alert alert-info mt-3">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Loan Summary:</strong> ${formattedData.term_months} monthly payments of ${formattedData.monthly_installment} UGX each.
                First payment due on ${formattedData.first_payment_date}. Maturity date: ${formattedData.maturity_date}.
            </div>
        `;

        resultsContainer.innerHTML = resultsHTML;
        resultsContainer.style.display = 'block';
    }

    // Generate schedule preview
    function generateSchedulePreview(data) {
        const schedulePreview = document.getElementById('schedulePreview');
        const termMonths = parseInt(document.getElementById('term_months').value);

        // Extract numeric values from data
        let monthlyInstallment, forcedSavings;

        if (typeof data.monthly_installment === 'string') {
            monthlyInstallment = parseFloat(data.monthly_installment.replace(/,/g, '')) ||
                                parseFloat(data.monthly_installment_raw) || 0;
        } else {
            monthlyInstallment = data.monthly_installment || data.monthly_installment_raw || 0;
        }

        if (typeof data.forced_savings_per_payment === 'string') {
            forcedSavings = parseFloat(data.forced_savings_per_payment.replace(/,/g, '')) ||
                           parseFloat(data.forced_savings_per_payment_raw) || 0;
        } else {
            forcedSavings = data.forced_savings_per_payment || data.forced_savings_per_payment_raw || 0;
        }

        let scheduleHTML = `
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Payment</th>
                            <th>Savings</th>
                            <th>Net Payment</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        for (let month = 1; month <= Math.min(termMonths, 6); month++) {
            scheduleHTML += `
                <tr>
                    <td>${month}</td>
                    <td>${formatCurrency(monthlyInstallment)}</td>
                    <td class="text-success">${formatCurrency(forcedSavings)}</td>
                    <td>${formatCurrency(monthlyInstallment - forcedSavings)}</td>
                </tr>
            `;
        }

        if (termMonths > 6) {
            scheduleHTML += `
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        ... ${termMonths - 6} more payments
                    </td>
                </tr>
            `;
        }

        scheduleHTML += `
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <th>Total</th>
                            <th>${formatCurrency(monthlyInstallment * termMonths)}</th>
                            <th class="text-success">${formatCurrency(forcedSavings * termMonths)}</th>
                            <th>${formatCurrency((monthlyInstallment - forcedSavings) * termMonths)}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="text-muted small mt-2">
                Showing first 6 months of ${termMonths} months total
            </div>
        `;

        schedulePreview.innerHTML = scheduleHTML;
    }

    // Calculate forced savings
    function calculateForcedSavings() {
        const monthlyPayment = parseFloat(document.getElementById('monthly_payment').value) || 0;
        const savingsPercentage = parseFloat(document.getElementById('savings_percentage').value) || 0;
        const loanTerm = parseInt(document.getElementById('loan_term').value) || 0;

        if (monthlyPayment <= 0 || savingsPercentage <= 0 || loanTerm <= 0) {
            showAlert('Please enter valid values for all fields.', 'warning');
            return;
        }

        const savingsPerPayment = (monthlyPayment * savingsPercentage) / 100;
        const totalSavings = savingsPerPayment * loanTerm;
        const netPayment = monthlyPayment - savingsPerPayment;

        const savingsResults = document.getElementById('savingsResults');
        savingsResults.innerHTML = `
            <div class="text-center">
                <i class="fas fa-piggy-bank fa-3x text-success mb-3"></i>
                <h4 class="text-success">${formatCurrency(savingsPerPayment)} UGX</h4>
                <p class="text-muted mb-2">Forced savings per payment (${savingsPercentage}% of ${formatCurrency(monthlyPayment)})</p>

                <hr class="my-3">

                <div class="row">
                    <div class="col-6">
                        <h6>Net Payment</h6>
                        <h5>${formatCurrency(netPayment)}</h5>
                        <small class="text-muted">After savings</small>
                    </div>
                    <div class="col-6">
                        <h6>Total Savings</h6>
                        <h5 class="text-success">${formatCurrency(totalSavings)}</h5>
                        <small class="text-muted">Over ${loanTerm} months</small>
                    </div>
                </div>
            </div>
        `;
    }

    // Reset savings form
    function resetSavingsForm() {
        document.getElementById('monthly_payment').value = 100000;
        document.getElementById('savings_percentage').value = "{{ $loanSettings->forced_savings_percentage }}";
        document.getElementById('loan_term').value = 12;
        document.getElementById('savingsResults').innerHTML = `
            <i class="fas fa-piggy-bank fa-3x text-muted mb-3"></i>
            <p class="text-muted">Forced savings results will appear here</p>
        `;
    }

    // Initialize with example calculation on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Add keyboard shortcut
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'Enter') {
                calculateLoan();
            }
        });
    });
</script>
@endpush
