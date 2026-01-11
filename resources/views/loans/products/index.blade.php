<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-primary">
                <i class="fas fa-cubes me-2"></i>Loan Products
            </h1>
            <a href="{{ route('loan.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Product
            </a>
        </div>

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

        @if($loanProducts->count() > 0)
            <div class="row">
                @foreach($loanProducts as $product)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">{{ $product->name }}</h5>
                                <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="card-body">
                                <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>
                                
                                <div class="row mb-2">
                                    <div class="col-6">
                                        <small class="text-muted">Interest Rate</small>
                                        <div class="fw-bold text-primary">{{ $product->interest_rate }}%</div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Interest Type</small>
                                        <div class="fw-bold">{{ $product->getInterestTypeTextAttribute() }}</div>
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-6">
                                        <small class="text-muted">Loan Range</small>
                                        <div class="fw-bold">UGX {{ number_format($product->minimum_amount) }} - {{ number_format($product->maximum_amount) }}</div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Term</small>
                                        <div class="fw-bold">{{ $product->minimum_tenure }} - {{ $product->maximum_tenure }} months</div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-6">
                                        <small class="text-muted">Processing Fee</small>
                                        <div class="fw-bold">UGX {{ number_format($product->processing_fee) }}</div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Guarantors</small>
                                        <div class="fw-bold">{{ $product->guarantors_required }}</div>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <small class="text-muted">Min. Savings Balance</small>
                                    <div class="fw-bold">UGX {{ number_format($product->minimum_savings_balance) }}</div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <small class="text-muted">
                                    Created: {{ $product->created_at->format('M d, Y') }}
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-cubes fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No Loan Products</h4>
                <p class="text-muted mb-4">No loan products have been created yet.</p>
                <a href="{{ route('loan.products.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Create First Product
                </a>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>