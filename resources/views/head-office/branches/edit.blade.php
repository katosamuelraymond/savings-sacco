@extends('layouts.app')

@section('title', 'Edit Branch - ' . $branch->name)

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.index') }}">Branches</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.branches.show', $branch->id) }}">{{ $branch->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Branch - {{ $branch->name }}
                </h5>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('head-office.branches.update', $branch->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <h6 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-info-circle me-1"></i> Basic Information
                            </h6>

                            <div class="mb-3">
                                <label for="name" class="form-label">Branch Name *</label>
                                <input type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       id="name"
                                       name="name"
                                       value="{{ old('name', $branch->name) }}"
                                       required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="branch_type" class="form-label">Branch Type *</label>
                                <select class="form-select @error('branch_type') is-invalid @enderror"
                                        id="branch_type"
                                        name="branch_type"
                                        required>
                                    <option value="">Select Type</option>
                                    <option value="main_branch" {{ old('branch_type', $branch->branch_type) == 'main_branch' ? 'selected' : '' }}>
                                        Main Branch
                                    </option>
                                    <option value="regional_branch" {{ old('branch_type', $branch->branch_type) == 'regional_branch' ? 'selected' : '' }}>
                                        Regional Branch
                                    </option>
                                </select>
                                @error('branch_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="parent_branch_id" class="form-label">Parent Branch</label>
                                <select class="form-select @error('parent_branch_id') is-invalid @enderror"
                                        id="parent_branch_id"
                                        name="parent_branch_id">
                                    <option value="">None (Independent Branch)</option>
                                    @foreach($parentBranches as $parent)
                                    <option value="{{ $parent->id }}" {{ old('parent_branch_id', $branch->parent_branch_id) == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }} ({{ $parent->branch_code }})
                                    </option>
                                    @endforeach
                                </select>
                                @error('parent_branch_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Required for Regional Branches</div>
                            </div>

                            <div class="mb-3">
                                <label for="opening_date" class="form-label">Opening Date *</label>
                                <input type="date"
                                       class="form-control @error('opening_date') is-invalid @enderror"
                                       id="opening_date"
                                       name="opening_date"
                                       value="{{ old('opening_date', $branch->opening_date->format('Y-m-d')) }}"
                                       required>
                                @error('opening_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select @error('status') is-invalid @enderror"
                                        id="status"
                                        name="status"
                                        required>
                                    <option value="active" {{ old('status', $branch->status) == 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="inactive" {{ old('status', $branch->status) == 'inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Location Information -->
                        <div class="col-md-6">
                            <h6 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-map-marker-alt me-1"></i> Location Information
                            </h6>

                            <div class="mb-3">
                                <label for="region" class="form-label">Region *</label>
                                <select class="form-select @error('region') is-invalid @enderror"
                                        id="region"
                                        name="region"
                                        required>
                                    <option value="">Select Region</option>
                                    @foreach($regions as $region)
                                    <option value="{{ $region }}" {{ old('region', $branch->region) == $region ? 'selected' : '' }}>
                                        {{ $region }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('region')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="district" class="form-label">District *</label>
                                <input type="text"
                                       class="form-control @error('district') is-invalid @enderror"
                                       id="district"
                                       name="district"
                                       value="{{ old('district', $branch->district) }}"
                                       required>
                                @error('district')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="physical_address" class="form-label">Physical Address *</label>
                                <textarea class="form-control @error('physical_address') is-invalid @enderror"
                                          id="physical_address"
                                          name="physical_address"
                                          rows="3"
                                          required>{{ old('physical_address', $branch->physical_address) }}</textarea>
                                @error('physical_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <!-- Contact Information -->
                        <div class="col-md-6">
                            <h6 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-address-book me-1"></i> Contact Information
                            </h6>

                            <div class="mb-3">
                                <label for="branch_phone" class="form-label">Phone Number</label>
                                <input type="tel"
                                       class="form-control @error('branch_phone') is-invalid @enderror"
                                       id="branch_phone"
                                       name="branch_phone"
                                       value="{{ old('branch_phone', $branch->branch_phone) }}">
                                @error('branch_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="branch_email" class="form-label">Email Address</label>
                                <input type="email"
                                       class="form-control @error('branch_email') is-invalid @enderror"
                                       id="branch_email"
                                       name="branch_email"
                                       value="{{ old('branch_email', $branch->branch_email) }}">
                                @error('branch_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Management -->
                        <div class="col-md-6">
                            <h6 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-user-tie me-1"></i> Management
                            </h6>

                            <div class="mb-3">
                                <label for="branch_manager_id" class="form-label">Branch Manager</label>
                                <select class="form-select @error('branch_manager_id') is-invalid @enderror"
                                        id="branch_manager_id"
                                        name="branch_manager_id">
                                    <option value="">Not Assigned</option>
                                    @foreach($managers as $manager)
                                    <option value="{{ $manager->id }}" {{ old('branch_manager_id', $branch->branch_manager_id) == $manager->id ? 'selected' : '' }}>
                                        {{ $manager->full_name }} - {{ $manager->role_label }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('branch_manager_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="secretary_id" class="form-label">Branch Secretary</label>
                                <select class="form-select @error('secretary_id') is-invalid @enderror"
                                        id="secretary_id"
                                        name="secretary_id">
                                    <option value="">Not Assigned</option>
                                    @foreach($secretaries as $secretary)
                                    <option value="{{ $secretary->id }}" {{ old('secretary_id', $branch->secretary_id) == $secretary->id ? 'selected' : '' }}>
                                        {{ $secretary->full_name }} - {{ $secretary->role_label }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('secretary_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('head-office.branches.show', $branch->id) }}" class="btn btn-light">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update Branch
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Show/hide parent branch field based on branch type
    document.getElementById('branch_type').addEventListener('change', function() {
        const parentBranchField = document.getElementById('parent_branch_id');
        if (this.value === 'regional_branch') {
            parentBranchField.required = true;
        } else {
            parentBranchField.required = false;
        }
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        const branchType = document.getElementById('branch_type');
        if (branchType.value === 'regional_branch') {
            document.getElementById('parent_branch_id').required = true;
        }
    });
</script>
@endpush
@endsection
