@extends('layouts.app')

@section('title', 'Interest Calculation')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.index') }}">Savings</a></li>
                <li class="breadcrumb-item active" aria-current="page">Interest Calculation</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-percentage me-2"></i>Calculate Interest
                </h5>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('head-office.savings.interest.calculate.preview') }}" method="POST" id="interestForm">
                    @csrf

                    <div class="row">
                        <!-- Calculation Date -->
                        <div class="col-md-6 mb-3">
                            <label for="calculation_date" class="form-label">Calculation Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="calculation_date" name="calculation_date"
                                   value="{{ date('Y-m-d') }}" required>
                        </div>

                        <!-- Interest Rate -->
                        <div class="col-md-6 mb-3">
                            <label for="interest_rate" class="form-label">Interest Rate (%) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="interest_rate" name="interest_rate"
                                       step="0.01" min="0.1" max="50" value="{{ $currentRate->interest_rate ?? 5.0 }}" required>
                                <span class="input-group-text">%</span>
                            </div>
                            @if($currentRate)
                            <div class="form-text">Current active rate: {{ $currentRate->interest_rate }}%</div>
                            @endif
                        </div>

                        <!-- Calculation Period -->
                        <div class="col-md-6 mb-3">
                            <label for="calculation_period" class="form-label">Calculation Period <span class="text-danger">*</span></label>
                            <select class="form-select" id="calculation_period" name="calculation_period" required>
                                <option value="monthly">Monthly (30 days)</option>
                                <option value="quarterly">Quarterly (91 days)</option>
                                <option value="semi_annual">Semi-Annual (182 days)</option>
                                <option value="annual">Annual (365 days)</option>
                            </select>
                        </div>

                        <!-- Branch Filter -->
                        <div class="col-md-6 mb-3">
                            <label for="branch_id" class="form-label">Branch Filter (Optional)</label>
                            <select class="form-select" id="branch_id" name="branch_id">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="alert alert-info">
                        <h6><i class="fas fa-calculator me-2"></i>Calculation Summary:</h6>
                        <ul class="mb-0">
                            <li>Members with savings: {{ $membersWithSavings }}</li>
                            <li>Current interest rate: {{ $currentRate->interest_rate ?? 'Not set' }}%</li>
                            <li>Last calculation: {{ $recentCalculations->first()->calculation_date ?? 'Never' }}</li>
                            <li>Interest posting day: {{ $settings->interest_posting_day ?? 'End of month' }}</li>
                        </ul>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('head-office.savings.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calculator me-2"></i>Calculate Preview
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Recent Calculations -->
        <div class="card-custom mt-4">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>Recent Interest Calculations
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Batch Reference</th>
                                <th>Calculation Date</th>
                                <th>Interest Rate</th>
                                <th>Total Members</th>
                                <th>Total Interest</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentCalculations as $batch)
                            <tr>
                                <td>{{ $batch->batch_reference }}</td>
                                <td>{{ $batch->calculation_date->format('Y-m-d') }}</td>
                                <td>{{ $batch->interest_rate }}%</td>
                                <td>{{ $batch->total_members }}</td>
                                <td>{{ number_format($batch->total_interest, 2) }}</td>
                                <td>
                                    @if($batch->status == 'posted')
                                    <span class="badge bg-success">Posted</span>
                                    @elseif($batch->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                    @else
                                    <span class="badge bg-secondary">{{ ucfirst($batch->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('head-office.savings.interest.batch.details', $batch->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                                    <p class="mb-0">No interest calculations found</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Information -->
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Interest Calculation Guide
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Important Notes:</h6>
                    <ul class="mb-0">
                        <li>Interest is calculated on daily balances</li>
                        <li>Calculation is based on the period selected</li>
                        <li>Preview shows estimated amounts</li>
                        <li>Actual posting creates transaction records</li>
                        <li>Interest can be reversed if needed</li>
                    </ul>
                </div>

                <div class="mt-3">
                    <h6>Calculation Formula:</h6>
                    <div class="bg-light p-3 rounded">
                        <code>
                            Interest = (Balance × Rate × Days) ÷ (365 × 100)
                        </code>
                    </div>
                </div>

                <div class="mt-3">
                    <h6>Settings:</h6>
                    <ul>
                        <li><strong>Method:</strong> {{ $settings->interest_calculation_method ?? 'Monthly' }}</li>
                        <li><strong>Default Rate:</strong> {{ $settings->default_interest_rate ?? 5.0 }}%</li>
                        <li><strong>Posting Day:</strong> {{ $settings->interest_posting_day ?? 'Last day' }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
