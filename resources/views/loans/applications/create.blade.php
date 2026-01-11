<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Loan - Capital Investment Club</title>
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
                    <a class="nav-link active" href="{{ route('loan.applications') }}">
                        <i class="fas fa-file-alt"></i> My Applications
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('active.loans') }}">
                        <i class="fas fa-list"></i> Active Loans
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('loan.repayments') }}">
                        <i class="fas fa-money-bill-wave"></i> Repayments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('loan.applications') }}">
                        <i class="fas fa-percentage"></i> Loan Products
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

            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <div class="card loan-card">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0">
                                <i class="fas fa-hand-holding-usd me-2"></i>Apply for Loan
                            </h4>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('loan.applications.store') }}" method="POST">
                                @csrf
                                
                                <!-- Loan Product Selection -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Loan Product *</label>
                                    <select class="form-select form-select-lg @error('loan_product_id') is-invalid @enderror" 
                                            name="loan_product_id" required>
                                        <option value="">-- Choose Loan Product --</option>
                                        @foreach($loanProducts as $product)
                                            <option value="{{ $product->id }}" {{ old('loan_product_id') == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }} - 
                                                UGX {{ number_format($product->minimum_amount, 0) }} to {{ number_format($product->maximum_amount, 0) }} | 
                                                {{ $product->interest_rate }}% | 
                                                {{ $product->minimum_tenure }}-{{ $product->maximum_tenure }} months
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('loan_product_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Loan Amount -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Loan Amount (UGX) *</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light">UGX</span>
                                        <input type="number" class="form-control @error('requested_amount') is-invalid @enderror" 
                                               name="requested_amount" value="{{ old('requested_amount') }}" 
                                               min="10000" step="1000" placeholder="Enter loan amount" required>
                                    </div>
                                    @error('requested_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Minimum amount: UGX 10,000</div>
                                </div>

                                <!-- Repayment Period -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Repayment Period (Months) *</label>
                                    <select class="form-select form-select-lg @error('requested_tenure') is-invalid @enderror" 
                                            name="requested_tenure" required>
                                        <option value="">-- Select Repayment Period --</option>
                                        <option value="3" {{ old('requested_tenure') == 3 ? 'selected' : '' }}>3 Months</option>
                                        <option value="6" {{ old('requested_tenure') == 6 ? 'selected' : '' }}>6 Months</option>
                                        <option value="12" {{ old('requested_tenure') == 12 ? 'selected' : '' }}>12 Months</option>
                                        <option value="24" {{ old('requested_tenure') == 24 ? 'selected' : '' }}>24 Months</option>
                                    </select>
                                    @error('requested_tenure')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Loan Purpose -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Purpose of Loan *</label>
                                    <textarea class="form-control @error('purpose') is-invalid @enderror" 
                                              name="purpose" rows="3" placeholder="Describe what you need the loan for..." required>{{ old('purpose') }}</textarea>
                                    @error('purpose')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Repayment Plan -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Repayment Plan</label>
                                    <textarea class="form-control @error('repayment_plan') is-invalid @enderror" 
                                              name="repayment_plan" rows="2" placeholder="How do you plan to repay the loan?">{{ old('repayment_plan') }}</textarea>
                                    @error('repayment_plan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Guarantors -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Select Guarantors (Optional)</label>
                                    <select class="form-select @error('guarantors') is-invalid @enderror" 
                                            name="guarantors[]" multiple>
                                        @foreach($members as $member)
                                            <option value="{{ $member->id }}" {{ in_array($member->id, old('guarantors', [])) ? 'selected' : '' }}>
                                                {{ $member->first_name }} {{ $member->last_name }} ({{ $member->member_number }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('guarantors')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Hold Ctrl/Cmd to select multiple guarantors</div>
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn btn-success btn-lg py-3">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Application
                                    </button>
                                    <a href="{{ route('loan.applications') }}" class="btn btn-outline-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </form>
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
        });
    </script>
</body>
</html>