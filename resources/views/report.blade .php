<!DOCTYPE php>
<php lang="en">
<head>
  <meta charset="UTF-8">
  <title>Generate Reports - Capital Investment Club</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
     <nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top shadow-sm">
  <div class="container">
    <!-- Logo and Brand -->
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="assets/images/logo.png" alt="Club Logo" width="30" height="30" class="me-2">
      Capital Investment Club
    </a>

    <!-- Toggler for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu Items -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <!-- Standard Links -->
        <li class="nav-item">
          <a class="nav-link active" href="index">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="memberreg">Registration</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="contribution">cont</a>
        </li>

        <!-- Dropdown Menu -->
        <li class="nav-item dropdown active">
  <a class="nav-link dropdown-toggle active" href="#" id="memberMenu" role="button" data-bs-toggle="dropdown">
    Member Area
  </a>
  <ul class="dropdown-menu dropdown-menu-end">
    <li><a class="dropdown-item" href="login">Login</a></li>
    <li><a class="dropdown-item" href="memberreg">Register</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item active" href="dashboard">Dashboard</a></li>
  </ul>
</li>
        <!-- Conditional Logout Button (PHP example) -->
        <?php if (isset($_SESSION['member_id'])): ?>
          <li class="nav-item">
            <a class="nav-link text-warning" href="logout">Logout</a>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-header bg-success text-white">
            <h4 class="mb-0">Generate Financial Reports</h4>
          </div>
          <div class="card-body">
            <form action="generate_report.php" method="POST">
              
              <!-- Report Type -->
              <div class="mb-3">
                <label for="report_type" class="form-label">Select Report Type</label>
                <select class="form-select" id="report_type" name="report_type" required>
                  <option value="">-- Choose --</option>
                  <option value="contributions">Contributions</option>
                  <option value="loans">Loans</option>
                  <option value="members">Membership</option>
                </select>
              </div>

              <!-- Date Range -->
              <div class="mb-3">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" required>
              </div>
              <div class="mb-3">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" required>
              </div>

              <!-- Format -->
              <div class="mb-3">
                <label for="format" class="form-label">Select File Format</label>
                <select class="form-select" id="format" name="format" required>
                  <option value="pdf">PDF</option>
                  <option value="excel">Excel</option>
                </select>
              </div>

              <!-- Submit -->
              <button type="submit" class="btn btn-success w-100">Generate Report</button>
            </form>
          </div>
          <div class="card-footer text-muted text-center">
            <small>Reports are generated based on approved transactions and member records.</small>
          </div>
        </div>
      </div>
    </div>
  </div>

   <footer class="bg-success text-white text-center py-3">
    <div class="container">
      <p class="mb-0">&copy; 2025 Capital Investment Club. All rights reserved.</p>
    </div>
  </footer>
</body>
</php>