<div class="modal fade" id="approveModal{{ $transaction->id ?? '' }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i>Approve Withdrawal
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('head-office.savings.approve', $transaction->id ?? '') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Withdrawal Details:</strong><br>
                        Reference: {{ $transaction->reference_number ?? '' }}<br>
                        Member: {{ $transaction->user->full_name ?? '' }}<br>
                        Amount: {{ number_format($transaction->amount ?? 0) }}<br>
                        Purpose: {{ ucfirst($transaction->withdrawal_purpose ?? '') }}
                    </div>

                    <div class="mb-3">
                        <label for="approval_notes" class="form-label">Approval Notes</label>
                        <textarea class="form-control" id="approval_notes" name="approval_notes" rows="3"
                                  placeholder="Optional notes about this approval..."></textarea>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="confirmApprove" required>
                        <label class="form-check-label" for="confirmApprove">
                            I confirm this withdrawal meets all requirements and should be approved.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Approve Withdrawal</button>
                </div>
            </form>
        </div>
    </div>
</div>
