<header class="header" id="header">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid px-2 px-sm-3 px-lg-4">
            <!-- Mobile Menu Toggle & Brand Container -->
            <div class="d-flex align-items-center flex-grow-1">
                <!-- Mobile Menu Toggle -->
                <button class="btn btn-link text-white d-lg-none p-1 me-2" type="button" id="sidebarToggle" aria-label="Toggle menu">
                    <i class="fas fa-bars fa-lg"></i>
                </button>

                <!-- Brand Logo -->
                <a class="navbar-brand d-flex align-items-center me-auto me-md-0" href="{{ route('member.dashboard') }}">
                    <div class="d-flex align-items-center">
                        <div class="brand-icon bg-white rounded-circle p-2 me-2">
                            <i class="fas fa-handshake text-success" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="brand-text d-none d-md-block">
                            <span class="fw-bold fs-6 lh-1">Capital Investment</span>
                            <small class="d-block text-white-50 opacity-75" style="font-size: 0.7rem;">Club</small>
                        </div>
                    </div>
                </a>

                <!-- Mobile Stats -->
                <div class="d-flex d-md-none align-items-center ms-auto me-2">
                    <div class="text-white text-end me-2">
                        <small class="d-block opacity-75" style="font-size: 0.7rem;">Next Due</small>
                        <strong class="d-block fw-semibold" style="font-size: 0.85rem;">{{ auth()->user()->next_payment_date?->format('M d') ?? '--' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Desktop Stats -->
            <div class="d-none d-md-flex align-items-center ms-auto me-3 me-lg-4">
                <div class="text-white text-center me-3 me-xl-4">
                    <small class="d-block opacity-75" style="font-size: 0.75rem;">Available Limit</small>
                    <strong class="d-block fs-6 fw-semibold lh-1">UGX {{ number_format(auth()->user()->available_limit ?? 0, 0) }}</strong>
                </div>
                <div class="vr text-white opacity-25 mx-2 d-none d-xl-block" style="height: 1.5rem;"></div>
                <div class="text-white text-center">
                    <small class="d-block opacity-75" style="font-size: 0.75rem;">Next Payment</small>
                    <strong class="d-block fs-6 fw-semibold lh-1">{{ auth()->user()->next_payment_date?->format('M d') ?? 'None' }}</strong>
                </div>
            </div>

            <!-- Right Side Menu -->
            <div class="navbar-nav align-items-center flex-row">
                <!-- Notifications -->
                <div class="nav-item dropdown me-2">
                    <a class="nav-link text-white position-relative p-1 p-md-2" href="#" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                        <i class="fas fa-bell fa-lg"></i>
                        @if(auth()->user()->unreadNotifications()->count() > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-2 border-white"
                              style="font-size: 0.6rem; padding: 0.2rem 0.35rem; min-width: 18px; min-height: 18px;">
                            {{ min(auth()->user()->unreadNotifications()->count(), 9) }}
                            @if(auth()->user()->unreadNotifications()->count() > 9)+@endif
                        </span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-md" style="min-width: 300px;">
                        <div class="dropdown-header d-flex justify-content-between align-items-center py-2 px-3">
                            <strong class="text-dark">Notifications</strong>
                            @if(auth()->user()->unreadNotifications()->count() > 0)
                            <a href="#" class="text-primary small text-decoration-none">Mark read</a>
                            @endif
                        </div>
                        <div class="dropdown-divider m-0"></div>
                        <div class="notification-list" style="max-height: 300px; overflow-y: auto;">
                            @forelse(auth()->user()->notifications()->take(4)->get() as $notification)
                            <a class="dropdown-item {{ $notification->unread() ? 'bg-light' : '' }} p-2" href="#">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-2">
                                        @if($notification->type == 'App\Notifications\PaymentReminder')
                                        <div class="avatar avatar-sm bg-warning text-white rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="fas fa-money-bill-wave fa-xs"></i>
                                        </div>
                                        @elseif($notification->type == 'App\Notifications\MeetingReminder')
                                        <div class="avatar avatar-sm bg-info text-white rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="fas fa-calendar-alt fa-xs"></i>
                                        </div>
                                        @else
                                        <div class="avatar avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="fas fa-info-circle fa-xs"></i>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="fw-medium text-truncate">{{ $notification->data['title'] ?? 'Notification' }}</div>
                                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                        @if($notification->unread())
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 float-end mt-1">New</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                            @empty
                            <div class="text-center py-3 px-2">
                                <i class="fas fa-bell-slash text-muted fa-lg mb-2"></i>
                                <p class="text-muted mb-0 small">No notifications</p>
                            </div>
                            @endforelse
                        </div>
                        <div class="dropdown-divider m-0"></div>
                        <a class="dropdown-item text-center text-primary py-2" href="#">
                            <i class="fas fa-eye me-1"></i> View all
                        </a>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white d-flex align-items-center p-1 p-md-2" href="#"
                       role="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="User menu">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm bg-white text-success me-1 me-md-2">
                                {{ substr(auth()->user()->first_name, 0, 1) }}{{ substr(auth()->user()->last_name, 0, 1) }}
                            </div>
                            <div class="d-none d-sm-block text-start">
                                <span class="d-block fw-medium" style="font-size: 0.875rem;">{{ auth()->user()->first_name }}</span>
                            </div>
                            {{-- <i class="fas fa-chevron-down ms-1 ms-md-2 fa-xs"></i> --}}
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="min-width: 250px;">
                        <li>
                            <div class="dropdown-header px-3 py-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-md bg-success text-white me-3">
                                        {{ substr(auth()->user()->first_name, 0, 1) }}{{ substr(auth()->user()->last_name, 0, 1) }}
                                    </div>
                                    <div style="min-width: 0;">
                                        <strong class="d-block text-truncate">{{ auth()->user()->full_name }}</strong>
                                        <small class="text-muted d-block text-truncate">{{ auth()->user()->email }}</small>
                                        <small class="text-success fw-medium">{{ auth()->user()->member_number }}</small>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li><hr class="dropdown-divider m-0"></li>
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('member.profile.index') }}">
                                <i class="fas fa-user me-2 text-muted"></i>My Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="#">
                                <i class="fas fa-cog me-2 text-muted"></i>Settings
                            </a>
                        </li>
                        @if(auth()->user()->role == 'admin')
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-user-shield me-2 text-muted"></i>Admin Panel
                            </a>
                        </li>
                        @elseif(auth()->user()->role == 'treasurer')
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('treasurer.dashboard') }}">
                                <i class="fas fa-coins me-2 text-muted"></i>Treasurer Panel
                            </a>
                        </li>
                        @elseif(auth()->user()->role == 'secretary')
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('secretary.dashboard') }}">
                                <i class="fas fa-file-alt me-2 text-muted"></i>Secretary Panel
                            </a>
                        </li>
                        @endif
                        <li><hr class="dropdown-divider m-0"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="dropdown-item p-0">
                                @csrf
                                <button type="submit" class="btn btn-link text-danger w-100 text-start px-3 py-2">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>

<style>
    /* =========================
       BASE HEADER STYLES
       ========================= */
    .header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 60px;
        z-index: 1030;
        background: linear-gradient(135deg, #146c43 0%, #0d5030 100%);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    @media (min-width: 992px) {
        .header {
            left: var(--sidebar-width, 250px);
        }
    }

    .navbar {
        padding: 0;
        height: 60px;
        min-height: 60px;
        background: transparent !important;
    }

    .container-fluid {
        height: 100%;
        display: flex;
        align-items: center;
    }

    /* =========================
       DROPDOWN FIXES - CORRECT POSITIONING
       ========================= */
    .dropdown-menu {
        margin-top: 0.25rem !important;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        border-radius: 10px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        animation: slideDown 0.2s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Mobile dropdown positioning */
    @media (max-width: 991.98px) {
        .dropdown-menu {
            position: fixed !important;
            top: 60px !important;
            right: 1rem !important;
            left: auto !important;
            max-width: calc(100vw - 2rem);
            transform: none !important;
        }

        /* Ensure dropdowns don't push header */
        .navbar-nav .dropdown-menu {
            position: fixed !important;
        }
    }

    /* Desktop dropdown positioning */
    @media (min-width: 992px) {
        .dropdown-menu {
            position: absolute !important;
        }
    }

    /* =========================
       RESPONSIVE BREAKPOINTS
       ========================= */
    /* Extra small devices (phones, less than 576px) */
    @media (max-width: 575.98px) {
        .container-fluid {
            padding-left: 0.75rem !important;
            padding-right: 0.75rem !important;
        }

        .navbar-brand {
            max-width: 140px;
        }

        .brand-icon {
            padding: 0.5rem !important;
        }

        .brand-icon i {
            font-size: 1.25rem !important;
        }

        .avatar-sm {
            width: 28px !important;
            height: 28px !important;
            font-size: 0.75rem !important;
        }

        .dropdown-menu {
            min-width: 280px !important;
            max-width: calc(100vw - 1.5rem);
            right: 0.75rem !important;
        }
    }

    /* Small devices (landscape phones, 576px and up) */
    @media (min-width: 576px) and (max-width: 767.98px) {
        .container-fluid {
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        .brand-text {
            display: none !important;
        }

        .dropdown-menu {
            min-width: 320px !important;
        }
    }

    /* Medium devices (tablets, 768px and up) */
    @media (min-width: 768px) and (max-width: 991.98px) {
        .container-fluid {
            padding-left: 1.5rem !important;
            padding-right: 1.5rem !important;
        }

        .dropdown-menu {
            min-width: 320px !important;
        }
    }

    /* Large devices (desktops, 992px and up) */
    @media (min-width: 992px) {
        .container-fluid {
            padding-left: 2rem !important;
            padding-right: 2rem !important;
        }

        .dropdown-menu {
            min-width: 350px !important;
        }
    }

    /* =========================
       COMPONENT STYLES
       ========================= */
    /* Brand Logo */
    .navbar-brand {
        padding: 0;
        min-width: 0;
        flex-shrink: 1;
    }

    /* Notification Bell */
    .badge.bg-danger {
        box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.2);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: translate(-50%, -50%) scale(1); }
        50% { transform: translate(-50%, -50%) scale(1.1); }
        100% { transform: translate(-50%, -50%) scale(1); }
    }

    .dropdown-item {
        padding: 0.5rem 1rem;
        border-radius: 5px;
        margin: 0.125rem 0.5rem;
        transition: all 0.2s ease;
    }

    .dropdown-item:hover {
        background: rgba(20, 108, 67, 0.1);
    }

    /* Notification dropdown scroll */
    .notification-list {
        scrollbar-width: thin;
        scrollbar-color: #dee2e6 #f8f9fa;
    }

    .notification-list::-webkit-scrollbar {
        width: 6px;
    }

    .notification-list::-webkit-scrollbar-track {
        background: #f8f9fa;
    }

    .notification-list::-webkit-scrollbar-thumb {
        background: #dee2e6;
        border-radius: 3px;
    }

    /* Avatar */
    .avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: white;
        text-transform: uppercase;
        flex-shrink: 0;
    }

    .avatar-sm {
        width: 32px;
        height: 32px;
        font-size: 0.875rem;
    }

    .avatar-md {
        width: 48px;
        height: 48px;
        font-size: 1.25rem;
    }

    /* =========================
       VERY SMALL DEVICES FIX
       ========================= */
    @media (max-width: 399.98px) {
        .container-fluid {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }

        /* More compact spacing */
        .nav-item.dropdown.me-2 {
            margin-right: 0.25rem !important;
        }

        .navbar-brand {
            max-width: 120px;
        }

        .brand-icon {
            padding: 0.375rem !important;
            margin-right: 0.5rem !important;
        }

        .brand-icon i {
            font-size: 1.1rem !important;
        }

        /* Smaller icons */
        .fa-bell.fa-lg {
            font-size: 1.1rem !important;
        }

        .avatar-sm {
            width: 26px !important;
            height: 26px !important;
            font-size: 0.7rem !important;
        }

        .fa-chevron-down.fa-xs {
            font-size: 0.6rem !important;
        }

        /* Ensure dropdowns don't overflow */
        .dropdown-menu {
            min-width: 260px !important;
            max-width: calc(100vw - 1rem);
            right: 0.5rem !important;
        }
    }

    /* =========================
       PREVENT HEADER EXPANSION
       ========================= */
    .navbar-nav {
        flex-direction: row !important;
        align-items: center;
        margin-left: auto;
    }

    .nav-item {
        position: relative;
        display: flex;
        align-items: center;
        height: 100%;
    }

    /* Ensure dropdown buttons don't stretch */
    .nav-link {
        display: flex;
        align-items: center;
        height: 100%;
        white-space: nowrap;
    }

    /* Make sure dropdowns are absolutely positioned */
    .dropdown-menu.show {
        display: block;
    }

    /* Prevent dropdown from affecting layout */
    .dropdown {
        position: static !important;
    }

    @media (max-width: 991.98px) {
        .dropdown-menu.dropdown-menu-end {
            right: 0 !important;
            left: auto !important;
        }
    }

    /* =========================
       FIX FOR SMALL DEVICES
       ========================= */
    @media (max-width: 767.98px) {
        .container-fluid {
            flex-wrap: nowrap !important;
        }

        .navbar-nav {
            flex-shrink: 0;
        }

        /* Prevent header from expanding */
        .header {
            overflow: visible !important;
        }

        .navbar {
            overflow: visible !important;
        }
    }
</style>
