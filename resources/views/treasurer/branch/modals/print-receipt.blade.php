<div class="modal fade" id="printReceiptModal" tabindex="-1" aria-labelledby="printReceiptModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="printReceiptForm" action="#" method="GET" target="_blank">
                <div class="modal-header">
                    <h5 class="modal-title" id="printReceiptModalLabel">
                        <i class="fas fa-print me-2"></i> Print Transaction Receipt
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="receipt_reference" class="form-label">Transaction Reference Number *</label>
                        <input type="text" class="form-control" id="receipt_reference"
                               name="reference" required placeholder="Enter transaction reference number">
                        <small class="text-muted">Enter the reference number from the transaction slip</small>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> The receipt will open in a new window for printing.
                        Make sure your printer is ready.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-print me-2"></i> Print Receipt
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('printReceiptForm');
        const referenceInput = document.getElementById('receipt_reference');

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const reference = referenceInput.value.trim();
            if (!reference) {
                alert('Please enter a transaction reference number');
                return;
            }

            // Set the form action with the reference
            const url = "{{ route('treasurer.branch.print.receipt', ':reference') }}".replace(':reference', reference);
            form.action = url;

            // Submit the form (opens in new tab)
            window.open(url, '_blank');

            // Close the modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('printReceiptModal'));
            modal.hide();

            // Clear the input
            referenceInput.value = '';
        });
    });
</script>
