require('./bootstrap');
// Capital Investment Club - Main JavaScript

class App {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.initializePlugins();
        this.setupGlobalHandlers();
    }

    setupEventListeners() {
        // Mobile sidebar close on navigation
        $(document).on('click', '.sidebar .nav-link', function() {
            if ($(window).width() < 992) {
                $('#sidebar').removeClass('show');
                $('#overlay').removeClass('active');
                $('body').css('overflow', '');
            }
        });

        // Close dropdowns when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.dropdown').length) {
                $('.dropdown-menu').removeClass('show');
            }
        });

        // Form submission handling
        $(document).on('submit', 'form', function() {
            const btn = $(this).find('button[type="submit"]');
            if (btn.length) {
                btn.prop('disabled', true);
                btn.html('<span class="spinner-border spinner-border-sm me-2"></span> Processing...');
            }
        });
    }

    initializePlugins() {
        // Additional plugin initializations
        $('[data-bs-toggle="tooltip"]').tooltip();
        $('[data-bs-toggle="popover"]').popover();
    }

    setupGlobalHandlers() {
        // AJAX error handling
        $(document).ajaxError(function(event, jqxhr, settings, thrownError) {
            if (jqxhr.status === 419) {
                Swal.fire({
                    title: 'Session Expired',
                    text: 'Your session has expired. Please refresh the page.',
                    icon: 'warning',
                    confirmButtonText: 'Refresh'
                }).then(() => {
                    window.location.reload();
                });
            }
        });

        // Handle offline/online status
        window.addEventListener('online', this.updateOnlineStatus);
        window.addEventListener('offline', this.updateOnlineStatus);
        this.updateOnlineStatus();
    }

    updateOnlineStatus() {
        const status = navigator.onLine ? 'online' : 'offline';
        if (status === 'offline') {
            this.showOfflineAlert();
        } else {
            this.hideOfflineAlert();
        }
    }

    showOfflineAlert() {
        if (!$('#offlineAlert').length) {
            const alert = `
                <div id="offlineAlert" class="alert alert-warning alert-dismissible fade show m-3 position-fixed top-0 end-0" style="z-index: 9999;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-wifi-slash me-2"></i>
                        <div class="flex-grow-1">
                            You are currently offline. Some features may be unavailable.
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            `;
            $('body').append(alert);
        }
    }

    hideOfflineAlert() {
        $('#offlineAlert').alert('close');
    }

    // Utility functions
    static formatCurrency(amount) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'UGX',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount);
    }

    static formatDate(date) {
        return new Date(date).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    static showLoading(selector = 'body') {
        $(selector).append(`
            <div class="loading-overlay">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `);
    }

    static hideLoading() {
        $('.loading-overlay').remove();
    }
}

// Initialize app when DOM is ready
$(document).ready(function() {
    window.App = new App();
});

// Export for modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = App;
}
