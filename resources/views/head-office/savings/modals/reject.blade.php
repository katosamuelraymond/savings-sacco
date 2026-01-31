<div class="modal fade" id="rejectModal{{ $transaction->id ?? '' }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle me-2"></i>Reject Withdrawal
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('head-office.savings.reject', $transaction->id ?? '') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Warning:</strong> Rejecting this withdrawal will release the hold amount back to the member's available balance.
                    </div>

                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4"
                                  placeholder="Please provide a clear reason for rejecting this withdrawal..." required></textarea>
                        <div class="form-text">This reason will be visible to branch staff and the member.</div>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="confirmReject" required>
                        <label class="form-check-label" for="confirmReject">
                            I confirm I want to reject this withdrawal request.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Withdrawal</button>
                </div>
            </form>
        </div>
    </div>
</div>
