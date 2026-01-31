<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-body p-5 text-center">
                <div class="mb-4">
                    <div class="mx-auto rounded-circle bg-success d-flex align-items-center justify-content-center"
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-check fa-2x text-white"></i>
                    </div>
                </div>
                <h4 class="mb-3" id="successModalTitle">Success!</h4>
                <p class="text-muted mb-4" id="successModalMessage">Operation completed successfully.</p>
                <button type="button" class="btn btn-success px-4" data-bs-dismiss="modal">Continue</button>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-body p-5 text-center">
                <div class="mb-4">
                    <div class="mx-auto rounded-circle bg-danger d-flex align-items-center justify-content-center"
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-times fa-2x text-white"></i>
                    </div>
                </div>
                <h4 class="mb-3" id="errorModalTitle">Error!</h4>
                <p class="text-muted mb-4" id="errorModalMessage">An error occurred. Please try again.</p>
                <button type="button" class="btn btn-danger px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-0 px-5 pb-5 text-center">
                <div class="mb-4">
                    <div class="mx-auto rounded-circle bg-warning d-flex align-items-center justify-content-center"
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-question fa-2x text-white"></i>
                    </div>
                </div>
                <h4 class="mb-3" id="confirmationModalTitle">Are you sure?</h4>
                <p class="text-muted mb-4" id="confirmationModalMessage">This action cannot be undone.</p>
                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="confirmActionBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Show success modal
    function showSuccessModal(title, message, callback = null) {
        const modalEl = document.getElementById('successModal');
        const modalTitle = modalEl.querySelector('#successModalTitle');
        const modalMessage = modalEl.querySelector('#successModalMessage');

        modalTitle.textContent = title || 'Success!';
        modalMessage.textContent = message || 'Operation completed successfully.';

        const modal = new bootstrap.Modal(modalEl);
        modal.show();

        if (callback) {
            modalEl.addEventListener('hidden.bs.modal', callback, { once: true });
        }
    }

    // Show error modal
    function showErrorModal(title, message) {
        const modalEl = document.getElementById('errorModal');
        const modalTitle = modalEl.querySelector('#errorModalTitle');
        const modalMessage = modalEl.querySelector('#errorModalMessage');

        modalTitle.textContent = title || 'Error!';
        modalMessage.textContent = message || 'An error occurred. Please try again.';

        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }

    // Show confirmation modal
    function showConfirmationModal(title, message, confirmCallback, cancelCallback = null) {
        const modalEl = document.getElementById('confirmationModal');
        const modalTitle = modalEl.querySelector('#confirmationModalTitle');
        const modalMessage = modalEl.querySelector('#confirmationModalMessage');
        const confirmBtn = modalEl.querySelector('#confirmActionBtn');

        modalTitle.textContent = title || 'Are you sure?';
        modalMessage.textContent = message || 'This action cannot be undone.';

        // Set up confirm button
        const confirmHandler = function() {
            confirmCallback();
            modal.hide();
        };

        confirmBtn.removeEventListener('click', confirmHandler);
        confirmBtn.addEventListener('click', confirmHandler);

        const modal = new bootstrap.Modal(modalEl);
        modal.show();

        // Set up cancel callback
        if (cancelCallback) {
            modalEl.addEventListener('hidden.bs.modal', cancelCallback, { once: true });
        }
    }

    // Auto-show success modal if URL has success parameter
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('success')) {
            const message = urlParams.get('message') || 'Operation completed successfully.';
            showSuccessModal('Success!', message);

            // Clean URL
            const url = new URL(window.location);
            url.searchParams.delete('success');
            url.searchParams.delete('message');
            window.history.replaceState({}, document.title, url.toString());
        }
    });
</script>
