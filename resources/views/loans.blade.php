<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loans - Capital Investment Club</title>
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
        
        .loan-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .loan-card:hover {
            transform: translateY(-2px);
        }
        
        .status-badge {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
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
                    <a class="nav-link active" href="#">
                        <i class="fas fa-hand-holding-usd"></i> Loans
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('transactions') }}">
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
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 text-success">
                    <i class="fas fa-hand-holding-usd me-2"></i>Loan Management
                </h1>
                <div class="btn-group">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#applyLoanModal">
                        <i class="fas fa-plus me-1"></i> Apply for Loan
                    </button>
                </div>
            </div>

            <!-- Loan Statistics -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card loan-card border-left-primary">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Active Loans
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeLoansCount ?? 0 }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card loan-card border-left-success">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Loan Balance
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        UGX {{ number_format($totalLoanBalance ?? 0, 2) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card loan-card border-left-warning">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Pending Applications
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingLoansCount ?? 0 }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-hourglass-half fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card loan-card border-left-info">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Available Limit
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        UGX {{ number_format($availableLimit ?? 0, 2) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-credit-card fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- My Loans -->
                <div class="col-xl-8 col-lg-7 mb-4">
                    <div class="card loan-card">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-list me-2"></i>My Loans
                            </h5>
                            <div class="btn-group">
                                <button class="btn btn-light btn-sm">All</button>
                                <button class="btn btn-outline-light btn-sm">Active</button>
                                <button class="btn btn-outline-light btn-sm">Completed</button>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($userLoans && $userLoans->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Loan #</th>
                                                <th>Amount</th>
                                                <th>Type</th>
                                                <th>Status</th>
                                                <th>Due Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($userLoans as $loan)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $loan->loan_number }}</strong>
                                                        <br><small class="text-muted">{{ $loan->created_at->format('M d, Y') }}</small>
                                                    </td>
                                                    <td class="fw-bold text-success">
                                                        UGX {{ number_format($loan->principal_amount, 2) }}
                                                    </td>
                                                    <td>{{ $loan->loanProduct->name ?? 'Personal Loan' }}</td>
                                                    <td>
                                                        <span class="badge status-badge bg-{{ $loan->status == 'active' ? 'success' : ($loan->status == 'pending' ? 'warning' : 'secondary') }}">
                                                            {{ ucfirst($loan->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($loan->due_date)
                                                            {{ $loan->due_date->format('M d, Y') }}
                                                            @if($loan->due_date < now() && $loan->status == 'active')
                                                                <br><small class="text-danger">Overdue</small>
                                                            @endif
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        @if($loan->status == 'active')
                                                            <button class="btn btn-sm btn-outline-success">
                                                                <i class="fas fa-money-bill"></i>
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-hand-holding-usd fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">You don't have any loans yet.</p>
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#applyLoanModal">
                                        <i class="fas fa-plus me-1"></i> Apply for Your First Loan
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Loan Products -->
                <div class="col-xl-4 col-lg-5 mb-4">
                    <div class="card loan-card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-percentage me-2"></i>Available Loan Products
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($loanProducts && $loanProducts->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($loanProducts as $product)
                                        <div class="list-group-item">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1">{{ $product->name }}</h6>
                                                <span class="badge bg-success">{{ $product->interest_rate }}%</span>
                                            </div>
                                            <p class="mb-1 small text-muted">{{ $product->description }}</p>
                                            <small class="text-muted">
                                                Amount: UGX {{ number_format($product->minimum_amount, 0) }} - {{ number_format($product->maximum_amount, 0) }}
                                                <br>Term: {{ $product->minimum_tenure }} - {{ $product->maximum_tenure }} months
                                            </small>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <i class="fas fa-exclamation-circle fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">No loan products available</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Repayment -->
                    <div class="card loan-card mt-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-money-bill-wave me-2"></i>Quick Repayment
                            </h5>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Select Loan</label>
                                    <select class="form-select" required>
                                        <option value="">Choose loan...</option>
                                        @if($userLoans)
                                            @foreach($userLoans->where('status', 'active') as $loan)
                                                <option value="{{ $loan->id }}">
                                                    {{ $loan->loan_number }} - UGX {{ number_format($loan->principal_amount, 0) }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Amount (UGX)</label>
                                    <input type="number" class="form-control" placeholder="Enter amount" min="1000" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Payment Method</label>
                                    <select class="form-select" required>
                                        <option value="cash">Cash</option>
                                        <option value="bank_transfer">Bank Transfer</option>
                                        <option value="mobile_money">Mobile Money</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-paper-plane me-1"></i> Make Payment
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Apply Loan Modal -->
    <div class="modal fade" id="applyLoanModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-hand-holding-usd me-2"></i>Apply for Loan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Loan Product</label>
                                <select class="form-select" required>
                                    <option value="">Choose loan type...</option>
                                    @if($loanProducts)
                                        @foreach($loanProducts as $product)
                                            <option value="{{ $product->id }}">
                                                {{ $product->name }} ({{ $product->interest_rate }}%)
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Loan Amount (UGX)</label>
                                <input type="number" class="form-control" placeholder="Enter amount" min="10000" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Repayment Period (Months)</label>
                                <select class="form-select" required>
                                    <option value="">Select period...</option>
                                    <option value="3">3 Months</option>
                                    <option value="6">6 Months</option>
                                    <option value="12">12 Months</option>
                                    <option value="24">24 Months</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Purpose of Loan</label>
                                <input type="text" class="form-control" placeholder="e.g., Business expansion" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Additional Information</label>
                            <textarea class="form-control" rows="3" placeholder="Any additional details..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success">Submit Application</button>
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