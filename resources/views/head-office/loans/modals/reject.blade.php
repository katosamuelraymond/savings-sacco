<!-- resources/views/loans/modals/reject.blade.php -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="rejectModalLabel">
                    <i class="fas fa-ban me-2"></i>Loan Application Rejection
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('head-office.loans.reject', $loan->id) }}" method="POST" id="rejectLoanForm">
                @csrf
                <div class="modal-body">
                    <!-- Loan Summary -->
                    <div class="card mb-4 border-danger">
                        <div class="card-header bg-danger text-white">
                            <h6 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Loan to be Rejected</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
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
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>Amount:</strong></td>
                                            <td>{{ number_format($loan->principal_amount) }} UGX</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Applied:</strong></td>
                                            <td>{{ $loan->created_at->format('M d, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>{!! $loan->status_badge !!}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rejection Details -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="rejection_category" class="form-label">
                                Rejection Category <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="rejection_category" name="rejection_category" required>
                                <option value="">Select category...</option>
                                <option value="eligibility">Eligibility Criteria Not Met</option>
                                <option value="credit_score">Insufficient Credit Score</option>
                                <option value="savings_balance">Insufficient Savings Balance</option>
                                <option value="guarantors">Inadequate/Unverified Guarantors</option>
                                <option value="collateral">Insufficient Collateral</option>
                                <option value="documentation">Incomplete Documentation</option>
                                <option value="repayment_capacity">Inadequate Repayment Capacity</option>
                                <option value="policy_violation">Policy/Rule Violation</option>
                                <option value="fraud_suspicion">Fraud Suspicion</option>
                                <option value="other">Other Reasons</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="severity_level" class="form-label">
                                Severity Level
                            </label>
                            <select class="form-select" id="severity_level" name="severity_level">
                                <option value="low">Low - Can Re-apply Soon</option>
                                <option value="medium" selected>Medium - Needs Significant Improvement</option>
                                <option value="high">High - Serious Issues</option>
                                <option value="permanent">Permanent - Cannot Re-apply</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="rejection_reason" class="form-label">
                                Detailed Rejection Reason <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control"
                                      id="rejection_reason"
                                      name="rejection_reason"
                                      rows="4"
                                      placeholder="Provide a clear, detailed reason for rejection. This will be shared with the member..."
                                      required></textarea>
                            <div class="form-text">Be specific and professional. This feedback helps members improve future applications.</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="recommended_improvements" class="form-label">
                                Recommended Improvements
                            </label>
                            <textarea class="form-control"
                                      id="recommended_improvements"
                                      name="recommended_improvements"
                                      rows="3"
                                      placeholder="Suggest what the member can do to improve their chances..."></textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="reapply_after_days" class="form-label">
                                Can Re-apply After (Days)
                            </label>
                            <div class="input-group">
                                <input type="number"
                                       class="form-control"
                                       id="reapply_after_days"
                                       name="reapply_after_days"
                                       value="90"
                                       min="0"
                                       max="365">
                                <span class="input-group-text">days</span>
                            </div>
                            <div class="form-text">0 = Can re-apply immediately</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="notification_method" class="form-label">
                                Notification Method
                            </label>
                            <select class="form-select" id="notification_method" name="notification_method" multiple>
                                <option value="sms" selected>SMS</option>
                                <option value="email">Email</option>
                                <option value="system">System Notification</option>
                                <option value="branch">Branch Visit Required</option>
                            </select>
                            <div class="form-text">Hold Ctrl to select multiple methods</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="escalate_to" class="form-label">
                                Escalate To (Optional)
                            </label>
                            <select class="form-select" id="escalate_to" name="escalate_to">
                                <option value="">No Escalation</option>
                                @foreach($escalationUsers as $user)
                                <option value="{{ $user->id }}">{{ $user->full_name }} ({{ $user->role }})</option>
                                @endforeach
                            </select>
                            <div class="form-text">For serious cases requiring review</div>
                        </div>
                    </div>

                    <!-- Documentation Issues -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-file-alt me-2"></i>Documentation Issues (Check all that apply)</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="doc_issues[]" value="id_missing" id="id_missing">
                                        <label class="form-check-label" for="id_missing">
                                            National ID Missing/Invalid
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="doc_issues[]" value="paystub_missing" id="paystub_missing">
                                        <label class="form-check-label" for="paystub_missing">
                                            Pay Slips/Income Proof Missing
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="doc_issues[]" value="guarantor_docs" id="guarantor_docs">
                                        <label class="form-check-label" for="guarantor_docs">
                                            Guarantor Documentation Incomplete
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="doc_issues[]" value="collateral_docs" id="collateral_docs">
                                        <label class="form-check-label" for="collateral_docs">
                                            Collateral Documentation Incomplete
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="doc_issues[]" value="application_form" id="application_form">
                                        <label class="form-check-label" for="application_form">
                                            Application Form Incomplete
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="doc_issues[]" value="other_docs" id="other_docs">
                                        <label class="form-check-label" for="other_docs">
                                            Other Documentation Issues
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Internal Notes -->
                    <div class="mb-3">
                        <label for="internal_notes" class="form-label">
                            Internal Notes (Not Shared with Member)
                        </label>
                        <textarea class="form-control"
                                  id="internal_notes"
                                  name="internal_notes"
                                  rows="3"
                                  placeholder="Internal notes for audit purposes..."></textarea>
                        <div class="form-text">These notes will only be visible to Head Office staff</div>
                    </div>

                    <!-- Warning -->
                    <div class="alert alert-danger">
                        <i class="fas fa-radiation me-2"></i>
                        <strong>Warning: This action cannot be undone!</strong>
                        <ul class="mb-0 mt-2">
                            <li>Member will be notified of the rejection</li>
                            <li>Application will be marked as rejected in the system</li>
                            <li>This will affect member's credit history</li>
                            <li>Branch will be notified and can view rejection details</li>
                        </ul>
                    </div>

                    <!-- Confirmation -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="confirmRejection" required>
                        <label class="form-check-label" for="confirmRejection">
                            I confirm that I have thoroughly reviewed this application and
                            authorize its rejection under Head Office authority.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-ban me-1"></i> Reject Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-fill rejection reason based on category
    document.getElementById('rejection_category').addEventListener('change', function() {
        const category = this.value;
        const reasonTextarea = document.getElementById('rejection_reason');

        const reasons = {
            'eligibility': 'The application does not meet the minimum eligibility criteria as per SACCO policies. Please review the membership requirements.',
            'credit_score': 'The credit assessment indicates insufficient credit score based on previous loan history and savings pattern.',
            'savings_balance': 'The current savings balance does not meet the minimum requirement of 20% of the requested loan amount.',
            'guarantors': 'The provided guarantors do not meet the required criteria or their verification is incomplete.',
            'collateral': 'The collateral provided is insufficient or does not meet the required valuation criteria.',
            'documentation': 'Required documentation is incomplete or invalid. Please submit all necessary documents.',
            'repayment_capacity': 'The repayment capacity assessment indicates insufficient income to service the requested loan amount.',
            'policy_violation': 'This application violates one or more SACCO lending policies.',
            'fraud_suspicion': 'The application contains discrepancies that require further investigation.',
            'other': 'The application has been rejected based on comprehensive review.'
        };

        if (reasons[category] && !reasonTextarea.value) {
            reasonTextarea.value = reasons[category];
        }
    });

    // Set re-apply days based on severity
    document.getElementById('severity_level').addEventListener('change', function() {
        const severity = this.value;
        const reapplyInput = document.getElementById('reapply_after_days');

        const daysMap = {
            'low': 30,
            'medium': 90,
            'high': 180,
            'permanent': 365
        };

        if (daysMap[severity]) {
            reapplyInput.value = daysMap[severity];
        }
    });
</script>
@endpush
