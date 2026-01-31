@extends('layouts.app')

@section('title', 'Branch Operations')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">Branch Operations</h1>
                <p class="page-subtitle mb-0">Process in-person transactions</p>
            </div>
            <div>
                @if($cashDrawer)
                    <span class="badge bg-success me-2">Drawer Open: UGX {{ number_format($cashDrawer->current_balance, 0) }}</span>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#closeDrawerModal">
                        <i class="fas fa-lock me-1"></i> Close Drawer
                    </button>
                @else
                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#openDrawerModal">
                        <i class="fas fa-unlock me-1"></i> Open Drawer
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom text-center">
                <i class="fas fa-money-bill-wave fa-3x text-success mb-3"></i>
                <h4>Quick Deposit</h4>
                <p class="text-muted">Process member deposit</p>
                <a href="{{ route('treasurer.branch.quick.deposit') }}" class="btn btn-success-custom">
                    <i class="fas fa-plus-circle me-2"></i> Start Deposit
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom text-center">
                <i class="fas fa-hand-holding-usd fa-3x text-warning mb-3"></i>
                <h4>Quick Withdrawal</h4>
                <p class="text-muted">Process member withdrawal</p>
                <a href="{{ route('treasurer.branch.quick.withdrawal') }}" class="btn btn-warning">
                    <i class="fas fa-minus-circle me-2"></i> Start Withdrawal
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card-custom h-100">
            <div class="card-body-custom text-center">
                <i class="fas fa-print fa-3x text-info mb-3"></i>
                <h4>Print Receipt</h4>
                <p class="text-muted">Print transaction receipt</p>
                <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#printReceiptModal">
                    <i class="fas fa-print me-2"></i> Print Receipt
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Today's Summary -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <h6 class="text-muted">Today's Deposits</h6>
                <h3 class="text-success">UGX {{ number_format($todayStats['deposits'] ?? 0, 0) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <h6 class="text-muted">Today's Withdrawals</h6>
                <h3 class="text-warning">UGX {{ number_format($todayStats['withdrawals'] ?? 0, 0) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card-custom">
            <div class="card-body-custom text-center">
                <h6 class="text-muted">Transactions Today</h6>
                <h3>{{ $todayStats['transactions'] ?? 0 }}</h3>
            </div>
        </div>
</div>

<div class="col-md-3 mb-3">
    <div class="card-custom">
        <div class="card-body-custom text-center">
            <h6 class="text-muted">Cash in Drawer</h6>
            <h3 class="text-primary">UGX {{ number_format($cashDrawer->current_balance ?? 0, 0) }}</h3>
        </div>
    </div>
</div>
</div>

<!-- Recent Transactions -->
<div class="row">
<div class="col-12">
    <div class="card-custom">
        <div class="card-header-custom">
            <h5 class="mb-0">Recent Branch Transactions</h5>
        </div>
        <div class="card-body-custom">
            @if($recentTransactions->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom table-hover">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Member</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Reference</th>
                            <th>Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTransactions as $transaction)
                        <tr>
                            <td>{{ $transaction->created_at->format('H:i') }}</td>
                            <td>{{ $transaction->user->first_name }} {{ $transaction->user->last_name }}</td>
                            <td>
                                @if($transaction->transaction_type == 'deposit')
                                <span class="badge bg-success">Deposit</span>
                                @else
                                <span class="badge bg-warning">Withdrawal</span>
                                @endif
                            </td>
                            <td class="{{ $transaction->transaction_type == 'deposit' ? 'text-success' : 'text-warning' }}">
                                UGX {{ number_format($transaction->amount, 0) }}
                            </td>
                            <td>
                                <small class="text-muted">{{ $transaction->reference_number }}</small>
                            </td>
                            <td>
                                <a href="{{ route('treasurer.branch.print.receipt', $transaction->reference_number) }}"
                                   target="_blank" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-print"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-exchange-alt fa-2x text-muted mb-3"></i>
                <p class="text-muted">No transactions today</p>
            </div>
            @endif
        </div>
    </div>
</div>
</div>

<!-- Modals -->
@include('treasurer.branch.modals.open-drawer')

{{-- Conditionally include close drawer modal only when drawer is open --}}
@if($cashDrawer)
@include('treasurer.branch.modals.close-drawer', ['cashDrawer' => $cashDrawer])
@endif

@include('treasurer.branch.modals.print-receipt')

{{-- Include success/error messages --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3" style="z-index: 1055;" role="alert">
    <i class="fas fa-check-circle me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show position-fixed top-0 end-0 m-3" style="z-index: 1055;" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i>
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@endsection

@push('styles')
<style>
    .card-custom {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        transition: all 0.3s ease;
        background: white;
    }

    .card-custom:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    .card-body-custom {
        padding: 1.5rem;
    }

    .card-header-custom {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e0e0e0;
        padding: 1rem 1.5rem;
        border-radius: 10px 10px 0 0;
    }

    .btn-success-custom {
        background-color: #28a745;
        border-color: #28a745;
        color: white;
        padding: 0.5rem 1.5rem;
        border-radius: 5px;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-success-custom:hover {
        background-color: #218838;
        border-color: #1e7e34;
        color: white;
        transform: translateY(-1px);
    }

    .table-custom {
        margin-bottom: 0;
    }

    .table-custom th {
        border-top: none;
        font-weight: 600;
        color: #495057;
        background-color: #f8f9fa;
    }

    .table-custom td {
        vertical-align: middle;
    }

    .page-title {
        font-weight: 700;
        color: #2c3e50;
    }

    .page-subtitle {
        color: #6c757d;
        font-size: 0.9rem;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Initialize Select2 for member search if the element exists
        const memberSearch = document.getElementById('memberSearch');
        if (memberSearch) {
            $(memberSearch).select2({
                placeholder: 'Search member...',
                ajax: {
                    url: '{{ route("treasurer.branch.member.lookup") }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                minimumInputLength: 2
            });
        }

        // Form validation for opening drawer
        const openDrawerForm = document.querySelector('#openDrawerModal form');
        if (openDrawerForm) {
            openDrawerForm.addEventListener('submit', function(e) {
                const openingBalance = document.getElementById('opening_balance');
                if (openingBalance && openingBalance.value < 0) {
                    e.preventDefault();
                    alert('Opening balance cannot be negative');
                    openingBalance.focus();
                }
            });
        }

        // Form validation for closing drawer
        const closeDrawerForm = document.querySelector('#closeDrawerModal form');
        if (closeDrawerForm) {
            closeDrawerForm.addEventListener('submit', function(e) {
                const closingBalance = document.getElementById('closing_balance');
                if (closingBalance && closingBalance.value < 0) {
                    e.preventDefault();
                    alert('Closing balance cannot be negative');
                    closingBalance.focus();
                }
            });
        }

        // Print receipt modal handler
        const printReceiptForm = document.getElementById('printReceiptForm');
        if (printReceiptForm) {
            printReceiptForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const reference = document.getElementById('receipt_reference').value.trim();
                if (!reference) {
                    alert('Please enter a transaction reference number');
                    return;
                }

                // Set the form action with the reference
                const url = "{{ route('treasurer.branch.print.receipt', ':reference') }}".replace(':reference', reference);

                // Open in new tab
                window.open(url, '_blank');

                // Close the modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('printReceiptModal'));
                if (modal) {
                    modal.hide();
                }

                // Clear the input
                document.getElementById('receipt_reference').value = '';
            });
        }

        // Real-time drawer balance update (simulated - you would use WebSockets in production)
        function updateDrawerBalance() {
            @if($cashDrawer)
            // In a real application, you would fetch this via AJAX
            // For now, we'll just update the displayed amount
            const drawerBalanceElement = document.querySelector('.badge.bg-success');
            if (drawerBalanceElement) {
                // Extract current number and add a small random amount for demo
                const currentText = drawerBalanceElement.textContent;
                const currentAmount = parseFloat(currentText.replace(/[^0-9.]/g, ''));
                if (!isNaN(currentAmount)) {
                    // This is just for demo - in real app, fetch from server
                    // drawerBalanceElement.textContent = `Drawer Open: UGX ${new Intl.NumberFormat().format(currentAmount)}`;
                }
            }
            @endif
        }

        // Update every 30 seconds
        setInterval(updateDrawerBalance, 30000);

        // Handle modal shown events
        const openDrawerModal = document.getElementById('openDrawerModal');
        if (openDrawerModal) {
            openDrawerModal.addEventListener('shown.bs.modal', function() {
                // Generate new drawer number on modal open
                const drawerNumberInput = document.getElementById('drawer_number');
                if (drawerNumberInput) {
                    const timestamp = Date.now().toString(36);
                    const randomStr = Math.random().toString(36).substr(2, 6).toUpperCase();
                    drawerNumberInput.value = `DRAWER-${timestamp}-${randomStr}`;
                }

                // Focus on opening balance field
                const openingBalanceInput = document.getElementById('opening_balance');
                if (openingBalanceInput) {
                    openingBalanceInput.focus();
                }
            });
        }

        const closeDrawerModal = document.getElementById('closeDrawerModal');
        if (closeDrawerModal) {
            closeDrawerModal.addEventListener('shown.bs.modal', function() {
                // Focus on closing balance field
                const closingBalanceInput = document.getElementById('closing_balance');
                if (closingBalanceInput) {
                    closingBalanceInput.focus();
                    closingBalanceInput.select();
                }
            });
        }

        const printReceiptModal = document.getElementById('printReceiptModal');
        if (printReceiptModal) {
            printReceiptModal.addEventListener('shown.bs.modal', function() {
                // Focus on reference input
                const referenceInput = document.getElementById('receipt_reference');
                if (referenceInput) {
                    referenceInput.focus();
                }
            });
        }
    });
</script>
@endpush
