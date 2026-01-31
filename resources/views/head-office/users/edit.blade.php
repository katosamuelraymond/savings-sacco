{{-- resources/views/head-office/users/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit User - ' . $user->full_name)

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.users.index') }}">Users</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.users.show', $user->id) }}">{{ $user->full_name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">Edit User</h1>
                <p class="page-subtitle mb-0">Update user information for {{ $user->full_name }}</p>
                <div class="d-flex align-items-center mt-2">
                    <span class="badge bg-{{ getRoleColor($user->role) }} me-2">
                        <i class="fas fa-{{ getRoleIcon($user->role) }} me-1"></i>
                        {{ $user->role_label }}
                    </span>
                    <span class="badge bg-{{ getStatusColor($user->status) }}">
                        <i class="fas fa-{{ getStatusIcon($user->status) }} me-1"></i>
                        {{ ucfirst($user->status) }}
                    </span>
                    @if($user->member_number)
                    <span class="badge bg-info ms-2">{{ $user->member_number }}</span>
                    @elseif($user->staff_id)
                    <span class="badge bg-primary ms-2">{{ $user->staff_id }}</span>
                    @endif
                </div>
            </div>
            <div>
                <a href="{{ route('head-office.users.show', $user->id) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>
@endif

@if($errors->any())
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Please fix the following errors:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>
@endif

<form action="{{ route('head-office.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
        <!-- Left Column: Basic Information -->
        <div class="col-md-6">
            <!-- Basic Information Card -->
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i>Basic Information
                    </h5>
                </div>
                <div class="card-body-custom">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label">First Name *</label>
                            <input type="text"
                                   class="form-control @error('first_name') is-invalid @enderror"
                                   id="first_name"
                                   name="first_name"
                                   value="{{ old('first_name', $user->first_name) }}"
                                   required>
                            @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name *</label>
                            <input type="text"
                                   class="form-control @error('last_name') is-invalid @enderror"
                                   id="last_name"
                                   name="last_name"
                                   value="{{ old('last_name', $user->last_name) }}"
                                   required>
                            @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="middle_name" class="form-label">Middle Name</label>
                            <input type="text"
                                   class="form-control"
                                   id="middle_name"
                                   name="middle_name"
                                   value="{{ old('middle_name', $user->middle_name) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-select @error('gender') is-invalid @enderror"
                                    id="gender"
                                    name="gender">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                            <input type="date"
                                   class="form-control @error('date_of_birth') is-invalid @enderror"
                                   id="date_of_birth"
                                   name="date_of_birth"
                                   value="{{ old('date_of_birth', $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '') }}">
                            @error('date_of_birth')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="id_type" class="form-label">ID Type</label>
                            <select class="form-select @error('id_type') is-invalid @enderror"
                                    id="id_type"
                                    name="id_type">
                                <option value="">Select ID Type</option>
                                <option value="national_id" {{ old('id_type', $user->id_type) == 'national_id' ? 'selected' : '' }}>National ID</option>
                                <option value="passport" {{ old('id_type', $user->id_type) == 'passport' ? 'selected' : '' }}>Passport</option>
                            </select>
                            @error('id_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="id_number" class="form-label">ID Number</label>
                            <input type="text"
                                   class="form-control @error('id_number') is-invalid @enderror"
                                   id="id_number"
                                   name="id_number"
                                   value="{{ old('id_number', $user->id_number) }}">
                            @error('id_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Information Card -->
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <h5 class="mb-0">
                        <i class="fas fa-key me-2"></i>Account Information
                    </h5>
                </div>
                <div class="card-body-custom">
                    <div class="mb-3">
                        <label for="role" class="form-label">Role *</label>
                        <select class="form-select @error('role') is-invalid @enderror"
                                id="role"
                                name="role"
                                required
                                onchange="toggleBranchField()">
                            <option value="">Select Role</option>
                            <option value="system_admin" {{ old('role', $user->role) == 'system_admin' ? 'selected' : '' }}>System Admin</option>
                            <option value="head_office_admin" {{ old('role', $user->role) == 'head_office_admin' ? 'selected' : '' }}>Head Office Admin</option>
                            <option value="head_office_manager" {{ old('role', $user->role) == 'head_office_manager' ? 'selected' : '' }}>Head Office Manager</option>
                            <option value="branch_manager" {{ old('role', $user->role) == 'branch_manager' ? 'selected' : '' }}>Branch Manager</option>
                            <option value="branch_secretary" {{ old('role', $user->role) == 'branch_secretary' ? 'selected' : '' }}>Branch Secretary</option>
                            <option value="branch_treasurer" {{ old('role', $user->role) == 'branch_treasurer' ? 'selected' : '' }}>Branch Treasurer</option>
                            <option value="mobile_treasurer" {{ old('role', $user->role) == 'mobile_treasurer' ? 'selected' : '' }}>Mobile Treasurer</option>
                            <option value="member" {{ old('role', $user->role) == 'member' ? 'selected' : '' }}>Member</option>
                        </select>
                        @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="branchField" style="display: {{ in_array($user->role, ['branch_manager', 'branch_secretary', 'branch_treasurer', 'mobile_treasurer', 'member']) ? 'block' : 'none' }}">
                        <label for="branch_id" class="form-label">Branch *</label>
                        <select class="form-select @error('branch_id') is-invalid @enderror"
                                id="branch_id"
                                name="branch_id">
                            <option value="">Select Branch</option>
                            @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id', $user->branch_id) == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }} ({{ $branch->branch_code }})
                            </option>
                            @endforeach
                        </select>
                        @error('branch_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="position" class="form-label">Position</label>
                        <input type="text"
                               class="form-control @error('position') is-invalid @enderror"
                               id="position"
                               name="position"
                               value="{{ old('position', $user->position) }}">
                        @error('position')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="employment_date" class="form-label">Employment Date</label>
                        <input type="date"
                               class="form-control @error('employment_date') is-invalid @enderror"
                               id="employment_date"
                               name="employment_date"
                               value="{{ old('employment_date', $user->employment_date ? $user->employment_date->format('Y-m-d') : '') }}">
                        @error('employment_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($user->role == 'member' || old('role') == 'member')
                    <div class="mb-3">
                        <label for="date_joined" class="form-label">Date Joined</label>
                        <input type="date"
                               class="form-control @error('date_joined') is-invalid @enderror"
                               id="date_joined"
                               name="date_joined"
                               value="{{ old('date_joined', $user->date_joined ? $user->date_joined->format('Y-m-d') : '') }}">
                        @error('date_joined')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Contact & Password -->
        <div class="col-md-6">
            <!-- Contact Information Card -->
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <h5 class="mb-0">
                        <i class="fas fa-address-card me-2"></i>Contact Information
                    </h5>
                </div>
                <div class="card-body-custom">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email', $user->email) }}">
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number *</label>
                        <input type="text"
                               class="form-control @error('phone') is-invalid @enderror"
                               id="phone"
                               name="phone"
                               value="{{ old('phone', $user->phone) }}"
                               required>
                        @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Physical Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror"
                                  id="address"
                                  name="address"
                                  rows="3">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Password Reset Card -->
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <h5 class="mb-0">
                        <i class="fas fa-lock me-2"></i>Password Reset
                    </h5>
                </div>
                <div class="card-body-custom">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Leave password fields blank to keep current password
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               placeholder="Enter new password">
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password"
                               class="form-control"
                               id="password_confirmation"
                               name="password_confirmation"
                               placeholder="Confirm new password">
                    </div>
                </div>
            </div>

            <!-- Next of Kin Card -->
            <div class="card-custom mb-4">
                <div class="card-header-custom">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>Next of Kin
                    </h5>
                </div>
                <div class="card-body-custom">
                    <div class="mb-3">
                        <label for="next_of_kin_name" class="form-label">Name</label>
                        <input type="text"
                               class="form-control"
                               id="next_of_kin_name"
                               name="next_of_kin_name"
                               value="{{ old('next_of_kin_name', $user->next_of_kin_name) }}">
                    </div>

                    <div class="mb-3">
                        <label for="next_of_kin_relationship" class="form-label">Relationship</label>
                        <input type="text"
                               class="form-control"
                               id="next_of_kin_relationship"
                               name="next_of_kin_relationship"
                               value="{{ old('next_of_kin_relationship', $user->next_of_kin_relationship) }}">
                    </div>

                    <div class="mb-3">
                        <label for="next_of_kin_contact" class="form-label">Contact</label>
                        <input type="text"
                               class="form-control"
                               id="next_of_kin_contact"
                               name="next_of_kin_contact"
                               value="{{ old('next_of_kin_contact', $user->next_of_kin_contact) }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="card-custom">
                <div class="card-body-custom">
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('head-office.users.show', $user->id) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('styles')
<style>
    .page-title {
        color: #2c3e50;
        font-weight: 600;
    }

    .page-subtitle {
        color: #7f8c8d;
        font-size: 0.9rem;
    }

    .card-custom {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        background: white;
        transition: all 0.3s ease;
    }

    .card-custom:hover {
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .card-header-custom {
        background: #f8f9fa;
        border-bottom: 1px solid #e0e0e0;
        padding: 1rem 1.25rem;
        border-radius: 10px 10px 0 0;
    }

    .card-body-custom {
        padding: 1.25rem;
    }

    .form-label {
        font-weight: 500;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 0.5rem 0.75rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .breadcrumb {
        background-color: #f8f9fa;
        border-radius: 0.25rem;
        padding: 0.75rem 1rem;
        margin-bottom: 1rem;
    }

    .breadcrumb-item a {
        color: #667eea;
        text-decoration: none;
    }

    .breadcrumb-item.active {
        color: #6c757d;
    }
</style>
@endpush

@push('scripts')
<script>
    function toggleBranchField() {
        const role = document.getElementById('role').value;
        const branchField = document.getElementById('branchField');
        const branchSelect = document.getElementById('branch_id');

        const branchRequiredRoles = [
            'branch_manager',
            'branch_secretary',
            'branch_treasurer',
            'mobile_treasurer',
            'member'
        ];

        if (branchRequiredRoles.includes(role)) {
            branchField.style.display = 'block';
            branchSelect.required = true;

            // Show/hide date joined field based on role
            const dateJoinedField = document.getElementById('date_joined');
            if (dateJoinedField) {
                dateJoinedField.closest('.mb-3').style.display = role === 'member' ? 'block' : 'none';
            }
        } else {
            branchField.style.display = 'none';
            branchSelect.required = false;
            branchSelect.value = '';

            // Hide date joined field for non-members
            const dateJoinedField = document.getElementById('date_joined');
            if (dateJoinedField) {
                dateJoinedField.closest('.mb-3').style.display = 'none';
            }
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleBranchField();
    });
</script>
@endpush
