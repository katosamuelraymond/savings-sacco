<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Contribution - Capital Investment Club</title>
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
        
        .contribution-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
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
                    <a class="nav-link active" href="{{ route('contribution') }}">
                        <i class="fas fa-piggy-bank"></i> Contributions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('loans')}}">
                        <i class="fas fa-hand-holding-usd"></i> Loans
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-history"></i> Transaction History
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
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

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 text-success">
                    <i class="fas fa-piggy-bank me-2"></i>Record Contribution
                </h1>
                <div class="btn-group">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-success">
                        <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                    </a>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <div class="card contribution-card">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0">
                                <i class="fas fa-money-bill-wave me-2"></i>Member Contribution Form
                            </h4>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('contribution.submit') }}" method="POST">
                                @csrf
                                
                                <!-- Member Selection -->
                                <div class="mb-4">
                                    <label for="member_id" class="form-label fw-bold">Select Member</label>
                                    <select class="form-select form-select-lg @error('member_id') is-invalid @enderror" 
                                            id="member_id" name="member_id" required>
                                        <option value="">-- Choose Member --</option>
                                        @foreach($members as $member)
                                            <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                                {{ $member->member_number }} - {{ $member->first_name }} {{ $member->last_name }}
                                                (UGX {{ number_format($member->savings_balance, 2) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('member_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Select the member making the contribution</div>
                                </div>

                                <!-- Contribution Amount -->
                                <div class="mb-4">
                                    <label for="amount" class="form-label fw-bold">Contribution Amount (UGX)</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light">UGX</span>
                                        <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                               id="amount" name="amount" value="{{ old('amount') }}" 
                                               min="1000" step="1000" placeholder="Enter amount" required>
                                    </div>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Minimum contribution: UGX 1,000</div>
                                </div>

                                <!-- Contribution Date -->
                                <div class="mb-4">
                                    <label for="date" class="form-label fw-bold">Date of Contribution</label>
                                    <input type="date" class="form-control form-control-lg @error('date') is-invalid @enderror" 
                                           id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                                    @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Payment Method -->
                                <div class="mb-4">
                                    <label for="payment_method" class="form-label fw-bold">Payment Method</label>
                                    <select class="form-select form-select-lg @error('payment_method') is-invalid @enderror" 
                                            id="payment_method" name="payment_method" required>
                                        <option value="">-- Select Payment Method --</option>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="mobile_money" {{ old('payment_method') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div class="mb-4">
                                    <label for="description" class="form-label fw-bold">Description (Optional)</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="3" 
                                              placeholder="Enter any additional notes about this contribution">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg py-3">
                                        <i class="fas fa-save me-2"></i>Save Contribution
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer text-muted text-center">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                Ensure all details are accurate before submission. Contributions cannot be edited after saving.
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Contributions -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card contribution-card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-history me-2"></i>Recent Contributions
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($recentContributions && $recentContributions->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Member</th>
                                                <th>Amount</th>
                                                <th>Date</th>
                                                <th>Method</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($recentContributions as $contribution)
                                                <tr>
                                                    <td>{{ $contribution->user->first_name }} {{ $contribution->user->last_name }}</td>
                                                    <td class="fw-bold text-success">UGX {{ number_format($contribution->amount, 2) }}</td>
                                                    <td>{{ $contribution->transaction_date->format('M d, Y') }}</td>
                                                    <td><span class="badge bg-info text-capitalize">{{ $contribution->payment_method }}</span></td>
                                                    <td><span class="badge bg-success">Completed</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-piggy-bank fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No contributions recorded yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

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

            // Set today's date as default
            const dateField = document.getElementById('date');
            if (!dateField.value) {
                dateField.value = new Date().toISOString().split('T')[0];
            }
        });
    </script>
</body>
</html>