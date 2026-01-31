{{-- resources/views/member/contributions/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Transaction Details')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Transaction Details</h5>
                <div>
                    <a href="{{ route('member.savings.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body-custom">
                <!-- Status Badge -->
                <div class="text-center mb-4">
                    @if($saving->status == 'verified')
                    <span class="badge bg-success p-2 px-4">
                        <i class="fas fa-check-circle me-2"></i> VERIFIED
                    </span>
                    @elseif($saving->status == 'pending')
                    <span class="badge bg-warning p-2 px-4">
                        <i class="fas fa-clock me-2"></i> PENDING
                    </span>
                    @else
                    <span class="badge bg-danger p-2 px-4">
                        <i class="fas fa-times-circle me-2"></i> REJECTED
                    </span>
                    @endif
                </div>

                <!-- Transaction Details -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="info-card mb-3">
                            <small class="text-muted">Transaction Type</small>
                            <h5>
                                @if($saving->transaction_type == 'deposit')
                                <i class="fas fa-plus-circle text-success me-2"></i> Deposit
                                @else
                                <i class="fas fa-minus-circle text-warning me-2"></i> Withdrawal
                                @endif
                            </h5>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card mb-3">
                            <small class="text-muted">Amount</small>
                            <h3 class="{{ $saving->transaction_type == 'deposit' ? 'text-success' : 'text-danger' }}">
                                UGX {{ number_format($saving->amount, 0) }}
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Detailed Information -->
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="30%">Reference Number</th>
                                <td>{{ $saving->reference_number }}</td>
                            </tr>
                            <tr>
                                <th>Transaction Date</th>
                                <td>{{ $saving->transaction_date->format('F d, Y') }}</td>
                            </tr>
                            <tr>
                                <th>Payment Method</th>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ ucfirst(str_replace('_', ' ', $saving->payment_method)) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $saving->description ?? 'No description provided' }}</td>
                            </tr>
                            <tr>
                                <th>Submitted On</th>
                                <td>{{ $saving->created_at->format('F d, Y h:i A') }}</td>
                            </tr>

                            @if($saving->status == 'verified' || $saving->status == 'rejected')
                            <tr>
                                <th>{{ $saving->status == 'verified' ? 'Verified On' : 'Rejected On' }}</th>
                                <td>{{ $saving->verified_at?->format('F d, Y h:i A') ?? $saving->updated_at->format('F d, Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>{{ $saving->status == 'verified' ? 'Verified By' : 'Rejected By' }}</th>
                                <td>
                                    @if($saving->verifiedBy)
                                    {{ $saving->verifiedBy->name }}
                                    @else
                                    <span class="text-muted">System</span>
                                    @endif
                                </td>
                            </tr>
                            @endif

                            @if($saving->status == 'rejected' && $saving->rejection_reason)
                            <tr>
                                <th>Rejection Reason</th>
                                <td class="text-danger">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    {{ $saving->rejection_reason }}
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- Actions -->
                <div class="mt-4">
                    @if($saving->status == 'pending')
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        This request is pending approval by the treasurer.
                        You may cancel it if needed.
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('member.savings.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to List
                        </a>
                        <button type="button" class="btn btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#cancelModal">
                            <i class="fas fa-times me-2"></i> Cancel Request
                        </button>
                    </div>
                    @else
                    <div class="text-center">
                        <a href="{{ route('member.savings.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Contributions
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Print Button -->
        @if($saving->status == 'verified')
        <div class="card-custom mt-4">
            <div class="card-body-custom text-center">
                <button onclick="window.print()" class="btn btn-outline-primary">
                    <i class="fas fa-print me-2"></i> Print Receipt
                </button>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Cancel Modal -->
@if($saving->status == 'pending')
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to cancel this {{ $saving->transaction_type }} request?</p>
                <div class="alert alert-info">
                    <strong>Details:</strong><br>
                    Amount: UGX {{ number_format($saving->amount, 0) }}<br>
                    Date: {{ $saving->transaction_date->format('M d, Y') }}<br>
                    Reference: {{ $saving->reference_number }}
                </div>
                <p class="text-danger">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    This action cannot be undone.
                </p>
            </div>
            <div class="modal-footer">
                <form action="{{ route('member.savings.destroy', $saving) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Keep It</button>
                    <button type="submit" class="btn btn-danger">Yes, Cancel Request</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<style>
    @media print {
        .card-header-custom, .btn, .modal {
            display: none !important;
        }
        .card-custom {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endsection
