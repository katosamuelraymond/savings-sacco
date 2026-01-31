<footer class="bg-white border-top py-3 mt-4">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="text-muted small">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            @if(request()->secure())
                                <i class="fas fa-shield-alt text-success me-1"></i>
                                <span>Secure Connection</span>
                            @else
                                <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                                <span>Not Secure</span>
                            @endif
                        </div>
                        <div>
                            <i class="fas fa-sign-in-alt me-1"></i>
                            Last login: {{ auth()->user()->last_login_at?->format('M d, Y h:i A') ?? 'Never' }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="text-muted small">
                    <div class="d-flex align-items-center justify-content-end">
                        <div class="me-3">
                            <i class="fas fa-server me-1"></i>
                            <span id="serverTime">{{ now()->format('h:i A') }}</span>
                        </div>
                        <div>
                            <i class="fas fa-copyright me-1"></i>
                            {{ date('Y') }} Capital Investment Club · v1.0.0
                            @if(app()->environment('local'))
                                <span class="badge bg-info ms-2">Development</span>
                            @elseif(app()->environment('staging'))
                                <span class="badge bg-warning ms-2">Staging</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
    // Update server time
    function updateServerTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });
        document.getElementById('serverTime').textContent = timeString;
    }

    // Update time every minute
    setInterval(updateServerTime, 60000);
    updateServerTime();
</script>
