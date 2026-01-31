<div class="modal fade" id="openDrawerModal" tabindex="-1" aria-labelledby="openDrawerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('treasurer.branch.drawer.open') }}" method="POST">

                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="openDrawerModalLabel">
                        <i class="fas fa-unlock me-2"></i> Open Cash Drawer
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="drawer_number" class="form-label">Drawer Number *</label>
                        <input type="text" class="form-control" id="drawer_number" name="drawer_number"
                               value="DRAWER-{{ strtoupper(substr(md5(time()), 0, 6)) }}" required readonly>
                        <small class="text-muted">Unique identifier for this cash drawer session</small>
                    </div>

                    <div class="mb-3">
                        <label for="opening_balance" class="form-label">Opening Balance *</label>
                        <div class="input-group">
                            <span class="input-group-text">UGX</span>
                            <input type="number" class="form-control" id="opening_balance"
                                   name="opening_balance" value="0" min="0" step="1000" required>
                        </div>
                        <small class="text-muted">Enter the amount of cash in the drawer at opening</small>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> You will be responsible for all cash transactions in this drawer until you close it.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-unlock me-2"></i> Open Drawer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
