<div class="modal fade" id="verifyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Verify Transaction</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('head-office.savings.verify', $saving->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to verify this transaction?</p>
                    <div class="alert alert-info">
                        <strong>Details:</strong><br>
                        Reference: {{ $saving->reference_number }}<br>
                        Member: {{ $saving->user->full_name }}<br>
                        Amount: {{ number_format($saving->amount) }}<br>
                        Type: {{ ucfirst($saving->transaction_type) }}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Verify</button>
                </div>
            </form>
        </div>
    </div>
</div>
