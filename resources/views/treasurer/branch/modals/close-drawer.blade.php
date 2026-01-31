<div class="modal fade" id="closeDrawerModal" tabindex="-1" aria-labelledby="closeDrawerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('treasurer.branch.drawer.close') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="closeDrawerModalLabel">
                        <i class="fas fa-lock me-2"></i> Close Cash Drawer
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-body">
                                    <h6 class="card-subtitle mb-2 text-muted">Opening Balance</h6>
                                    <h4 class="text-primary">UGX {{ number_format($cashDrawer->opening_balance, 0) }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-body">
                                    <h6 class="card-subtitle mb-2 text-muted">Current Display</h6>
                                    <h4 class="text-success">UGX {{ number_format($cashDrawer->current_balance, 0) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="closing_balance" class="form-label">Actual Cash Count *</label>
                        <div class="input-group">
                            <span class="input-group-text">UGX</span>
                            <input type="number" class="form-control" id="closing_balance"
                                   name="closing_balance" value="{{ $cashDrawer->current_balance }}"
                                   min="0" step="1000" required>
                        </div>
                        <small class="text-muted">Physically count the cash in the drawer and enter the exact amount</small>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2"
                                  placeholder="Any notes about discrepancies or observations..."></textarea>
                    </div>

                    @php
                        $expectedBalance = $cashDrawer->current_balance;
                        $variance = 0; // Will be calculated after closing balance entry
                    @endphp

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Important:</strong> Once closed, you cannot re-open this drawer session.
                        All transactions will be recorded and reconciled.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-lock me-2"></i> Close & Reconcile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
