<!-- resources/views/loans/modals/disburse.blade.php -->
<div class="modal fade" id="disburseModal" tabindex="-1" aria-labelledby="disburseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="disburseModalLabel">
                    <i class="fas fa-money-check-alt me-2"></i>Loan Disbursement
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('head-office.loans.disburse', $loan->id) }}" method="POST" id="disburseLoanForm">
                @csrf
                <div class="modal-body">
                    <!-- Approval Summary -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="fas fa-file-contract me-2"></i>Approval Summary</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <small class="text-muted">Approved Amount</small>
                                    <h5>{{ number_format($loan->principal_amount) }} UGX</h5>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted">Approved By</small>
                                    <h5>{{ $loan->approvedBy->full_name ?? 'N/A' }}</h5>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted">Approval Date</small>
                                    <h5>{{ $loan->approval_date->format('M d, Y') ?? 'N/A' }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Disbursement Details -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="disbursement_date" class="form-label">
                                Disbursement Date <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                   class="form-control"
                                   id="disbursement_date"
                                   name="disbursement_date"
                                   value="{{ date('Y-m-d') }}"
                                   required>
                            <div class="form-text">Actual date funds are released</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="actual_disbursed_amount" class="form-label">
                                Amount to Disburse <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">UGX</span>
                                <input type="number"
                                       class="form-control"
                                       id="actual_disbursed_amount"
                                       name="actual_disbursed_amount"
                                       value="{{ $loan->principal_amount }}"
                                       min="1000"
                                       max="{{ $loan->principal_amount }}"
                                       required>
                            </div>
                            <div class="form-text">
                                Can be less than approved amount if needed
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="disbursement_method" class="form-label">
                                Disbursement Method <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="disbursement_method" name="disbursement_method" required>
                                <option value="">Select method...</option>
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="check">Bank Check</option>
                                <option value="sacco_account">SACCO Account</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="transaction_reference" class="form-label">
                                Transaction Reference
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="transaction_reference"
                                   name="transaction_reference"
                                   placeholder="TRX-123456">
                            <div class="form-text">Required for bank/mobile transfers</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="account_details" class="form-label">
                                Account/Mobile Details
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="account_details"
                                   name="account_details"
                                   placeholder="Account number or mobile number">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="cheque_number" class="form-label">
                                Cheque Number (if applicable)
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="cheque_number"
                                   name="cheque_number"
                                   placeholder="CHQ-123456">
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
                            <div class="form-text">Days before first payment is due</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="first_payment_date" class="form-label">
                                First Payment Date
                            </label>
                            <input type="date"
                                   class="form-control"
                                   id="first_payment_date"
                                   name="first_payment_date"
                                   readonly>
                            <div class="form-text">Calculated: Disbursement Date + Grace Period</div>
                        </div>
                    </div>

                    <!-- Charges & Deductions -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-percentage me-2"></i>Charges & Deductions</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="processing_fee" class="form-label">
                                        Processing Fee (%)
                                    </label>
                                    <div class="input-group">
                                        <input type="number"
                                               step="0.1"
                                               class="form-control"
                                               id="processing_fee"
                                               name="processing_fee"
                                               value="1"
                                               min="0"
                                               max="5">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="insurance_fee" class="form-label">
                                        Insurance Fee
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">UGX</span>
                                        <input type="number"
                                               class="form-control"
                                               id="insurance_fee"
                                               name="insurance_fee"
                                               value="0"
                                               min="0">
                                    </div>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="other_charges" class="form-label">
                                        Other Charges
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">UGX</span>
                                        <input type="number"
                                               class="form-control"
                                               id="other_charges"
                                               name="other_charges"
                                               value="0"
                                               min="0">
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info">
                                <div class="row">
                                    <div class="col-md-4">
                                        <small class="text-muted">Net Amount to Member</small>
                                        <h5 id="netAmount">0 UGX</h5>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Total Deductions</small>
                                        <h5 id="totalDeductions">0 UGX</h5>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">First Payment Due</small>
                                        <h5 id="firstPaymentDue">-</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Disbursement Notes -->
                    <div class="mb-3">
                        <label for="disbursement_notes" class="form-label">
                            Disbursement Notes
                        </label>
                        <textarea class="form-control"
                                  id="disbursement_notes"
                                  name="disbursement_notes"
                                  rows="3"
                                  placeholder="Any special instructions or notes about this disbursement..."></textarea>
                    </div>

                    <!-- Important Notices -->
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Important:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Once disbursed, the loan repayment schedule will be activated</li>
                            <li>Member will be notified of disbursement and payment schedule</li>
                            <li>Forced savings deductions will begin with first payment</li>
                            <li>Grace period starts from disbursement date</li>
                        </ul>
                    </div>

                    <!-- Confirmation -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="confirmDisbursement" required>
                        <label class="form-check-label" for="confirmDisbursement">
                            I confirm that I have verified all disbursement details and
                            authorize the release of funds to the member.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-money-check-alt me-1"></i> Disburse Funds
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function calculateDeductions() {
        const amount = parseFloat(document.getElementById('actual_disbursed_amount').value) || 0;
        const processingFeePercent = parseFloat(document.getElementById('processing_fee').value) || 0;
        const insuranceFee = parseFloat(document.getElementById('insurance_fee').value) || 0;
        const otherCharges = parseFloat(document.getElementById('other_charges').value) || 0;

        const processingFee = amount * (processingFeePercent / 100);
        const totalDeductions = processingFee + insuranceFee + otherCharges;
        const netAmount = amount - totalDeductions;

        document.getElementById('totalDeductions').textContent = formatCurrency(totalDeductions);
        document.getElementById('netAmount').textContent = formatCurrency(netAmount);
    }

    function calculateFirstPaymentDate() {
        const disbursementDate = document.getElementById('disbursement_date').value;
        const graceDays = parseInt(document.getElementById('grace_period_days').value) || 0;

        if (disbursementDate && graceDays >= 0) {
            const date = new Date(disbursementDate);
            date.setDate(date.getDate() + graceDays + 1);

            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            const formattedDate = date.toLocaleDateString('en-US', options);

            document.getElementById('first_payment_date').value = date.toISOString().split('T')[0];
            document.getElementById('firstPaymentDue').textContent = formattedDate;
        }
    }

    function formatCurrency(amount) {
        return new Intl.NumberFormat('en-UG', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(amount) + ' UGX';
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        const amountInputs = [
            'actual_disbursed_amount', 'processing_fee', 'insurance_fee', 'other_charges'
        ];

        amountInputs.forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.addEventListener('input', calculateDeductions);
            }
        });

        const dateInputs = ['disbursement_date', 'grace_period_days'];
        dateInputs.forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.addEventListener('change', calculateFirstPaymentDate);
            }
        });

        // Initial calculations
        calculateDeductions();
        calculateFirstPaymentDate();
    });
</script>
@endpush
