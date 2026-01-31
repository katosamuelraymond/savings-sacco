<div class="modal fade" id="reverseModal{{ $transaction->id ?? '' }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fas fa-undo me-2"></i>Reverse Transaction
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('head-office.savings.reverse', $transaction->id ?? '') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Critical Action:</strong> Reversing a transaction will undo its effect on the member's balance.
                        This action should only be used for correcting errors.
                    </div>

                    <div class="alert alert-info">
                        <strong>Transaction Details:</strong><br>
                        Reference: {{ $transaction->reference_number ?? '' }}<br>
                        Member: {{ $transaction->user->full_name ?? '' }}<br>
                        Type: {{ ucfirst($transaction->transaction_type ?? '') }}<br>
                        Amount: {{ number_format($transaction->amount ?? 0) }}<br>
                        Date: {{ $transaction->transaction_date->format('M d, Y') ?? '' }}
                    </div>

                    <div class="mb-3">
                        <label for="reversal_reason" class="form-label">Reason for Reversal <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="reversal_reason" name="reversal_reason" rows="4"
                                  placeholder="Detailed reason for reversing this transaction..." required></textarea>
                        <div class="form-text">This reason will be recorded in the audit log.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Reversal Type</label>
                        <select class="form-select" name="reversal_type" id="reversal_type">
                            <option value="full">Full Reversal</option>
                            <option value="partial">Partial Reversal</option>
                        </select>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="confirmReverse" required>
                        <label class="form-check-label" for="confirmReverse">
                            I understand this action cannot be undone and will affect the member's balance.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Reverse Transaction</button>
                </div>
            </form>
        </div>
    </div>
</div>
