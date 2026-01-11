<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Capital Investment Club</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
      <img src="{{ asset('assets/images/logo.png') }}" alt="Club Logo" width="30" height="30" class="me-2">
      Capital Investment Club
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="{{ url('/') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="{{ route('register') }}">Registration</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="{{ url('/contribution') }}">Contribution</a>
        </li>

        <li class="nav-item dropdown active">
          <a class="nav-link dropdown-toggle active" href="#" id="memberMenu" role="button" data-bs-toggle="dropdown">
            Member Area
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            @auth
              <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger">Logout</button>
                </form>
              </li>
            @else
              <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
              <li><a class="dropdown-item" href="{{ route('register') }}">Register</a></li>
            @endauth
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
          <h4 class="mb-0">Member Registration</h4>
        </div>
        <div class="card-body">
          
          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              {{ session('error') }}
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

          <form action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <h5 class="text-success mb-3">Personal Information</h5>
            
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="name" class="form-label">Full Name *</label>
                  <input type="text" class="form-control @error('name') is-invalid @enderror" 
                         id="name" name="name" value="{{ old('name') }}" required>
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="gender" class="form-label">Gender *</label>
                  <select class="form-select @error('gender') is-invalid @enderror" 
                          id="gender" name="gender" required>
                    <option value="">-- Select Gender --</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                  </select>
                  @error('gender')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="dob" class="form-label">Date of Birth *</label>
                  <input type="date" class="form-control @error('dob') is-invalid @enderror" 
                         id="dob" name="dob" value="{{ old('dob') }}" required>
                  @error('dob')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="phone" class="form-label">Phone Number *</label>
                  <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                         id="phone" name="phone" value="{{ old('phone') }}" required>
                  @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="mb-3">
              <label for="address" class="form-label">Residential Address *</label>
              <textarea class="form-control @error('address') is-invalid @enderror" 
                        id="address" name="address" rows="2" required>{{ old('address') }}</textarea>
              @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email Address *</label>
              <input type="email" class="form-control @error('email') is-invalid @enderror" 
                     id="email" name="email" value="{{ old('email') }}" required>
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <hr class="my-4">
            <h5 class="text-success mb-3">Employment Information</h5>

            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="job_type" class="form-label">Type of Job / Occupation *</label>
                  <input type="text" class="form-control @error('job_type') is-invalid @enderror" 
                         id="job_type" name="job_type" value="{{ old('job_type') }}" 
                         placeholder="e.g., Accountant, Farmer, Teacher" required>
                  @error('job_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="employment_status" class="form-label">Employment Status *</label>
                  <select class="form-select @error('employment_status') is-invalid @enderror" 
                          id="employment_status" name="employment_status" required>
                    <option value="">-- Select Status --</option>
                    <option value="Employed" {{ old('employment_status') == 'Employed' ? 'selected' : '' }}>Employed</option>
                    <option value="Self-employed" {{ old('employment_status') == 'Self-employed' ? 'selected' : '' }}>Self-employed</option>
                    <option value="Student" {{ old('employment_status') == 'Student' ? 'selected' : '' }}>Student</option>
                    <option value="Unemployed" {{ old('employment_status') == 'Unemployed' ? 'selected' : '' }}>Unemployed</option>
                    <option value="Retired" {{ old('employment_status') == 'Retired' ? 'selected' : '' }}>Retired</option>
                  </select>
                  @error('employment_status')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <hr class="my-4">
            <h5 class="text-success mb-3">Next of Kin Information</h5>

            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="next_of_kin_name" class="form-label">Next of Kin Full Name *</label>
                  <input type="text" class="form-control @error('next_of_kin_name') is-invalid @enderror" 
                         id="next_of_kin_name" name="next_of_kin_name" value="{{ old('next_of_kin_name') }}" required>
                  @error('next_of_kin_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="next_of_kin_relationship" class="form-label">Relationship *</label>
                  <select class="form-select @error('next_of_kin_relationship') is-invalid @enderror" 
                          id="next_of_kin_relationship" name="next_of_kin_relationship" required>
                    <option value="">-- Select Relationship --</option>
                    <option value="Spouse" {{ old('next_of_kin_relationship') == 'Spouse' ? 'selected' : '' }}>Spouse</option>
                    <option value="Parent" {{ old('next_of_kin_relationship') == 'Parent' ? 'selected' : '' }}>Parent</option>
                    <option value="Sibling" {{ old('next_of_kin_relationship') == 'Sibling' ? 'selected' : '' }}>Sibling</option>
                    <option value="Child" {{ old('next_of_kin_relationship') == 'Child' ? 'selected' : '' }}>Child</option>
                    <option value="Relative" {{ old('next_of_kin_relationship') == 'Relative' ? 'selected' : '' }}>Relative</option>
                    <option value="Friend" {{ old('next_of_kin_relationship') == 'Friend' ? 'selected' : '' }}>Friend</option>
                  </select>
                  @error('next_of_kin_relationship')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="mb-3">
              <label for="next_of_kin_contact" class="form-label">Next of Kin Phone Number *</label>
              <input type="tel" class="form-control @error('next_of_kin_contact') is-invalid @enderror" 
                     id="next_of_kin_contact" name="next_of_kin_contact" value="{{ old('next_of_kin_contact') }}" required>
              @error('next_of_kin_contact')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="next_of_kin_address" class="form-label">Next of Kin Address</label>
              <textarea class="form-control @error('next_of_kin_address') is-invalid @enderror" 
                        id="next_of_kin_address" name="next_of_kin_address" rows="2">{{ old('next_of_kin_address') }}</textarea>
              @error('next_of_kin_address')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <hr class="my-4">
            <h5 class="text-success mb-3">Document Upload & Security</h5>

            <div class="mb-3">
              <label for="national_id" class="form-label">Attach National ID (PDF or Image) *</label>
              <input type="file" class="form-control @error('national_id') is-invalid @enderror" 
                     id="national_id" name="national_id" accept=".pdf,image/*" required>
              @error('national_id')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
              <div class="form-text">Max file size: 2MB. Accepted formats: PDF, JPG, JPEG, PNG</div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="password" class="form-label">Create Password *</label>
                  <input type="password" class="form-control @error('password') is-invalid @enderror" 
                         id="password" name="password" required>
                  @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label for="confirm_password" class="form-label">Confirm Password *</label>
                  <input type="password" class="form-control @error('confirm_password') is-invalid @enderror" 
                         id="confirm_password" name="password_confirmation" required>
                </div>
              </div>
            </div>

            <div class="mb-3">
              <div class="form-check">
                <input class="form-check-input @error('agree_terms') is-invalid @enderror" 
                       type="checkbox" id="agree_terms" name="agree_terms" value="1" {{ old('agree_terms') ? 'checked' : '' }}>
                <label class="form-check-label" for="agree_terms">
                  I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a> *
                </label>
                @error('agree_terms')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <button type="submit" class="btn btn-success w-100 btn-lg">Register</button>
          </form>
        </div>
        <div class="card-footer text-center">
          <small>Already registered? <a href="{{ route('login') }}">Login here</a></small>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Terms and Conditions Modal -->
<div class="modal fade" id="termsModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Terms and Conditions</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <h6>Capital Investment Club Membership Agreement</h6>
        <p>By registering as a member, you agree to:</p>
        <ul>
          <li>Make regular contributions as per club rules</li>
          <li>Attend meetings regularly</li>
          <li>Maintain accurate personal information</li>
          <li>Abide by the club's constitution and bylaws</li>
          <li>Respect confidentiality of member information</li>
          <li>Participate in club activities and decisions</li>
        </ul>
        <p><strong>Financial Responsibilities:</strong></p>
        <ul>
          <li>Minimum monthly contribution: UGX 50,000</li>
          <li>Loan repayment within agreed timelines</li>
          <li>Timely payment of all club dues</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<footer class="bg-success text-white text-center py-3 mt-5">
  <div class="container">
    <p class="mb-0">&copy; 2025 Capital Investment Club. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>