<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Loan Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">
                                <i class="fas fa-plus-circle me-2"></i>Create New Loan Product
                            </h4>
                            <a href="{{ route('loan.products.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Back to Products
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('loan.products.store') }}" method="POST">
                            @csrf

                            @if($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Please fix the following errors:</strong>
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Product Name *</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="interest_rate" class="form-label">Interest Rate (%) *</label>
                                        <input type="number" step="0.01" class="form-control @error('interest_rate') is-invalid @enderror" 
                                               id="interest_rate" name="interest_rate" value="{{ old('interest_rate') }}" required>
                                        @error('interest_rate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="interest_type" class="form-label">Interest Type *</label>
                                        <select class="form-select @error('interest_type') is-invalid @enderror" 
                                                id="interest_type" name="interest_type" required>
                                            <option value="">Select Interest Type</option>
                                            <option value="flat" {{ old('interest_type') == 'flat' ? 'selected' : '' }}>Flat Rate</option>
                                            <option value="reducing" {{ old('interest_type') == 'reducing' ? 'selected' : '' }}>Reducing Balance</option>
                                        </select>
                                        @error('interest_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="processing_fee_rate" class="form-label">Processing Fee Rate (%) *</label>
                                        <input type="number" step="0.01" class="form-control @error('processing_fee_rate') is-invalid @enderror" 
                                               id="processing_fee_rate" name="processing_fee_rate" value="{{ old('processing_fee_rate', 0) }}" required>
                                        @error('processing_fee_rate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="minimum_amount" class="form-label">Minimum Amount (UGX) *</label>
                                        <input type="number" step="0.01" class="form-control @error('minimum_amount') is-invalid @enderror" 
                                               id="minimum_amount" name="minimum_amount" value="{{ old('minimum_amount') }}" required>
                                        @error('minimum_amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="maximum_amount" class="form-label">Maximum Amount (UGX) *</label>
                                        <input type="number" step="0.01" class="form-control @error('maximum_amount') is-invalid @enderror" 
                                               id="maximum_amount" name="maximum_amount" value="{{ old('maximum_amount') }}" required>
                                        @error('maximum_amount')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="minimum_tenure" class="form-label">Minimum Tenure (months) *</label>
                                        <input type="number" class="form-control @error('minimum_tenure') is-invalid @enderror" 
                                               id="minimum_tenure" name="minimum_tenure" value="{{ old('minimum_tenure') }}" required>
                                        @error('minimum_tenure')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="maximum_tenure" class="form-label">Maximum Tenure (months) *</label>
                                        <input type="number" class="form-control @error('maximum_tenure') is-invalid @enderror" 
                                               id="maximum_tenure" name="maximum_tenure" value="{{ old('maximum_tenure') }}" required>
                                        @error('maximum_tenure')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="penalty_rate" class="form-label">Late Payment Penalty Rate (%) *</label>
                                        <input type="number" step="0.01" class="form-control @error('penalty_rate') is-invalid @enderror" 
                                               id="penalty_rate" name="penalty_rate" value="{{ old('penalty_rate', 0) }}" required>
                                        @error('penalty_rate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="minimum_savings_balance" class="form-label">Minimum Savings Balance (UGX) *</label>
                                        <input type="number" step="0.01" class="form-control @error('minimum_savings_balance') is-invalid @enderror" 
                                               id="minimum_savings_balance" name="minimum_savings_balance" value="{{ old('minimum_savings_balance', 0) }}" required>
                                        @error('minimum_savings_balance')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="minimum_savings_months" class="form-label">Minimum Savings Months *</label>
                                        <input type="number" class="form-control @error('minimum_savings_months') is-invalid @enderror" 
                                               id="minimum_savings_months" name="minimum_savings_months" value="{{ old('minimum_savings_months', 3) }}" min="0" required>
                                        @error('minimum_savings_months')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="insurance_fee_rate" class="form-label">Insurance Fee Rate (%)</label>
                                        <input type="number" step="0.01" class="form-control @error('insurance_fee_rate') is-invalid @enderror" 
                                               id="insurance_fee_rate" name="insurance_fee_rate" value="{{ old('insurance_fee_rate', 0) }}">
                                        @error('insurance_fee_rate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="eligibility_type" class="form-label">Eligibility Type *</label>
                                        <select class="form-select @error('eligibility_type') is-invalid @enderror" 
                                                id="eligibility_type" name="eligibility_type" required>
                                            <option value="">Select Eligibility Type</option>
                                            <option value="all" {{ old('eligibility_type') == 'all' ? 'selected' : '' }}>All Members</option>
                                            <option value="specific" {{ old('eligibility_type') == 'specific' ? 'selected' : '' }}>Specific Members</option>
                                        </select>
                                        @error('eligibility_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="sort_order" class="form-label">Sort Order</label>
                                        <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                               id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}">
                                        @error('sort_order')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Product Description *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="terms_and_conditions" class="form-label">Terms and Conditions</label>
                                <textarea class="form-control @error('terms_and_conditions') is-invalid @enderror" 
                                          id="terms_and_conditions" name="terms_and_conditions" rows="3">{{ old('terms_and_conditions') }}</textarea>
                                @error('terms_and_conditions')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active Product</label>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-outline-secondary me-md-2">
                                    <i class="fas fa-undo me-1"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Create Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>