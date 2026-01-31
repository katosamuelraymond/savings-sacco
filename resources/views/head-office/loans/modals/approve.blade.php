<!-- resources/views/loans/modals/approve.blade.php -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="approveModalLabel">
                    <i class="fas fa-check-double me-2"></i>Head Office Loan Approval
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('head-office.loans.approve', $loan->id) }}" method="POST" id="approveLoanForm">
                @csrf
                <div class="modal-body">
                    <!-- Loan Summary -->
                    <div class="card mb-4">
                        <div class="card-body bg-light">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="mb-2">Loan Details</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>Loan #:</strong></td>
                                            <td>{{ $loan->loan_number }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Member:</strong></td>
                                            <td>{{ $loan->member->full_name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Branch:</strong></td>
                                            <td>{{ $loan->branch->name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Product:</strong></td>
                                            <td>{{ $loan->loanProduct->name ?? 'N/A' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="mb-2">Financial Summary</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>Requested:</strong></td>
                                            <td class="text-end">{{ number_format($loan->principal_amount) }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Interest:</strong></td>
                                            <td class="text-end">{{ $loan->interest_rate }}%</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Term:</strong></td>
                                            <td class="text-end">{{ $loan->term_months }} months</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Monthly:</strong></td>
                                            <td class="text-end">{{ number_format($loan->monthly_installment) }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Approval Adjustments -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="approved_amount" class="form-label">
                                Approved Amount (UGX) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">UGX</span>
                                <input type="number"
                                       class="form-control"
                                       id="approved_amount"
                                       name="approved_amount"
                                       value="{{ $loan->principal_amount }}"
                                       min="{{ $loanSettings->branch_manager_limit + 1 }}"
                                       max="{{ $loanSettings->head_office_limit }}"
                                       required
                                       onchange="recalculateInstallment()">
                            </div>
                            <div class="form-text">
                                Head Office Limit: {{ number_format($loanSettings->head_office_limit) }} UGX
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="approved_interest_rate" class="form-label">
                                Interest Rate (%) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number"
                                       step="0.1"
                                       class="form-control"
                                       id="approved_interest_rate"
                                       name="approved_interest_rate"
                                       value="{{ $loan->interest_rate }}"
                                       min="1"
                                       max="30"
                                       required
                                       onchange="recalculateInstallment()">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="approved_term_months" class="form-label">
                                Loan Term (Months) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number"
                                       class="form-control"
                                       id="approved_term_months"
                                       name="approved_term_months"
                                       value="{{ $loan->term_months }}"
                                       min="1"
                                       max="60"
                                       required
                                       onchange="recalculateInstallment()">
                                <span class="input-group-text">months</span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="forced_savings_percentage" class="form-label">
                                Forced Savings (%) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number"
                                       step="0.1"
                                       class="form-control"
                                       id="forced_savings_percentage"
                                       name="forced_savings_percentage"
                                       value="{{ $loanSettings->forced_savings_percentage }}"
                                       min="0"
                                       max="20"
                                       required
                                       onchange="recalculateInstallment()">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="grace_period_days" class="form-label">
                                Grace Period (Days) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number"
                                       class="form-control"
                                       id="grace_period_days"
                                       name="grace_period_days"
                                       value="{{ $loanSettings->grace_period_days }}"
                                       min="0"
                                       max="30"
                                       required>
                                <span class="input-group-text">days</span>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="approval_level" class="form-label">
                                Approval Level <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="approval_level" name="approval_level" required>
                                <option value="head_office" selected>Head Office Approval</option>
                                @if($loan->principal_amount <= $loanSettings->branch_manager_limit)
                                <option value="branch_manager">Delegate to Branch Manager</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <!-- Recalculated Installment Preview -->
                    <div class="card mb-3" id="installmentPreview" style="display: none;">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="fas fa-calculator me-2"></i>Recalculated Payment Preview</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 text-center">
                                    <h5 id="previewMonthly">0</h5>
                                    <small class="text-muted">Monthly Installment</small>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h5 id="previewForcedSavings">0</h5>
                                    <small class="text-muted">Forced Savings/Month</small>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h5 id="previewTotal">0</h5>
                                    <small class="text-muted">Total Repayment</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Approval Notes -->
                    <div class="mb-3">
                        <label for="approval_notes" class="form-label">
                            Approval Notes <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control"
                                  id="approval_notes"
                                  name="approval_notes"
                                  rows="3"
                                  placeholder="Provide detailed notes about this approval..."
                                  required></textarea>
                        <div class="form-text">These notes will be visible to branch staff</div>
                    </div>

                    <!-- Disbursement Options -->
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="auto_disburse" name="auto_disburse">
                            <label class="form-check-label" for="auto_disburse">
                                <strong>Disburse Immediately After Approval</strong>
                            </label>
                        </div>
                        <div class="form-text ms-4">
                            If checked, loan will be ready for disbursement immediately
                        </div>
                    </div>

                    <!-- Approval Conditions -->
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Conditions for Head Office Approval:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Loan amount exceeds branch manager limit</li>
                            <li>Member must have minimum 20% savings balance</li>
                            <li>All guarantors must be verified</li>
                            <li>No existing overdue loans</li>
                        </ul>
                    </div>

                    <!-- Confirmation -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="confirmApproval" required>
                        <label class="form-check-label" for="confirmApproval">
                            I confirm that I have reviewed all loan documentation, verified guarantors,
                            and approve this loan under Head Office authority.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-double me-1"></i> Approve Loan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function recalculateInstallment() {
        const principal = parseFloat(document.getElementById('approved_amount').value) || 0;
        const interestRate = parseFloat(document.getElementById('approved_interest_rate').value) || 0;
        const termMonths = parseInt(document.getElementById('approved_term_months').value) || 0;
        const savingsPercentage = parseFloat(document.getElementById('forced_savings_percentage').value) || 0;

        if (principal > 0 && interestRate > 0 && termMonths > 0) {
            // Calculate monthly interest
            const monthlyRate = interestRate / 100 / 12;

            // Calculate installment using annuity formula
            const installment = principal * (monthlyRate * Math.pow(1 + monthlyRate, termMonths)) /
                                (Math.pow(1 + monthlyRate, termMonths) - 1);

            // Calculate forced savings
            const forcedSavings = installment * (savingsPercentage / 100);

            // Calculate total repayment
            const totalRepayment = installment * termMonths;

            // Update preview
            document.getElementById('previewMonthly').textContent = formatCurrency(installment);
            document.getElementById('previewForcedSavings').textContent = formatCurrency(forcedSavings);
            document.getElementById('previewTotal').textContent = formatCurrency(totalRepayment);

            // Show preview
            document.getElementById('installmentPreview').style.display = 'block';
        }
    }

    function formatCurrency(amount) {
        return new Intl.NumberFormat('en-UG', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(amount) + ' UGX';
    }

    // Initial calculation on modal show
    document.addEventListener('DOMContentLoaded', function() {
        const approveModal = document.getElementById('approveModal');
        if (approveModal) {
            approveModal.addEventListener('shown.bs.modal', function() {
                recalculateInstallment();
            });
        }
    });
</script>
@endpush
