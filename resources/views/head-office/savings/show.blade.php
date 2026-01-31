@extends('layouts.app')

@section('title', 'Transaction Details - ' . $saving->reference_number)

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.index') }}">Savings</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $saving->reference_number }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center">
                <div class="avatar avatar-lg {{ $saving->isDeposit() ? 'bg-success' : 'bg-warning' }} rounded-circle me-3">
                    <i class="fas {{ $saving->isDeposit() ? 'fa-plus' : 'fa-minus' }} fa-2x text-white"></i>
                </div>
                <div>
                    <h1 class="page-title mb-0">Transaction #{{ $saving->reference_number }}</h1>
                    <div class="d-flex align-items-center mt-2">
                        <span class="badge bg-light text-dark me-2">
                            <i class="fas fa-hashtag me-1"></i> {{ $saving->reference_number }}
                        </span>
                        {!! $saving->status_badge !!}
                        {!! $saving->type_badge !!}
                    </div>
                </div>
            </div>
            <div class="d-flex">
                @if($saving->isPending())
                <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#verifyModal">
                    <i class="fas fa-check me-1"></i> Verify
                </button>
                @elseif($saving->isVerified() && $saving->requires_approval)
                <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#approveModal">
                    <i class="fas fa-check-circle me-1"></i> Approve
                </button>
                <button class="btn btn-danger me-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="fas fa-times me-1"></i> Reject
                </button>
                @elseif($saving->isApproved() || $saving->isVerified())
                <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#reverseModal">
                    <i class="fas fa-undo me-1"></i> Reverse
                </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Transaction Details -->
<div class="row">
    <!-- Left Column -->
    <div class="col-md-8">
        <!-- Transaction Information -->
        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Transaction Details
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Transaction Type</label>
                            <div class="form-control-static">
                                <i class="fas {{ $saving->isDeposit() ? 'fa-plus-circle text-success' : 'fa-minus-circle text-danger' }} me-1"></i>
                                {{ ucfirst($saving->transaction_type) }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Amount</label>
                            <div class="form-control-static">
                                <i class="fas fa-money-bill-wave me-1"></i>
                                {{ number_format($saving->amount) }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Transaction Date</label>
                            <div class="form-control-static">
                                <i class="fas fa-calendar-day me-1"></i>
                                {{ $saving->transaction_date->format('M d, Y') }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Payment Method</label>
                            <div class="form-control-static">
                                <i class="fas fa-credit-card me-1"></i>
                                {{ ucfirst(str_replace('_', ' ', $saving->payment_method)) }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Recorded Location</label>
                            <div class="form-control-static">
                                <i class="fas {{ $saving->isAtBranch() ? 'fa-building' : 'fa-mobile-alt' }} me-1"></i>
                                {{ $saving->isAtBranch() ? 'Branch' : 'Mobile' }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Recorded By</label>
                            <div class="form-control-static">
                                <i class="fas fa-user me-1"></i>
                                {{ $saving->recordedBy->full_name ?? 'N/A' }}
                                <span class="text-muted">on {{ $saving->created_at->format('M d, Y H:i') }}</span>
                            </div>
                        </div>
                        @if($saving->receipt_number)
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Receipt Number</label>
                            <div class="form-control-static">
                                <i class="fas fa-receipt me-1"></i>
                                {{ $saving->receipt_number }}
                            </div>
                        </div>
                        @endif
                        @if($saving->isWithdrawal())
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Withdrawal Purpose</label>
                            <div class="form-control-static">
                                <i class="fas fa-bullseye me-1"></i>
                                {{ ucfirst($saving->withdrawal_purpose) }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                @if($saving->description)
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Description</label>
                    <div class="form-control-static">
                        <i class="fas fa-file-alt me-1"></i>
                        {{ $saving->description }}
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Member Information -->
        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>Member Information
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Member Name</label>
                            <div class="form-control-static">
                                <i class="fas fa-user me-1"></i>{{ $saving->user->full_name }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Member Number</label>
                            <div class="form-control-static">
                                <i class="fas fa-id-card me-1"></i>{{ $saving->user->member_number ?? 'N/A' }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Phone Number</label>
                            <div class="form-control-static">
                                <i class="fas fa-phone me-1"></i>{{ $saving->user->phone ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Email Address</label>
                            <div class="form-control-static">
                                <i class="fas fa-envelope me-1"></i>{{ $saving->user->email ?? 'N/A' }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Branch</label>
                            <div class="form-control-static">
                                <i class="fas fa-building me-1"></i>{{ $saving->branch->name ?? 'N/A' }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted mb-1">Account Status</label>
                            <div class="form-control-static">
                                <i class="fas fa-user-check me-1"></i>
                                <span class="badge bg-{{ $saving->user->status === 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($saving->user->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <a href="{{ route('head-office.users.show', $saving->user_id) }}" class="btn btn-sm btn-outline-primary me-2">
                        <i class="fas fa-external-link-alt me-1"></i> View Full Profile
                    </a>
                    <a href="{{ route('head-office.savings.member-portfolio', $saving->user_id) }}" class="btn btn-sm btn-outline-info">
                        <i class="fas fa-chart-line me-1"></i> View Savings Portfolio
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-md-4">
        <!-- Member's Savings Summary -->
        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-piggy-bank me-2"></i>Savings Summary
                </h5>
            </div>
            <div class="card-body-custom">
                @php
                    $balance = $saving->user->savingsBalance;
                @endphp

                @if($balance)
                <!-- Current Balance -->
                <div class="text-center mb-4">
                    <div class="small text-muted mb-2">Current Balance</div>
                    <h2 class="fw-bold text-primary">
                        {{ number_format($balance->current_balance) }}
                    </h2>

                    @if($balance->available_balance != $balance->current_balance)
                    <div class="mt-2">
                        <span class="badge bg-warning">
                            <i class="fas fa-lock me-1"></i>
                            {{ number_format($balance->available_balance) }} Available
                        </span>
                    </div>
                    @endif

                    @if($balance->hold_amount > 0)
                    <div class="mt-2">
                        <span class="badge bg-danger">
                            <i class="fas fa-clock me-1"></i>
                            {{ number_format($balance->hold_amount) }} On Hold
                        </span>
                    </div>
                    @endif
                </div>

                <!-- Balance Breakdown -->
                <div class="border-top pt-3">
                    <div class="row">
                        <div class="col-6">
                            <div class="text-center">
                                <div class="small text-muted">Total Deposits</div>
                                <div class="fw-bold text-success">
                                    @php
                                        $totalDeposits = $saving->user->savings()
                                            ->where('transaction_type', 'deposit')
                                            ->whereIn('status', ['verified', 'approved'])
                                            ->sum('amount');
                                    @endphp
                                    {{ number_format($totalDeposits) }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="small text-muted">Total Withdrawals</div>
                                <div class="fw-bold text-danger">
                                    @php
                                        $totalWithdrawals = $saving->user->savings()
                                            ->where('transaction_type', 'withdrawal')
                                            ->whereIn('status', ['verified', 'approved'])
                                            ->sum('amount');
                                    @endphp
                                    {{ number_format($totalWithdrawals) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Transaction Count:</span>
                        <span class="fw-bold">
                            {{ $saving->user->savings()->whereIn('status', ['verified', 'approved'])->count() }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Average Deposit:</span>
                        <span class="fw-bold text-info">
                            @php
                                $avgDeposit = $saving->user->savings()
                                    ->where('transaction_type', 'deposit')
                                    ->whereIn('status', ['verified', 'approved'])
                                    ->avg('amount');
                            @endphp
                            {{ $avgDeposit ? number_format($avgDeposit) : '0' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="small text-muted">Last Updated:</span>
                        <span class="text-muted">
                            @if($balance->updated_at)
                                {{ $balance->updated_at->format('M d, Y') }}
                            @else
                                N/A
                            @endif
                        </span>
                    </div>
                </div>
                @else
                <!-- No Balance Found -->
                <div class="text-center py-4">
                    <div class="mb-3">
                        <i class="fas fa-piggy-bank fa-3x text-muted"></i>
                    </div>
                    <p class="mb-1">No savings account found</p>
                    <small class="text-muted">Balance will appear after first verified transaction</small>
                </div>
                @endif
            </div>
        </div>

        <!-- Status Timeline -->
        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>Status Timeline
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="timeline">
                    <!-- Recorded -->
                    <div class="timeline-item {{ $saving->isPending() ? 'active' : 'completed' }}">
                        <div class="timeline-icon">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Recorded</div>
                            <div class="timeline-date">{{ $saving->created_at->format('M d, Y h:i A') }}</div>
                            <div class="timeline-description">
                                By {{ $saving->recordedBy->full_name ?? 'N/A' }}
                                @ {{ $saving->isAtBranch() ? 'Branch' : 'Mobile' }}
                            </div>
                        </div>
                    </div>

                    <!-- Verified -->
                    @if(in_array($saving->status, ['verified', 'approved', 'rejected']))
                    <div class="timeline-item {{ $saving->isVerified() ? 'active' : 'completed' }}">
                        <div class="timeline-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Verified</div>
                            @if($saving->verified_at)
                            <div class="timeline-date">{{ $saving->verified_at->format('M d, Y h:i A') }}</div>
                            <div class="timeline-description">
                                By {{ $saving->verifiedBy->full_name ?? 'N/A' }}
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Approved -->
                    @if(in_array($saving->status, ['approved']))
                    <div class="timeline-item active">
                        <div class="timeline-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Approved</div>
                            @if($saving->approved_at)
                            <div class="timeline-date">{{ $saving->approved_at->format('M d, Y h:i A') }}</div>
                            <div class="timeline-description">
                                By {{ $saving->approvedBy->full_name ?? 'N/A' }}
                                @if($saving->approval_notes)
                                <div class="small text-muted">{{ $saving->approval_notes }}</div>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Rejected -->
                    @if($saving->isRejected())
                    <div class="timeline-item rejected">
                        <div class="timeline-icon">
                            <i class="fas fa-times"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Rejected</div>
                            <div class="timeline-date">{{ $saving->verified_at->format('M d, Y h:i A') }}</div>
                            <div class="timeline-description">
                                <div class="text-danger">Reason: {{ $saving->rejection_reason }}</div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Reversed -->
                    @if($saving->isReversed())
                    <div class="timeline-item rejected">
                        <div class="timeline-icon">
                            <i class="fas fa-undo"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Reversed</div>
                            @if($saving->reversed_at)
                            <div class="timeline-date">{{ $saving->reversed_at->format('M d, Y h:i A') }}</div>
                            <div class="timeline-description">
                                By {{ $saving->reversedBy->full_name ?? 'N/A' }}
                                @if($saving->reversal_reason)
                                <div class="text-danger">Reason: {{ $saving->reversal_reason }}</div>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-cogs me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body-custom">
                <div class="d-grid gap-2">
                    <!-- Status-based actions -->
                    @if($saving->isPending())
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#verifyModal">
                        <i class="fas fa-check me-2"></i> Verify Transaction
                    </button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="fas fa-times me-2"></i> Reject Transaction
                    </button>
                    @elseif($saving->isVerified() && $saving->requires_approval)
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#approveModal">
                        <i class="fas fa-check-circle me-2"></i> Approve Withdrawal
                    </button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="fas fa-times me-2"></i> Reject Withdrawal
                    </button>
                    @elseif($saving->isApproved() || $saving->isVerified())
                    <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#reverseModal">
                        <i class="fas fa-undo me-2"></i> Reverse Transaction
                    </button>
                    @endif

                    <!-- Navigation buttons -->
                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('head-office.savings.create') }}?user_id={{ $saving->user_id }}" class="btn btn-outline-success">
                            <i class="fas fa-plus-circle me-2"></i> New Transaction for Member
                        </a>
                        <a href="{{ route('head-office.savings.generate-statement-form', $saving->user_id) }}" class="btn btn-outline-info">
                            <i class="fas fa-file-invoice me-2"></i> Generate Statement
                        </a>
                        <a href="{{ route('head-office.savings.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Transactions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions for this Member -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-history me-2"></i>Recent Transactions for {{ $saving->user->full_name }}
                </h5>
                <a href="{{ route('head-office.savings.member-portfolio', $saving->user_id) }}" class="btn btn-sm btn-outline-primary">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Reference</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $recentTransactions = $saving->user->savings()
                                    ->with(['branch', 'category'])
                                    ->where('id', '!=', $saving->id)
                                    ->latest()
                                    ->take(5)
                                    ->get();
                            @endphp

                            @forelse($recentTransactions as $transaction)
                            <tr>
                                <td>{{ $transaction->transaction_date->format('M d, Y') }}</td>
                                <td>
                                    <div class="fw-bold">{{ $transaction->reference_number }}</div>
                                    @if($transaction->receipt_number)
                                    <small class="text-muted">Receipt: {{ $transaction->receipt_number }}</small>
                                    @endif
                                </td>
                                <td>{!! $transaction->type_badge !!}</td>
                                <td>
                                    <div class="fw-bold {{ $transaction->isDeposit() ? 'text-success' : 'text-danger' }}">
                                        {{ number_format($transaction->amount) }}
                                    </div>
                                </td>
                                <td>{!! $transaction->status_badge !!}</td>
                                <td>
                                    <a href="{{ route('head-office.savings.show', $transaction->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-history fa-2x text-muted mb-3"></i>
                                    <p class="mb-0">No other transactions found</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
@include('head-office.savings.modals.verify', ['transaction' => $saving])
@include('head-office.savings.modals.approve', ['transaction' => $saving])
@include('head-office.savings.modals.reject', ['transaction' => $saving])
@include('head-office.savings.modals.reverse', ['transaction' => $saving])
@endsection

@push('styles')
<style>
/* Timeline Styles */
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background-color: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-icon {
    position: absolute;
    left: -30px;
    top: 0;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background-color: #fff;
    border: 2px solid #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
}

.timeline-icon i {
    font-size: 12px;
}

.timeline-content {
    padding-bottom: 10px;
}

.timeline-title {
    font-weight: 600;
    margin-bottom: 2px;
}

.timeline-date {
    font-size: 12px;
    color: #6c757d;
    margin-bottom: 4px;
}

.timeline-description {
    font-size: 13px;
    color: #495057;
}

/* Status Colors */
.timeline-item.completed .timeline-icon {
    border-color: #28a745;
    background-color: #28a745;
    color: white;
}

.timeline-item.active .timeline-icon {
    border-color: #007bff;
    background-color: #007bff;
    color: white;
}

.timeline-item.rejected .timeline-icon {
    border-color: #dc3545;
    background-color: #dc3545;
    color: white;
}

/* Avatar Styles */
.avatar {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Badge Styles */
.badge {
    padding: 4px 8px;
    font-size: 12px;
    font-weight: 500;
}

/* Small Stats Box */
.small-stats {
    border-left: 4px solid #007bff;
    transition: all 0.3s ease;
}

.small-stats:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Card Custom Styles */
.card-custom {
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    background: white;
    transition: all 0.3s ease;
}

.card-custom:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.card-header-custom {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e0e0e0;
    background-color: #f8f9fa;
    border-radius: 10px 10px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-body-custom {
    padding: 1.5rem;
}

/* Form Control Static */
.form-control-static {
    padding: 0.375rem 0;
    min-height: 1.5em;
    font-weight: 500;
}

/* Page Title */
.page-title {
    font-size: 1.75rem;
    font-weight: 600;
    color: #343a40;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .page-title {
        font-size: 1.5rem;
    }

    .avatar {
        width: 50px;
        height: 50px;
    }

    .card-header-custom {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 15px;
    }
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Initialize popovers
    $('[data-bs-toggle="popover"]').popover();

    // Format large numbers with commas
    $('.balance-amount').each(function() {
        let value = $(this).text();
        if (value && !isNaN(value)) {
            $(this).text(new Intl.NumberFormat().format(value));
        }
    });

    // Add click animation to buttons
    $('.btn').on('click', function() {
        $(this).css('transform', 'scale(0.98)');
        setTimeout(() => {
            $(this).css('transform', 'scale(1)');
        }, 150);
    });
});
</script>
@endpush
