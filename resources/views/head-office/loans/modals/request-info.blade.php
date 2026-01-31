<!-- resources/views/loans/modals/request-info.blade.php -->
<div class="modal fade" id="requestInfoModal" tabindex="-1" aria-labelledby="requestInfoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="requestInfoModalLabel">
                    <i class="fas fa-question-circle me-2"></i>Request Additional Information
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('head-office.loans.request-info', $loan->id) }}" method="POST" id="requestInfoForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> This will send a request to the branch for additional information.
                        The loan will remain in pending status until information is provided.
                    </div>

                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="information_type" class="form-label">
                                Information Type <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="information_type" name="information_type" required>
                                <option value="">Select type...</option>
                                <option value="documents">Additional Documents</option>
                                <option value="clarification">Clarification Needed</option>
                                <option value="verification">Verification Required</option>
                                <option value="guarantor">Guarantor Information</option>
                                <option value="collateral">Collateral Details</option>
                                <option value="income">Income Verification</option>
                                <option value="other">Other Information</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="information_request" class="form-label">
                                Information Request <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control"
                                      id="information_request"
                                      name="information_request"
                                      rows="4"
                                      placeholder="Clearly specify what additional information you need from the branch..."
                                      required></textarea>
                            <div class="form-text">Be specific about what documents or clarifications are needed</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="response_deadline" class="form-label">
                                Response Deadline <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                   class="form-control"
                                   id="response_deadline"
                                   name="response_deadline"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   max="{{ date('Y-m-d', strtotime('+30 days')) }}"
                                   required>
                            <div class="form-text">Date by which branch must respond</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="priority" class="form-label">
                                Priority Level
                            </label>
                            <select class="form-select" id="priority" name="priority">
                                <option value="low">Low</option>
                                <option value="normal" selected>Normal</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Required Documents (Check all that apply)</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="required_docs[]" value="id_copy" id="id_copy">
                                        <label class="form-check-label" for="id_copy">
                                            Clear National ID Copy
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="required_docs[]" value="pay_slips" id="pay_slips">
                                        <label class="form-check-label" for="pay_slips">
                                            Recent Pay Slips (3 months)
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="required_docs[]" value="bank_statements" id="bank_statements">
                                        <label class="form-check-label" for="bank_statements">
                                            Bank Statements
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="required_docs[]" value="business_docs" id="business_docs">
                                        <label class="form-check-label" for="business_docs">
                                            Business Registration/Records
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="required_docs[]" value="collateral_proof" id="collateral_proof">
                                        <label class="form-check-label" for="collateral_proof">
                                            Collateral Ownership Proof
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="required_docs[]" value="other_docs" id="other_docs">
                                        <label class="form-check-label" for="other_docs">
                                            Other Documents
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="internal_notes" class="form-label">
                                Internal Notes (Not Sent to Branch)
                            </label>
                            <textarea class="form-control"
                                      id="internal_notes"
                                      name="internal_notes"
                                      rows="3"
                                      placeholder="Internal notes about this request..."></textarea>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-clock me-2"></i>
                        <strong>Note:</strong> The loan application will be paused until the requested information
                        is provided by the branch. If no response by deadline, application may be rejected.
                    </div>

                    <!-- Confirmation -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="confirmRequest" required>
                        <label class="form-check-label" for="confirmRequest">
                            I confirm that I need additional information to make a decision on this loan application.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-paper-plane me-1"></i> Send Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
