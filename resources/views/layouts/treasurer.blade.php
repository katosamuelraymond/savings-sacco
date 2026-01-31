@extends('layouts.app')

@section('content')
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <!-- User Profile -->
        <div class="user-profile">
            <div class="mb-3">
                <div class="avatar-placeholder rounded-circle bg-white text-primary d-inline-flex align-items-center justify-content-center"
                     style="width: 50px; height: 50px; font-size: 1.25rem;">
                    {{ substr(auth()->user()->first_name, 0, 1) }}{{ substr(auth()->user()->last_name, 0, 1) }}
                </div>
            </div>
            <h6 class="text-white mb-1">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</h6>
            <small class="text-light opacity-75">{{ auth()->user()->staff_id ?? auth()->user()->identification }}</small>
            <div class="mt-2">
                <span class="badge bg-light text-warning">Treasurer</span>
            </div>
        </div>

        <!-- Scrollable Navigation -->
        <div class="sidebar-nav-container">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('treasurer.dashboard') ? 'active' : '' }}" href="{{ route('treasurer.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('treasurer.contributions.*') ? 'active' : '' }}" href="{{ route('treasurer.contributions.create') }}">
                        <i class="fas fa-money-bill-wave"></i> Record Contributions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('treasurer.repayments.*') ? 'active' : '' }}" href="{{ route('treasurer.repayments.record') }}">
                        <i class="fas fa-hand-holding-usd"></i> Process Repayments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('treasurer.expenses.*') ? 'active' : '' }}" href="{{ route('treasurer.expenses.index') }}">
                        <i class="fas fa-receipt"></i> Expenses
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('treasurer.reports.*') ? 'active' : '' }}" href="{{ route('treasurer.reports.daily') }}">
                        <i class="fas fa-chart-line"></i> Financial Reports
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-file-invoice-dollar"></i> Generate Statements
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-bell"></i> Notifications
                        <span class="badge bg-danger ms-auto">2</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Bottom Section -->
        <div class="sidebar-bottom">
            <div class="d-grid gap-2">
                <a href="#" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-calculator me-2"></i>Financial Tools
                </a>
                <a href="#" class="btn btn-light btn-sm text-warning">
                    <i class="fas fa-question-circle me-2"></i>Help
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Top Navigation -->
        <nav class="top-nav navbar navbar-expand-lg navbar-dark bg-warning shadow-sm sticky-top">
            <div class="container-fluid">
                <!-- Mobile Menu Toggle -->
                <button class="btn btn-warning d-lg-none border-0" type="button" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>

                <a class="navbar-brand d-flex align-items-center me-auto" href="{{ route('treasurer.dashboard') }}">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Club Logo" width="35" height="35" class="me-2">
                    <span class="d-none d-sm-inline">Treasurer Portal</span>
                </a>

                <!-- User Menu -->
                <div class="navbar-nav">
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white py-2 px-3" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false" style="white-space: nowrap;">
                            <i class="fas fa-user-tie me-1"></i>
                            <span class="d-none d-sm-inline">{{ auth()->user()->first_name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">
                                <i class="fas fa-user me-2"></i>Profile
                            </a></li>
                            <li><a class="dropdown-item" href="#">
                                <i class="fas fa-cog me-2"></i>Settings
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="container-fluid py-4">
            @include('partials.alerts')
            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="bg-white border-top py-3 mt-4">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="text-muted small">
                            <i class="fas fa-shield-alt me-1"></i> Financial Portal ·
                            Today: {{ now()->format('F d, Y') }}
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="text-muted small">
                            &copy; {{ date('Y') }} Capital Investment Club · Treasurer v1.0.0
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </main>

    <style>
        /* Treasurer-specific sidebar styling */
        .sidebar {
            background: linear-gradient(180deg, #ffc107 0%, #e0a800 100%);
        }

        .sidebar .user-profile {
            background: rgba(255, 255, 255, 0.15);
        }

        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.25);
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Top nav for treasurer */
        .top-nav {
            background: linear-gradient(90deg, #ffc107 0%, #e0a800 100%);
