{{-- resources/views/partials/sidebar.blade.php --}}
<nav class="sidebar" id="sidebar">
    <!-- Simplified Sidebar Header -->
    <div class="sidebar-header text-center py-3 px-3 border-bottom border-white-10">
        <div class="d-flex align-items-center justify-content-center mb-1">
            <div class="avatar avatar-lg bg-white text-success d-flex align-items-center justify-content-center rounded-circle"
                 style="width: 40px; height: 40px; font-weight: 600; font-size: 15px;">
                {{ substr(auth()->user()->first_name, 0, 1) }}{{ substr(auth()->user()->last_name, 0, 1) }}
            </div>
        </div>
        <h6 class="mb-0 fw-bold text-white" style="font-size: 14px;">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</h6>

        @if(auth()->user()->member_number)
            <small class="text-white-50 d-block mt-1" style="font-size: 11px;">{{ auth()->user()->member_number }}</small>
        @elseif(auth()->user()->staff_id)
            <small class="text-white-50 d-block mt-1" style="font-size: 11px;">Staff ID: {{ auth()->user()->staff_id }}</small>
        @endif
        <small class="text-white-50 d-block mt-1" style="font-size: 11px;">{{ auth()->user()->role_label }}</small>
    </div>

    <!-- Scrollable Navigation Menu -->
    <div class="sidebar-menu py-2">
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item">
                @if(auth()->user()->role == 'member')
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('member.dashboard') ? 'active' : '' }}"
                       href="{{ route('member.dashboard') }}">
                        <i class="fas fa-home me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Dashboard</span>
                    </a>
                @elseif(auth()->user()->role == 'system_admin')
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                       href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-home me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Dashboard</span>
                    </a>
                @elseif(in_array(auth()->user()->role, ['head_office_admin', 'head_office_manager']))
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.dashboard') ? 'active' : '' }}"
                       href="{{ route('head-office.dashboard') }}">
                        <i class="fas fa-home me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Dashboard</span>
                    </a>
                @elseif(auth()->user()->role == 'branch_treasurer')
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-treasurer.dashboard') ? 'active' : '' }}"
                       href="{{ route('branch-treasurer.dashboard') }}">
                        <i class="fas fa-home me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Dashboard</span>
                    </a>
                @elseif(auth()->user()->role == 'mobile_treasurer')
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('mobile-treasurer.dashboard') ? 'active' : '' }}"
                       href="{{ route('mobile-treasurer.dashboard') }}">
                        <i class="fas fa-home me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Dashboard</span>
                    </a>
                @elseif(auth()->user()->role == 'branch_secretary')
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('secretary.dashboard') ? 'active' : '' }}"
                       href="{{ route('secretary.dashboard') }}">
                        <i class="fas fa-home me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Dashboard</span>
                    </a>
                @elseif(auth()->user()->role == 'branch_manager')
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-manager.dashboard') ? 'active' : '' }}"
                       href="{{ route('branch-manager.dashboard') }}">
                        <i class="fas fa-home me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Dashboard</span>
                    </a>
                @endif
            </li>

            <!-- ========== SYSTEM ADMIN MENU ITEMS ========== -->
            @if(auth()->user()->role == 'system_admin')
                <!-- System Management Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">System Management</small>
                </li>

                <!-- System Settings -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
                       href="{{ route('admin.settings.general') }}">
                        <i class="fas fa-cogs me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">System Settings</span>
                    </a>
                </li>

                <!-- User Management -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                       href="{{ route('admin.users.index') }}">
                        <i class="fas fa-users me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">All Users</span>
                        @php
                            $pendingAdminUsersCount = \App\Models\User::where('status', 'pending')->count();
                        @endphp
                        @if($pendingAdminUsersCount > 0)
                            <span class="sidebar-badge bg-warning">{{ $pendingAdminUsersCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Pending Users -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('admin.users.pending') ? 'active' : '' }}"
                       href="{{ route('admin.users.pending') }}">
                        <i class="fas fa-user-clock me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Pending Users</span>
                        @if($pendingAdminUsersCount > 0)
                            <span class="sidebar-badge bg-warning">{{ $pendingAdminUsersCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Database Management -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('admin.settings.database') ? 'active' : '' }}"
                       href="{{ route('admin.settings.database') }}">
                        <i class="fas fa-database me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Database</span>
                    </a>
                </li>

                <!-- Backup & Restore -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('admin.settings.backup') ? 'active' : '' }}"
                       href="{{ route('admin.settings.backup') }}">
                        <i class="fas fa-save me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Backup & Restore</span>
                    </a>
                </li>

                <!-- Logs & Monitoring -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}"
                       href="{{ route('admin.audit.logs') }}">
                        <i class="fas fa-clipboard-list me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">System Logs</span>
                    </a>
                </li>

                <!-- System Health -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">System Health</small>
                </li>

                <!-- System Status -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('admin.system.status') ? 'active' : '' }}"
                       href="{{ route('admin.system.status') }}">
                        <i class="fas fa-heartbeat me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">System Status</span>
                    </a>
                </li>

                <!-- Performance -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('admin.system.performance') ? 'active' : '' }}"
                       href="{{ route('admin.system.performance') }}">
                        <i class="fas fa-tachometer-alt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Performance</span>
                    </a>
                </li>
            @endif

            <!-- ========== MEMBER MENU ITEMS ========== -->
            @if(auth()->user()->role == 'member')
                <!-- Savings -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('member.savings.*') ? 'active' : '' }}"
                       href="{{ route('member.savings.index') }}">
                        <i class="fas fa-piggy-bank me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Savings</span>
                        @php
                            $pendingSavingsCount = auth()->user()->savings()->where('status', 'pending')->count();
                        @endphp
                        @if($pendingSavingsCount > 0)
                            <span class="sidebar-badge bg-warning">{{ $pendingSavingsCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Loans -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('member.loans.*') ? 'active' : '' }}"
                       href="{{ route('member.loans.my-loans') }}">
                        <i class="fas fa-hand-holding-usd me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Loans</span>
                        @php
                            $pendingLoansCount = auth()->user()->loans()->where('status', 'submitted')->count();
                        @endphp
                        @if($pendingLoansCount > 0)
                            <span class="sidebar-badge bg-warning">{{ $pendingLoansCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Transactions -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('member.transactions.*') ? 'active' : '' }}"
                       href="{{ route('member.transactions.index') }}">
                        <i class="fas fa-exchange-alt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Transactions</span>
                    </a>
                </li>

                <!-- Meetings -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('member.meetings.*') ? 'active' : '' }}"
                       href="{{ route('member.meetings.upcoming') }}">
                        <i class="fas fa-calendar-alt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Meetings</span>
                    </a>
                </li>

                <!-- Statements -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('member.statements.*') ? 'active' : '' }}"
                       href="{{ route('member.statements.savings') }}">
                        <i class="fas fa-file-invoice me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Statements</span>
                    </a>
                </li>

                <!-- Notifications -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('member.notifications.*') ? 'active' : '' }}"
                       href="{{ route('member.notifications.index') }}">
                        <i class="fas fa-bell me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Notifications</span>
                        @php
                            $unreadNotificationsCount = auth()->user()->unreadNotifications()->count();
                        @endphp
                        @if($unreadNotificationsCount > 0)
                            <span class="sidebar-badge bg-primary">{{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}</span>
                        @endif
                    </a>
                </li>
            @endif

            <!-- ========== HEAD OFFICE ADMIN/MANAGER MENU ITEMS ========== -->
            @if(in_array(auth()->user()->role, ['head_office_admin', 'head_office_manager']))
                <!-- User Management Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">User Management</small>
                </li>

                <!-- All Users -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.users.*') ? 'active' : '' }}"
                       href="{{ route('head-office.users.index') }}">
                        <i class="fas fa-users me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">All Users</span>
                    </a>
                </li>

                <!-- Pending Users -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.users.pending') ? 'active' : '' }}"
                       href="{{ route('head-office.users.pending') }}">
                        <i class="fas fa-user-clock me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Pending Approvals</span>
                        @php
                            $pendingUsersCount = \App\Models\User::where('status', 'pending')->count();
                        @endphp
                        @if($pendingUsersCount > 0)
                            <span class="sidebar-badge bg-warning">{{ $pendingUsersCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Add Staff -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.users.create') ? 'active' : '' }}"
                       href="{{ route('head-office.users.create') }}">
                        <i class="fas fa-user-tie me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Add Staff</span>
                    </a>
                </li>

                <!-- ========== SAVINGS MANAGEMENT SECTION ========== -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Savings Management</small>
                </li>

                <!-- Savings Dashboard -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.savings.dashboard') ? 'active' : '' }}"
                       href="{{ route('head-office.savings.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Savings Dashboard</span>
                    </a>
                </li>

                <!-- All Savings Transactions -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.savings.index') ? 'active' : '' }}"
                       href="{{ route('head-office.savings.index') }}">
                        <i class="fas fa-list-alt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">All Transactions</span>
                    </a>
                </li>

                <!-- Create Transaction -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.savings.create') ? 'active' : '' }}"
                       href="{{ route('head-office.savings.create') }}">
                        <i class="fas fa-plus-circle me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Create Transaction</span>
                    </a>
                </li>

                <!-- Deposits -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.savings.deposits') ? 'active' : '' }}"
                       href="{{ route('head-office.savings.deposits') }}">
                        <i class="fas fa-plus-circle me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Deposits</span>
                    </a>
                </li>

                <!-- Withdrawals -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.savings.withdrawals') ? 'active' : '' }}"
                       href="{{ route('head-office.savings.withdrawals') }}">
                        <i class="fas fa-minus-circle me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Withdrawals</span>
                    </a>
                </li>

                <!-- Buffer Transactions -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.savings.buffer.*') ? 'active' : '' }}"
                       href="{{ route('head-office.savings.buffer.transactions') }}">
                        <i class="fas fa-exchange-alt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Buffer Transactions</span>
                    </a>
                </li>

                <!-- Interest Management -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.savings.interest.*') ? 'active' : '' }}"
                       href="{{ route('head-office.savings.interest.transactions') }}">
                        <i class="fas fa-percentage me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Interest Management</span>
                    </a>
                </li>

                <!-- Member Portfolio -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.savings.member.portfolio') ? 'active' : '' }}"
                       href="#">
                        <i class="fas fa-user-circle me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Member Portfolio</span>
                    </a>
                </li>

                <!-- Savings Settings -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.savings.settings') ? 'active' : '' }}"
                       href="{{ route('head-office.savings.settings') }}">
                        <i class="fas fa-cog me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Savings Settings</span>
                    </a>
                </li>

                <!-- Loan Management Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Loan Management</small>
                </li>

                <!-- All Loans -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.loans.*') && !request()->routeIs('head-office.loans.pending', 'head-office.loans.approved', 'head-office.loans.disbursed', 'head-office.loans.active', 'head-office.loans.defaulted') ? 'active' : '' }}"
                       href="{{ route('head-office.loans.index') }}">
                        <i class="fas fa-hand-holding-usd me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">All Loans</span>
                    </a>
                </li>

                <!-- Pending Loans -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.loans.pending') ? 'active' : '' }}"
                       href="{{ route('head-office.loans.pending') }}">
                        <i class="fas fa-file-signature me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Pending Loans</span>
                        @php
                            $pendingLoansCount = \App\Models\Loan::where('status', 'submitted')->count();
                        @endphp
                        @if($pendingLoansCount > 0)
                            <span class="sidebar-badge bg-warning">{{ $pendingLoansCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Approved Loans -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.loans.approved') ? 'active' : '' }}"
                       href="{{ route('head-office.loans.approved') }}">
                        <i class="fas fa-check-circle me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Approved Loans</span>
                        @php
                            $approvedLoansCount = \App\Models\Loan::where('status', 'approved')->count();
                        @endphp
                        @if($approvedLoansCount > 0)
                            <span class="sidebar-badge bg-success">{{ $approvedLoansCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Active Loans -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.loans.active') ? 'active' : '' }}"
                       href="{{ route('head-office.loans.active') }}">
                        <i class="fas fa-money-bill-wave me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Active Loans</span>
                    </a>
                </li>

                <!-- Loan Portfolio -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.loans.portfolio') ? 'active' : '' }}"
                       href="{{ route('head-office.loans.portfolio') }}">
                        <i class="fas fa-chart-pie me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Loan Portfolio</span>
                    </a>
                </li>

                <!-- Loan Calculator -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.loans.calculator') ? 'active' : '' }}"
                       href="{{ route('head-office.loans.calculator') }}">
                        <i class="fas fa-calculator me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Loan Calculator</span>
                    </a>
                </li>

                <!-- Branch Management Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Branch Management</small>
                </li>

                <!-- Branches -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.branches.*') ? 'active' : '' }}"
                       href="{{ route('head-office.branches.index') }}">
                        <i class="fas fa-sitemap me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Branches</span>
                    </a>
                </li>

                <!-- Reports Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Reports</small>
                </li>

                <!-- Financial Reports -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.reports.*') ? 'active' : '' }}"
                       href="{{ route('head-office.reports.financial') }}">
                        <i class="fas fa-chart-bar me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Financial Reports</span>
                    </a>
                </li>

                <!-- Branch Performance -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.reports.branch-performance') ? 'active' : '' }}"
                       href="{{ route('head-office.reports.branch-performance') }}">
                        <i class="fas fa-chart-line me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Branch Performance</span>
                    </a>
                </li>

                <!-- Loan Reports -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.reports.loans') ? 'active' : '' }}"
                       href="{{ route('head-office.reports.loans') }}">
                        <i class="fas fa-hand-holding-usd me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Loan Reports</span>
                    </a>
                </li>

                <!-- Transactions -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Transactions</small>
                </li>

                <!-- All Transactions -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.transactions.*') ? 'active' : '' }}"
                       href="{{ route('head-office.transactions.index') }}">
                        <i class="fas fa-exchange-alt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Transactions</span>
                    </a>
                </li>

                <!-- Meetings -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Meetings</small>
                </li>

                <!-- All Meetings -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.meetings.*') ? 'active' : '' }}"
                       href="{{ route('head-office.meetings.index') }}">
                        <i class="fas fa-calendar-alt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Meetings</span>
                    </a>
                </li>

                <!-- Expenses -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Expenses</small>
                </li>

                <!-- All Expenses -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.expenses.*') ? 'active' : '' }}"
                       href="{{ route('head-office.expenses.index') }}">
                        <i class="fas fa-receipt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Expenses</span>
                    </a>
                </li>

                <!-- Settings Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Settings</small>
                </li>

                <!-- System Settings -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.settings.system') ? 'active' : '' }}"
                       href="{{ route('head-office.settings.system') }}">
                        <i class="fas fa-cog me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">System Settings</span>
                    </a>
                </li>

                <!-- Roles & Permissions -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.settings.roles') ? 'active' : '' }}"
                       href="{{ route('head-office.settings.roles') }}">
                        <i class="fas fa-user-shield me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Roles & Permissions</span>
                    </a>
                </li>

                <!-- Audit Logs -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('head-office.audit.*') ? 'active' : '' }}"
                       href="{{ route('head-office.audit.logs') }}">
                        <i class="fas fa-clipboard-list me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Audit Logs</span>
                    </a>
                </li>
            @endif

            <!-- ========== BRANCH TREASURER MENU ITEMS ========== -->
            @if(auth()->user()->role == 'branch_treasurer')
                <!-- Branch Operations Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Branch Operations</small>
                </li>

                <!-- Branch Dashboard -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-treasurer.branch.*') ? 'active' : '' }}"
                       href="{{ route('branch-treasurer.branch.index') }}">
                        <i class="fas fa-building me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Branch Operations</span>
                    </a>
                </li>

                <!-- Savings Management Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Savings Management</small>
                </li>

                <!-- Verify Savings -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-treasurer.transactions.verify') ? 'active' : '' }}"
                       href="{{ route('branch-treasurer.transactions.verify') }}">
                        <i class="fas fa-check-circle me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Verify Transactions</span>
                        @php
                            $pendingCount = \App\Models\Saving::where('status', 'pending')->where('branch_id', auth()->user()->branch_id)->count();
                        @endphp
                        @if($pendingCount > 0)
                            <span class="sidebar-badge bg-warning">{{ $pendingCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Record Manual -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-treasurer.transactions.record') ? 'active' : '' }}"
                       href="{{ route('branch-treasurer.transactions.record') }}">
                        <i class="fas fa-plus-circle me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Record Deposit</span>
                    </a>
                </li>

                <!-- Financial Management Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Financial Management</small>
                </li>

                <!-- Repayments -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-treasurer.repayments.*') ? 'active' : '' }}"
                       href="{{ route('branch-treasurer.repayments.index') }}">
                        <i class="fas fa-hand-holding-usd me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Loan Repayments</span>
                        @php
                            $overdueCount = \App\Models\LoanRepayment::where('status', 'pending')
                                ->where('due_date', '<', now())
                                ->where('branch_id', auth()->user()->branch_id)
                                ->count();
                        @endphp
                        @if($overdueCount > 0)
                            <span class="sidebar-badge bg-danger">{{ $overdueCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Expenses -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-treasurer.expenses.*') ? 'active' : '' }}"
                       href="{{ route('branch-treasurer.expenses.index') }}">
                        <i class="fas fa-receipt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Expenses</span>
                    </a>
                </li>

                <!-- Cash Management -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-treasurer.cash-management.*') ? 'active' : '' }}"
                       href="{{ route('branch-treasurer.cash-management.float') }}">
                        <i class="fas fa-cash-register me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Cash Drawer</span>
                    </a>
                </li>

                <!-- Reports Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Reports</small>
                </li>

                <!-- Daily Report -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-treasurer.reports.*') ? 'active' : '' }}"
                       href="{{ route('branch-treasurer.reports.daily-cash') }}">
                        <i class="fas fa-calendar-day me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Daily Report</span>
                    </a>
                </li>

                <!-- Transaction Summary -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-treasurer.reports.transaction-summary') ? 'active' : '' }}"
                       href="{{ route('branch-treasurer.reports.transaction-summary') }}">
                        <i class="fas fa-chart-bar me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Transaction Summary</span>
                    </a>
                </li>
            @endif

            <!-- ========== MOBILE TREASURER MENU ITEMS ========== -->
            @if(auth()->user()->role == 'mobile_treasurer')
                <!-- Collections Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Collections</small>
                </li>

                <!-- Today's Collections -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('mobile-treasurer.collections.today') ? 'active' : '' }}"
                       href="{{ route('mobile-treasurer.collections.today') }}">
                        <i class="fas fa-money-bill-wave me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Today's Collections</span>
                    </a>
                </li>

                <!-- Record Collection -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('mobile-treasurer.collections.record') ? 'active' : '' }}"
                       href="{{ route('mobile-treasurer.collections.record') }}">
                        <i class="fas fa-plus-circle me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Record Collection</span>
                    </a>
                </li>

                <!-- Settle Collections -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('mobile-treasurer.collections.settle') ? 'active' : '' }}"
                       href="{{ route('mobile-treasurer.collections.settle') }}">
                        <i class="fas fa-hand-holding-usd me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Settle Collections</span>
                    </a>
                </li>

                <!-- Members Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Members</small>
                </li>

                <!-- Member List -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('mobile-treasurer.members.list') ? 'active' : '' }}"
                       href="{{ route('mobile-treasurer.members.list') }}">
                        <i class="fas fa-users me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Member List</span>
                    </a>
                </li>

                <!-- Quick Search -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('mobile-treasurer.members.quick-search') ? 'active' : '' }}"
                       href="{{ route('mobile-treasurer.members.quick-search') }}">
                        <i class="fas fa-search me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Quick Search</span>
                    </a>
                </li>
            @endif

            <!-- ========== BRANCH SECRETARY MENU ITEMS ========== -->
            @if(auth()->user()->role == 'branch_secretary')
                <!-- Meetings Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Meetings</small>
                </li>

                <!-- Meetings -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('secretary.meetings.*') ? 'active' : '' }}"
                       href="{{ route('secretary.meetings.index') }}">
                        <i class="fas fa-calendar-alt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Meetings</span>
                    </a>
                </li>

                <!-- Members Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Members</small>
                </li>

                <!-- Member Directory -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('secretary.members.*') ? 'active' : '' }}"
                       href="{{ route('secretary.members.index') }}">
                        <i class="fas fa-address-book me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Members</span>
                    </a>
                </li>

                <!-- Register Member -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('secretary.members.register') ? 'active' : '' }}"
                       href="{{ route('secretary.members.register') }}">
                        <i class="fas fa-user-plus me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Register Member</span>
                    </a>
                </li>

                <!-- Communications Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Communications</small>
                </li>

                <!-- Announcements -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('secretary.announcements.*') ? 'active' : '' }}"
                       href="{{ route('secretary.announcements.index') }}">
                        <i class="fas fa-bullhorn me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Announcements</span>
                    </a>
                </li>
            @endif

            <!-- ========== BRANCH MANAGER MENU ITEMS ========== -->
            @if(auth()->user()->role == 'branch_manager')
                <!-- Staff Management Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Staff Management</small>
                </li>

                <!-- Branch Staff -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-manager.settings.staff') ? 'active' : '' }}"
                       href="{{ route('branch-manager.settings.staff') }}">
                        <i class="fas fa-user-tie me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Branch Staff</span>
                    </a>
                </li>

                <!-- Performance Section -->
                <li class="nav-section mt-2 mb-1 px-3">
                    <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Performance</small>
                </li>

                <!-- Branch Reports -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-manager.reports.*') ? 'active' : '' }}"
                       href="{{ route('branch-manager.reports.daily') }}">
                        <i class="fas fa-chart-line me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Branch Reports</span>
                    </a>
                </li>

                <!-- Members -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-manager.members.*') ? 'active' : '' }}"
                       href="{{ route('branch-manager.members.index') }}">
                        <i class="fas fa-users me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Members</span>
                    </a>
                </li>

                <!-- Loan Approval -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-manager.loans.*') ? 'active' : '' }}"
                       href="{{ route('branch-manager.loans.pending') }}">
                        <i class="fas fa-check-circle me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Loan Approvals</span>
                        @php
                            $branchPendingLoansCount = \App\Models\Loan::where('status', 'submitted')
                                ->where('branch_id', auth()->user()->branch_id)
                                ->count();
                        @endphp
                        @if($branchPendingLoansCount > 0)
                            <span class="sidebar-badge bg-warning">{{ $branchPendingLoansCount }}</span>
                        @endif
                    </a>
                </li>

                <!-- Transactions -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-manager.transactions.*') ? 'active' : '' }}"
                       href="{{ route('branch-manager.transactions.index') }}">
                        <i class="fas fa-exchange-alt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Transactions</span>
                    </a>
                </li>

                <!-- Meetings -->
                <li class="nav-item">
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('branch-manager.meetings.*') ? 'active' : '' }}"
                       href="{{ route('branch-manager.meetings.index') }}">
                        <i class="fas fa-calendar-alt me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">Meetings</span>
                    </a>
                </li>
            @endif

            <!-- ========== COMMON MENU ITEMS (ALL ROLES) ========== -->
            <!-- Account Section -->
            <li class="nav-section mt-2 mb-1 px-3">
                <small class="text-uppercase text-white-50 fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Account</small>
            </li>

            <!-- Profile -->
            <li class="nav-item">
                @if(auth()->user()->role == 'member')
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('member.profile.*') ? 'active' : '' }}"
                       href="{{ route('member.profile.index') }}">
                        <i class="fas fa-user-circle me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">My Profile</span>
                    </a>
                @else
                    <a class="nav-link py-2 px-3 {{ request()->routeIs('profile.index') ? 'active' : '' }}"
                       href="{{ route('profile.index') }}">
                        <i class="fas fa-user-circle me-2" style="width: 18px; font-size: 13px;"></i>
                        <span style="font-size: 13px;">My Profile</span>
                    </a>
                @endif
            </li>

            <!-- Settings -->
            <li class="nav-item">
                <a class="nav-link py-2 px-3 {{ request()->routeIs('settings.*') ? 'active' : '' }}"
                   href="{{ route('settings.general') }}">
                    <i class="fas fa-cog me-2" style="width: 18px; font-size: 13px;"></i>
                    <span style="font-size: 13px;">Settings</span>
                </a>
            </li>

            <!-- Help -->
            <li class="nav-item">
                <a class="nav-link py-2 px-3" href="#">
                    <i class="fas fa-question-circle me-2" style="width: 18px; font-size: 13px;"></i>
                    <span style="font-size: 13px;">Help Center</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer mt-auto p-2 border-top border-white-10">
        <form method="POST" action="{{ route('logout') }}" class="w-100">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center py-1"
                    style="font-size: 12px; border-color: rgba(255, 255, 255, 0.2);">
                <i class="fas fa-sign-out-alt me-2" style="font-size: 11px;"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</nav>

<style>
    /* Sidebar Variables */
    :root {
        --sidebar-width: 280px;
        --sidebar-bg: linear-gradient(180deg, #146c43 0%, #0d5030 100%);
        --sidebar-border: rgba(255, 255, 255, 0.1);
        --sidebar-text: rgba(255, 255, 255, 0.9);
        --sidebar-hover: rgba(255, 255, 255, 0.12);
        --sidebar-active: rgba(255, 255, 255, 0.18);
        --sidebar-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        --sidebar-z-index: 1050;
        --overlay-z-index: 1040;
    }

    /* Sidebar Container */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: var(--sidebar-width);
        height: 100vh;
        background: var(--sidebar-bg);
        box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
        z-index: var(--sidebar-z-index);
        transform: translateX(-100%);
        transition: var(--sidebar-transition);
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .sidebar.show {
        transform: translateX(0);
        box-shadow: 2px 0 20px rgba(0, 0, 0, 0.15);
    }

    /* Desktop sidebar */
    @media (min-width: 992px) {
        .sidebar {
            transform: translateX(0);
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.08);
        }
    }

    /* Mobile sidebar overlay */
    .overlay.active {
        display: block;
        z-index: var(--overlay-z-index);
    }

    /* Sidebar Header */
    .sidebar-header {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-bottom: 1px solid var(--sidebar-border) !important;
        padding: 0.5rem 0.75rem !important;
        flex-shrink: 0;
    }

    .avatar {
        background: rgba(255, 255, 255, 0.9) !important;
        color: #146c43 !important;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        transition: var(--sidebar-transition);
    }

    .avatar:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    /* Navigation Menu */
    .sidebar-menu {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        min-height: 0;
    }

    .sidebar-menu::-webkit-scrollbar {
        width: 0;
        background: transparent;
    }

    .sidebar-menu {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .nav-section {
        opacity: 0.7;
        transition: var(--sidebar-transition);
        margin-top: 0.5rem;
    }

    .nav-section:hover {
        opacity: 1;
    }

    /* Navigation Links */
    .nav-item {
        margin: 0.125rem 0.5rem;
    }

    .nav-link {
        color: var(--sidebar-text);
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        transition: var(--sidebar-transition);
        display: flex;
        align-items: center;
        text-decoration: none;
        position: relative;
        border: 1px solid transparent;
        width: 100%;
    }

    .nav-link:hover {
        background: var(--sidebar-hover);
        color: white;
        border-color: rgba(255, 255, 255, 0.15);
        transform: translateX(4px);
        padding-left: 0.75rem;
    }

    .nav-link.active {
        background: var(--sidebar-active);
        color: white;
        font-weight: 600;
        border-left: 3px solid #ffd700;
        border-color: rgba(255, 255, 255, 0.2);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        padding-left: 0.75rem;
    }

    .nav-link.active:hover {
        transform: none;
        background: var(--sidebar-active);
    }

    .nav-link i {
        text-align: center;
        opacity: 0.8;
        transition: var(--sidebar-transition);
        min-width: 18px;
    }

    .nav-link:hover i,
    .nav-link.active i {
        opacity: 1;
        transform: scale(1.1);
    }

    /* Sidebar Badge */
    .sidebar-badge {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 10px;
        min-width: 18px;
        text-align: center;
        font-weight: 600;
    }

    /* Sidebar Footer */
    .sidebar-footer {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        border-top: 1px solid var(--sidebar-border) !important;
        flex-shrink: 0;
        padding: 0.5rem !important;
    }

    .btn-outline-light {
        border-color: rgba(255, 255, 255, 0.25);
        color: rgba(255, 255, 255, 0.8);
        transition: var(--sidebar-transition);
    }

    .btn-outline-light:hover {
        background-color: rgba(255, 255, 255, 0.1);
        border-color: white;
        color: white;
        transform: translateY(-1px);
    }

    /* Main sidebar scrollbar */
    .sidebar::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 2px;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 2px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    /* Text Colors */
    .text-white-50 {
        color: rgba(255, 255, 255, 0.5) !important;
    }

    .border-white-10 {
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    /* Ensure links have uniform background width */
    .nav-link span {
        flex: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-right: 24px; /* Space for badge */
    }

    /* Fix for mobile sidebar positioning */
    @media (max-width: 991.98px) {
        .sidebar {
            width: 280px;
            z-index: 1060;
        }

        .overlay.active {
            z-index: 1059;
        }
    }
</style>
