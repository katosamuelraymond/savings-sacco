<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Capital Investment Club</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <!-- Navbar -->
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
          <a class="nav-link active" href="contribution">contributions</a>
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

  <!-- Hero Section -->
  <section class="bg-light text-center py-5">
    <div class="container">
      <h1 class="display-5 fw-bold">Empowering Members Through Digital Finance</h1>
      <p class="lead">Track contributions, manage loans, and coordinate meetings — all in one secure platform.</p>
      <a href="memberreg.php" class="btn btn-success btn-lg mt-3">Get Started</a> 
    </div>
  </section>

  <!-- Features -->
  <section class="py-5">
    <div class="container">
      <div class="row text-center">
        <div class="col-md-4">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Contributions</h5>
              <p class="card-text">View and track your monthly savings with full transparency.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 mt-4 mt-md-0">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Loans</h5>
              <p class="card-text">Apply for internal loans and monitor repayment status easily.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 mt-4 mt-md-0">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Meetings</h5>
              <p class="card-text">Stay updated on upcoming meetings and access archived minutes.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="container mt-5">
  <h4 class="text-center mb-4">Meet Our Executive Team</h4>
  <div class="row row-cols-1 row-cols-md-3 g-4">

    <!-- Team Member Card -->
    <div class="col">
      <div class="card h-100 text-center shadow-sm">
        <img src="uploads/team_chairperson.jpg" class="card-img-top" alt="Chairperson">
        <div class="card-body">
          <h5 class="card-title">Jane Namutebi</h5>
          <p class="card-text">Chairperson</p>
          <p class="text-muted">Oversees club governance and strategic direction.</p>
        </div>
      </div>
    </div>

    <div class="col">
      <div class="card h-100 text-center shadow-sm">
        <img src="uploads/team_treasurer.jpg" class="card-img-top" alt="Treasurer">
        <div class="card-body">
          <h5 class="card-title">David Kato</h5>
          <p class="card-text">Treasurer</p>
          <p class="text-muted">Manages contributions, loans, and financial reporting.</p>
        </div>
      </div>
    </div>

    <div class="col">
      <div class="card h-100 text-center shadow-sm">
        <img src="uploads/team_secretary.jpg" class="card-img-top" alt="Secretary">
        <div class="card-body">
          <h5 class="card-title">Sarah Nansubuga</h5>
          <p class="card-text">Secretary</p>
          <p class="text-muted">Coordinates meetings and maintains member records.</p>
        </div>
      </div>
    </div>

  </div>
</div>

<div class="container mt-5">
  <h4 class="text-center mb-4">Frequently Asked Questions</h4>
  <div class="accordion" id="faqAccordion">
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq1">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
          Who can join the club?
        </button>
      </h2>
      <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
        <div class="accordion-body">Any resident of Kampala with a commitment to monthly contributions and ethical investment practices.</div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="faq2">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
          How are loans approved?
        </button>
      </h2>
      <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">Loan applications are reviewed by the executive committee and approved based on contribution history and purpose.</div>
      </div>
    </div>
  </div>
</div>

 <!-- <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <h2 class="mb-4 text-center">Contact Us</h2>
        <form action="send_message.php" method="POST">
          <div class="mb-3">
            <label for="name" class="form-label">Your Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Your Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Your Message</label>
            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
          </div>
          <button type="submit" class="btn btn-success w-100">Send Message</button>
        </form>
        <div class="mt-4 text-center text-muted">
          <p>Email: info@capitalclub.org<br>Phone: +256 700 123456<br>Location:Kampala</p>
        </div>
      </div>
    </div>
  </div> -->

   <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-8 text-center">
        <h2 class="mb-4">About Capital Investment Club</h2>
        <p class="lead">We are a member-driven investment club based in Kampala, committed to financial empowerment, transparency, and community growth.</p>
        <p>Our digital operations support system helps members track contributions, apply for loans, and stay informed about club meetings and decisions. Built with integrity and innovation, our platform reflects the values we uphold.</p>
        <p><strong>Founded:</strong> 2024<br><strong>Members:</strong> 50+ active participants<br><strong>Mission:</strong> To foster responsible investment and inclusive financial growth.</p>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-success text-white text-center py-3">
    <div class="container">
      <p class="mb-0">&copy; 2025 Capital Investment Club. All rights reserved.</p>
    </div>
  </footer>

 
</body>
</html>