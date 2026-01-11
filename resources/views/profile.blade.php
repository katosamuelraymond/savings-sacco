<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard with Sidebar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      overflow-x: hidden;
    }
    .sidebar {
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      width: 240px;
      background-color: #198754;
      color: white;
      padding-top: 60px;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      padding: 12px 20px;
      display: block;
    }
    .sidebar a:hover {
      background-color: #157347;
    }
    .main-content {
      margin-left: 240px;
      padding: 20px;
      .profile-img {
      width: 120px;
      height: 120px;
      object-fit: cover;
    }
  
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h5 class="text-center mb-4">Capital Club</h5>
    <a href="dashboard">🏠 Dashboard</a>
    <a href="contribute">💰 Contributions</a>
    <a href="loans>📄 Loans</a>
    <a href="members">👥 Members</a>
    <a href="meetings">📅 Meetings</a>
    <a href="reports">📊 Reports</a>
    <a href="profile">🧑 Profile</a>
    <a href="logout">🚪 Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h3>Welcome to Your Dashboard</h3>
    <p>This is where you’ll see your contributions, loans, balance, and upcoming meetings.</p>
    <!-- Add your dashboard content here -->
  </div>

  
    
</head>
<body class="bg-light">

  

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-header bg-success text-white text-center">
            <h4 class="mb-0">My Profile</h4>
          </div>
          <div class="card-body text-center">
            <!-- Profile Image -->
            <img src="uploads/profile_photos/member001.jpg" alt="Profile Photo" class="rounded-circle profile-img mb-3">

            <!-- Personal Info -->
            <h5>Sarah Nansubuga</h5>
            <p class="text-muted">Member ID: MB-001</p>

            <table class="table table-bordered mt-3 text-start">
              <tr><th>Email</th><td>sarah@example.com</td></tr>
              <tr><th>Phone</th><td>+256 712 345678</td></tr>
              <tr><th>Gender</th><td>Female</td></tr>
              <tr><th>Date of Birth</th><td>1992-06-15</td></tr>
              <tr><th>Address</th><td>Nakawa, Kampala</td></tr>
              <tr><th>Occupation</th><td>Accountant</td></tr>
              <tr><th>National ID</th><td><a href="uploads/national_ids/member001.pdf" target="_blank">View Document</a></td></tr>
              <tr><th>Join Date</th><td>2025-01-10</td></tr>
            </table>

            <!-- Financial Summary -->
            <div class="row mt-4">
              <div class="col-md-4">
                <div class="card bg-primary text-white">
                  <div class="card-body">
                    <h6>Total Contributions</h6>
                    <p class="fs-5">UGX 1,200,000</p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card bg-danger text-white">
                  <div class="card-body">
                    <h6>Outstanding Loans</h6>
                    <p class="fs-5">UGX 500,000</p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card bg-success text-white">
                  <div class="card-body">
                    <h6>Net Balance</h6>
                    <p class="fs-5">UGX 700,000</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Edit Button -->
            <div class="mt-4">
              <a href="edit_profile.php" class="btn btn-outline-success">Edit Profile</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  
</body>
</html>