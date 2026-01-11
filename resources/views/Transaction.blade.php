<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - Capital Investment Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            overflow-x: hidden;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #198754 0%, #146c43 100%);
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            left: -280px;
            z-index: 1050;
            width: 280px;
        }
        
        .sidebar.active {
            left: 0;
        }
        
        .main-content {
            width: 100%;
            min-height: 100vh;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }
        
        @media (min-width: 768px) {
            .sidebar {
                left: 0;
                position: fixed;
            }
            .main-content {
                margin-left: 280px;
                width: calc(100% - 280px);
            }
        }
        
        .sidebar .nav-link {
            color: #fff;
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.15);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            font-weight: 600;
        }
        
        .sidebar .nav-link i {
            width: 25px;
            text-align: center;
        }
        
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1040;
        }
        
        .overlay.active {
            display: block;
        }
        
        .navbar {
            z-index: 1030;
            min-height: 60px;
        }
        
        .navbar-nav .dropdown-menu {
            position: absolute;
            margin-top: 0.5rem;
        }
        
        @media (max-width: 767.98px) {
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
            }
        }
        
        .transaction-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .transaction-item {
            border-left: 4px solid #198754;
            transition: all 0.3s;
        }
        
        .transaction-item.withdrawal {
            border-left-color: #dc3545;
        }
        
        .transaction-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }
    </style>
</head>
<body>
    <!-- Overlay for mobile -->
    <div class="overlay" id="overlay"></div>

    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
        <div class="container-fluid">
            <!-- Mobile menu button -->
            <button class="btn btn-success d-md-none border-0" type="button" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <a class="navbar-brand d-flex align-items-center me-auto" href="{{ route('dashboard') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Club Logo" width="35" height="35" class="me-2">
                <span class="d-none d-sm-inline">Capital Investment Club</span>
            </a>
            
            <!-- User dropdown -->
            <div class="navbar-nav">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white py-2 px-3" href="#" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false" style="white-space: nowrap;">
                        <i class="fas fa-user-circle me-1"></i>
                        <span class="d-none d-sm-inline">{{ auth()->user()->first_name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a></li>
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-user me-2"></i>Profile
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

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="position-sticky pt-3">
            <div class="text-center mb-4 mt-3">
                <div class="text-white">
                    <h6 class="mb-1">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</h6>
                    <small class="text-light">{{ auth()->user()->member_number }}</small>
                    <div class="mt-2">
                        <span class="badge bg-light text-success">Active Member</span>
                    </div>
                </div>
            </div>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contribution') }}">
                        <i class="fas fa-piggy-bank"></i> Contributions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('loans') }}">
                        <i class="fas fa-hand-holding-usd"></i> Loans
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('transactions') }}">
                        <i class="fas fa-history"></i> Transactions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('meetings') }}">
                        <i class="fas fa-calendar-alt"></i> Meetings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-file-invoice-dollar"></i> Reports
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-user-cog"></i> Profile
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link text-warning" href="#">
                        <i class="fas fa-question-circle"></i> Help & Support
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 text-success">
                    <i class="fas fa-history me-2"></i>Transaction History
                </h1>
                <div class="btn-group">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#filterModal">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <button type="button" class="btn btn-outline-success">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
                </div>
            </div>

            <!-- Transaction Statistics -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card transaction-card border-left-primary">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Deposits
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        UGX {{ number_format($totalDeposits ?? 0, 2) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-arrow-down fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card transaction-card border-left-danger">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Total Withdrawals
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        UGX {{ number_format($totalWithdrawals ?? 0, 2) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-arrow-up fa-2x text-danger"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card transaction-card border-left-success">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Net Balance
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        UGX {{ number_format(($totalDeposits ?? 0) - ($totalWithdrawals ?? 0), 2) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-balance-scale fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card transaction-card border-left-info">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        This Month
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        UGX {{ number_format($monthlyTotal ?? 0, 2) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-alt fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Transaction List -->
                <div class="col-12">
                    <div class="card transaction-card">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-list me-2"></i>All Transactions
                            </h5>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm w-auto">
                                    <option>All Types</option>
                                    <option>Deposits</option>
                                    <option>Withdrawals</option>
                                    <option>Loan Payments</option>
                                </select>
                                <input type="month" class="form-control form-control-sm w-auto" value="{{ date('Y-m') }}">
                            </div>
                        </div>
                        <div class="card-body p-0">
                            @if($transactions && $transactions->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($transactions as $transaction)
                                        <div class="list-group-item transaction-item {{ $transaction->transaction_type == 'withdrawal' ? 'withdrawal' : '' }}">
                                            <div class="row align-items-center">
                                                <div class="col-md-2">
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-{{ $transaction->transaction_type == 'deposit' ? 'success' : 'danger' }} text-white rounded-circle p-2 me-3">
                                                            <i class="fas fa-{{ $transaction->transaction_type == 'deposit' ? 'arrow-down' : 'arrow-up' }}"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-0 text-capitalize">{{ $transaction->transaction_type }}</h6>
                                                            <small class="text-muted">{{ $transaction->transaction_date->format('M d, Y') }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <small class="text-muted">Reference</small>
                                                    <div class="fw-bold">{{ $transaction->reference_number }}</div>
                                                </div>
                                                <div class="col-md-3">
                                                    <small class="text-muted">Description</small>
                                                    <div>{{ $transaction->description ?? 'No description' }}</div>
                                                </div>
                                                <div class="col-md-2">
                                                    <small class="text-muted">Method</small>
                                                    <div class="text-capitalize">{{ $transaction->payment_method }}</div>
                                                </div>
                                                <div class="col-md-2 text-end">
                                                    <div class="fw-bold fs-5 text-{{ $transaction->transaction_type == 'deposit' ? 'success' : 'danger' }}">
                                                        {{ $transaction->transaction_type == 'deposit' ? '+' : '-' }}UGX {{ number_format($transaction->amount, 2) }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No transactions found</p>
                                    <p class="text-muted small">Your transaction history will appear here</p>
                                </div>
                            @endif
                        </div>
                        <div class="card-footer">
                            <nav>
                                <ul class="pagination justify-content-center mb-0">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#">Previous</a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-filter me-2"></i>Filter Transactions
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Transaction Type</label>
                                <select class="form-select">
                                    <option value="">All Types</option>
                                    <option value="deposit">Deposits</option>
                                    <option value="withdrawal">Withdrawals</option>
                                    <option value="loan_payment">Loan Payments</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Payment Method</label>
                                <select class="form-select">
                                    <option value="">All Methods</option>
                                    <option value="cash">Cash</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="mobile_money">Mobile Money</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">From Date</label>
                                <input type="date" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">To Date</label>
                                <input type="date" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount Range</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="number" class="form-control" placeholder="Min amount">
                                </div>
                                <div class="col-md-6">
                                    <input type="number" class="form-control" placeholder="Max amount">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success">Apply Filters</button>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-success text-white text-center py-3">
        <div class="container-fluid">
            <p class="mb-0">&copy; 2025 Capital Investment Club. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const overlay = document.getElementById('overlay');

            // Toggle sidebar on mobile
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
                document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
            });

            // Close sidebar when clicking overlay
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            });

            // Close sidebar when clicking on a link (mobile)
            const navLinks = document.querySelectorAll('.sidebar .nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 768) {
                        sidebar.classList.remove('active');
                        overlay.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                    
                    // Set active state
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // Auto-close sidebar on window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });
    </script>
</body>
</html>