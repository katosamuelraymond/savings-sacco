<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meetings - Capital Investment Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Add the same styles as loans blade */
        body { overflow-x: hidden; }
        .sidebar { min-height: 100vh; background: linear-gradient(180deg, #198754 0%, #146c43 100%); transition: all 0.3s ease; position: fixed; top: 0; left: -280px; z-index: 1050; width: 280px; }
        .sidebar.active { left: 0; }
        .main-content { width: 100%; min-height: 100vh; background: #f8f9fa; transition: all 0.3s ease; }
        @media (min-width: 768px) { .sidebar { left: 0; position: fixed; } .main-content { margin-left: 280px; width: calc(100% - 280px); } }
        .sidebar .nav-link { color: #fff; padding: 12px 20px; margin: 5px 10px; border-radius: 8px; transition: all 0.3s; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.15); transform: translateX(5px); }
        .sidebar .nav-link.active { background: rgba(255,255,255,0.2); font-weight: 600; }
        .sidebar .nav-link i { width: 25px; text-align: center; }
        .overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1040; }
        .overlay.active { display: block; }
        .navbar { z-index: 1030; min-height: 60px; }
        .navbar-nav .dropdown-menu { position: absolute; margin-top: 0.5rem; }
        @media (max-width: 767.98px) { .main-content { margin-left: 0 !important; width: 100% !important; } }
        .meeting-card { border: none; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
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
                    <a class="nav-link" href="{{ route('transactions') }}">
                        <i class="fas fa-history"></i> Transactions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('meetings') }}">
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
                    <i class="fas fa-calendar-alt me-2"></i>Meetings & Attendance
                </h1>
                @if(auth()->user()->isAdmin())
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#scheduleMeetingModal">
                    <i class="fas fa-plus me-1"></i> Schedule Meeting
                </button>
                @endif
            </div>

            <!-- Meeting Statistics -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card meeting-card border-left-primary">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Meetings
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMeetings }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card meeting-card border-left-success">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Meetings Attended
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $meetingsAttended }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-check fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card meeting-card border-left-info">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Attendance Rate
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($attendanceRate, 1) }}%</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-chart-line fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card meeting-card border-left-warning">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Upcoming Meetings
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $upcomingMeetings->count() }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Meetings -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card meeting-card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fas fa-clock me-2"></i>Upcoming Meetings
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($upcomingMeetings->count() > 0)
                                <div class="row">
                                    @foreach($upcomingMeetings as $meeting)
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div class="card h-100 border-warning">
                                            <div class="card-header bg-warning text-dark">
                                                <h6 class="mb-0">{{ $meeting->title }}</h6>
                                                <small class="text-muted">{{ $meeting->type }}</small>
                                            </div>
                                            <div class="card-body">
                                                <p class="card-text"><strong>Agenda:</strong> {{ Str::limit($meeting->agenda, 100) }}</p>
                                                <ul class="list-unstyled">
                                                    <li><i class="fas fa-calendar me-2"></i>{{ $meeting->meeting_date->format('M d, Y - h:i A') }}</li>
                                                    <li><i class="fas fa-map-marker-alt me-2"></i>{{ $meeting->venue }}</li>
                                                </ul>
                                            </div>
                                            <div class="card-footer bg-transparent">
                                                @if($userAttendances->has($meeting->id))
                                                    @php $attendance = $userAttendances[$meeting->id]; @endphp
                                                    @if($attendance->attended)
                                                        <span class="badge bg-success">You attended</span>
                                                    @else
                                                        <span class="badge bg-danger">You will be absent</span>
                                                        @if($attendance->apology_reason)
                                                            <small class="d-block mt-1"><strong>Reason:</strong> {{ $attendance->apology_reason }}</small>
                                                        @endif
                                                    @endif
                                                @else
                                                    <div class="btn-group w-100">
                                                        <form action="{{ route('meetings.attend', $meeting) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="attended" value="1">
                                                            <button type="submit" class="btn btn-success btn-sm">
                                                                <i class="fas fa-check me-1"></i> Attend
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-outline-danger btn-sm" 
                                                                data-bs-toggle="modal" data-bs-target="#apologyModal{{ $meeting->id }}">
                                                            <i class="fas fa-times me-1"></i> Can't Attend
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Apology Modal -->
                                        <div class="modal fade" id="apologyModal{{ $meeting->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title">Submit Apology</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('meetings.attend', $meeting) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="attended" value="0">
                                                        <div class="modal-body">
                                                            <p>You are marking yourself as absent for: <strong>{{ $meeting->title }}</strong></p>
                                                            <div class="mb-3">
                                                                <label for="apology_reason" class="form-label">Reason for absence (optional):</label>
                                                                <textarea class="form-control" id="apology_reason" name="apology_reason" rows="3" placeholder="Please provide a reason for your absence"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-danger">Submit Apology</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No upcoming meetings scheduled.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Past Meetings -->
            <div class="row">
                <div class="col-12">
                    <div class="card meeting-card">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-history me-2"></i>Past Meetings
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($pastMeetings->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Meeting</th>
                                                <th>Date</th>
                                                <th>Venue</th>
                                                <th>Type</th>
                                                <th>Your Attendance</th>
                                                <th>Minutes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($pastMeetings as $meeting)
                                            <tr>
                                                <td><strong>{{ $meeting->title }}</strong></td>
                                                <td>{{ $meeting->meeting_date->format('M d, Y') }}</td>
                                                <td>{{ $meeting->venue }}</td>
                                                <td><span class="badge bg-info text-capitalize">{{ $meeting->type }}</span></td>
                                                <td>
                                                    @if($userAttendances->has($meeting->id))
                                                        @php $attendance = $userAttendances[$meeting->id]; @endphp
                                                        @if($attendance->attended)
                                                            <span class="badge bg-success"><i class="fas fa-check me-1"></i>Attended</span>
                                                        @else
                                                            <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Absent</span>
                                                        @endif
                                                    @else
                                                        <span class="badge bg-warning"><i class="fas fa-question me-1"></i>Not Recorded</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($meeting->minutes)
                                                        <button class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-file-pdf me-1"></i> View
                                                        </button>
                                                    @else
                                                        <span class="text-muted">Not available</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No past meetings found.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Schedule Meeting Modal (Admin Only) -->
    @if(auth()->user()->isAdmin())
    <div class="modal fade" id="scheduleMeetingModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Schedule New Meeting</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('meetings.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Meeting Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="agenda" class="form-label">Agenda</label>
                            <textarea class="form-control" id="agenda" name="agenda" rows="3" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="meeting_date" class="form-label">Meeting Date & Time</label>
                                    <input type="datetime-local" class="form-control" id="meeting_date" name="meeting_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type" class="form-label">Meeting Type</label>
                                    <select class="form-select" id="type" name="type" required>
                                        <option value="regular">Regular Meeting</option>
                                        <option value="special">Special Meeting</option>
                                        <option value="annual">Annual General Meeting</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="venue" class="form-label">Venue</label>
                            <input type="text" class="form-control" id="venue" name="venue" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Schedule Meeting</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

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

            // Set minimum datetime for meeting scheduling
            const meetingDateField = document.getElementById('meeting_date');
            if (meetingDateField) {
                const now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                meetingDateField.min = now.toISOString().slice(0, 16);
            }
        });
    </script>
</body>
</html>