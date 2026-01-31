{{-- resources/views/head-office/users/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Add New User - Head Office')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">Add New User</h1>
                <p class="page-subtitle mb-0">Create new staff member or system user</p>
            </div>
            <div>
                <a href="{{ route('head-office.users.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Back to Users
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">User Information</h5>
            </div>
            <div class="card-body-custom">
                <form method="POST" action="{{ route('head-office.users.store') }}" id="createUserForm">
                    @csrf

                    <div class="row g-3">
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('first_name') is-invalid @enderror"
                                   id="first_name"
                                   name="first_name"
                                   value="{{ old('first_name') }}"
                                   required>
                            @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('last_name') is-invalid @enderror"
                                   id="last_name"
                                   name="last_name"
                                   value="{{ old('last_name') }}"
                                   required>
                            @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Optional - used for login and notifications</small>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   required>
                            @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Used for login and contact</small>
                        </div>

                        <!-- Role and Branch -->
                        <div class="col-md-6">
                            <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror"
                                    id="role"
                                    name="role"
                                    required>
                                <option value="">Select Role</option>
                                @foreach($roles as $key => $label)
                                <option value="{{ $key }}" {{ old('role') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                            @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="branch_id" class="form-label">Branch</label>
                            <select class="form-select @error('branch_id') is-invalid @enderror"
                                    id="branch_id"
                                    name="branch_id">
                                <option value="">Select Branch</option>
                                @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('branch_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted" id="branchHelp">Required for branch staff</small>
                        </div>

                        <!-- Staff Information -->
                        <div class="col-md-6">
                            <label for="position" class="form-label">Position</label>
                            <input type="text"
                                   class="form-control @error('position') is-invalid @enderror"
                                   id="position"
                                   name="position"
                                   value="{{ old('position') }}">
                            @error('position')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Job title or position</small>
                        </div>

                        <div class="col-md-6">
                            <label for="employment_date" class="form-label">Employment Date</label>
                            <input type="date"
                                   class="form-control @error('employment_date') is-invalid @enderror"
                                   id="employment_date"
                                   name="employment_date"
                                   value="{{ old('employment_date') }}">
                            @error('employment_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password"
                                       class="form-control @error('password_confirmation') is-invalid @enderror"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Optional Information -->
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="send_welcome_email"
                                       name="send_welcome_email"
                                       checked>
                                <label class="form-check-label" for="send_welcome_email">
                                    Send welcome email with login credentials
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('head-office.users.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-save me-2"></i> Create User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Role Information -->
        <div class="card-custom mb-3">
            <div class="card-header-custom">
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i> Role Information</h6>
            </div>
            <div class="card-body-custom">
                <div id="roleInfo">
                    <p class="small text-muted">Select a role to see description</p>
                </div>
            </div>
        </div>

        <!-- Quick Tips -->
        <div class="card-custom">
            <div class="card-header-custom">
                <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i> Quick Tips</h6>
            </div>
            <div class="card-body-custom">
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        <strong>Required Fields:</strong> All fields marked with * are required
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-phone text-primary me-2"></i>
                        <strong>Phone Number:</strong> Used for login and SMS notifications
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-building text-info me-2"></i>
                        <strong>Branch Assignment:</strong> Required for all branch staff roles
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-key text-warning me-2"></i>
                        <strong>Password:</strong> User can change password after first login
                    </li>
                    <li>
                        <i class="fas fa-user-plus text-success me-2"></i>
                        <strong>Staff ID:</strong> Automatically generated upon creation
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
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
        color: #495057;
        margin-bottom: 0.5rem;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 0.5rem 1.5rem;
        border-radius: 6px;
    }

    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Password toggle
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            togglePasswordVisibility(passwordInput, icon);
        });

        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password_confirmation');
            const icon = this.querySelector('i');
            togglePasswordVisibility(passwordInput, icon);
        });

        // Role change handler
        document.getElementById('role').addEventListener('change', function() {
            updateBranchRequirement(this.value);
            updateRoleInfo(this.value);
        });

        // Initialize role info
        updateRoleInfo(document.getElementById('role').value);
        updateBranchRequirement(document.getElementById('role').value);
    });

    function togglePasswordVisibility(input, icon) {
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function updateBranchRequirement(role) {
        const branchInput = document.getElementById('branch_id');
        const branchHelp = document.getElementById('branchHelp');
        const branchRoles = ['branch_manager', 'branch_secretary', 'branch_treasurer', 'mobile_treasurer'];

        if (branchRoles.includes(role)) {
            branchInput.required = true;
            branchHelp.innerHTML = '<span class="text-danger">Required for branch staff</span>';
        } else {
            branchInput.required = false;
            branchHelp.textContent = 'Optional - not required for head office roles';
        }
    }

    function updateRoleInfo(role) {
        const roleInfo = document.getElementById('roleInfo');
        const roleDescriptions = {
            'head_office_admin': {
                title: 'Head Office Admin',
                description: 'Administrative access to manage users, branches, and system settings. Cannot access financial transactions.',
                permissions: [
                    'User management',
                    'Branch management',
                    'System configuration',
                    'Reports viewing',
                    'No financial transactions'
                ]
            },
            'head_office_manager': {
                title: 'Head Office Manager',
                description: 'Full management access with oversight capabilities. Can approve loans and view all financial reports.',
                permissions: [
                    'All admin permissions',
                    'Loan approvals',
                    'Financial oversight',
                    'Audit logs',
                    'Performance monitoring'
                ]
            },
            'branch_manager': {
                title: 'Branch Manager',
                description: 'Full control over branch operations including staff, loans, and transactions.',
                permissions: [
                    'Branch staff management',
                    'Loan approvals',
                    'Transaction oversight',
                    'Branch reports',
                    'Member management'
                ]
            },
            'branch_secretary': {
                title: 'Branch Secretary',
                description: 'Member registration, meeting management, and communication duties.',
                permissions: [
                    'Member registration',
                    'Meeting management',
                    'Announcements',
                    'Member communications',
                    'No financial access'
                ]
            },
            'branch_treasurer': {
                title: 'Branch Treasurer',
                description: 'Financial operations including deposits, withdrawals, and cash management.',
                permissions: [
                    'Deposit/withdrawal processing',
                    'Loan repayments',
                    'Cash drawer management',
                    'Expense recording',
                    'Daily reports'
                ]
            },
            'mobile_treasurer': {
                title: 'Mobile Treasurer',
                description: 'Field collections and mobile financial services.',
                permissions: [
                    'Field collections',
                    'Mobile deposits',
                    'Receipt generation',
                    'Collection reports',
                    'No branch cash access'
                ]
            }
        };

        if (role && roleDescriptions[role]) {
            const info = roleDescriptions[role];
            let html = `
                <h6 class="text-primary mb-2">${info.title}</h6>
                <p class="small mb-3">${info.description}</p>
                <h6 class="small text-muted mb-2">Permissions:</h6>
                <ul class="list-unstyled small mb-0">
            `;

            info.permissions.forEach(permission => {
                html += `<li class="mb-1"><i class="fas fa-check text-success me-2"></i>${permission}</li>`;
            });

            html += `</ul>`;
            roleInfo.innerHTML = html;
        } else {
            roleInfo.innerHTML = `<p class="small text-muted">Select a role to see description</p>`;
        }
    }
</script>
@endpush
