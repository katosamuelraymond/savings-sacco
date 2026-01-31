<!-- Confirm Delete Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="confirmDeleteMessage">Are you sure you want to delete this item? This action cannot be undone.</p>
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Warning:</strong> This will permanently remove the record from the system.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="confirmDeleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize delete confirmation
    document.addEventListener('DOMContentLoaded', function() {
        const deleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
        const deleteForm = document.getElementById('confirmDeleteForm');
        const deleteMessage = document.getElementById('confirmDeleteMessage');

        // Attach to all delete buttons with data attributes
        document.querySelectorAll('[data-confirm-delete]').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                // Get item details
                const itemName = this.getAttribute('data-item-name') || 'this item';
                const message = this.getAttribute('data-message') || `Are you sure you want to delete ${itemName}? This action cannot be undone.`;

                // Set message
                deleteMessage.textContent = message;

                // Set form action
                const formAction = this.getAttribute('data-action') || this.closest('form').action;
                deleteForm.action = formAction;

                // Show modal
                deleteModal.show();
            });
        });

        // Also handle form buttons with confirm-delete class
        document.querySelectorAll('form .confirm-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                const itemName = this.getAttribute('data-item-name') || 'this item';
                const message = this.getAttribute('data-message') || `Are you sure you want to delete ${itemName}? This action cannot be undone.`;

                deleteMessage.textContent = message;
                deleteForm.action = form.action;
                deleteModal.show();
            });
        });
    });
</script>
