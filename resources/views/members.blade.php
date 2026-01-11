<!DOCTYPE php>
<php lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Members - Capital Investment Club</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .member-card img {
      object-fit: cover;
      height: 120px;
      width: 120px;
    }
  </style>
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
            <a class="nav-link text-warning" href="logout.php">Logout</a>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
  <div class="container mt-4">
    <h3 class="text-center mb-4">Capital Investment Club Members</h3>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">

      <!-- Repeat this card block for each member -->
      <?php for ($i = 1; $i <= 50; $i++): ?>
      <div class="col">
        <div class="card member-card shadow-sm h-100 text-center">
          <div class="card-body">
            <img src="uploads/default_profile.png" alt="Profile" class="rounded-circle mb-3">
            <h5 class="card-title">Member <?= $i ?></h5>
            <p class="card-text mb-1">Email: member<?= $i ?>@example.com</p>
            <p class="card-text mb-1">Phone: +256 700 <?= str_pad($i, 4, '0', STR_PAD_LEFT) ?></p>
            <p class="card-text text-muted">Joined: 2025-01-<?= str_pad($i % 30 + 1, 2, '0', STR_PAD_LEFT) ?></p>
          </div>
        </div>
      </div>
      <?php endfor; ?>

    </div>
  </div>

   <footer class="bg-success text-white text-center py-3">
    <div class="container">
      <p class="mb-0">&copy; 2025 Capital Investment Club. All rights reserved.</p>
    </div>
  </footer>
  
</body>
</php>