@extends('layouts.app')

@section('title', 'Generate Statement - ' . $user->full_name)

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('head-office.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('head-office.savings.index') }}">Savings</a></li>
                <li class="breadcrumb-item active" aria-current="page">Generate Statement</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="mb-0">
                    <i class="fas fa-file-invoice me-2"></i>Generate Savings Statement
                </h5>
            </div>
            <div class="card-body-custom">
                <!-- Member Info -->
                <div class="alert alert-info mb-4">
                    <div class="d-flex">
                        <div class="me-3">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="alert-heading">{{ $user->full_name }}</h6>
                            <div class="small">
                                <div>Member Number: {{ $user->member_number ?? 'N/A' }}</div>
                                <div>Phone: {{ $user->phone ?? 'N/A' }}</div>
                                <div>Email: {{ $user->email ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statement Form -->
                <form action="{{ route('head-office.savings.generate-statement', $user->id) }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Start Date *</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                       id="start_date" name="start_date"
                                       value="{{ old('start_date', now()->subMonth()->format('Y-m-d')) }}"
                                       required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">End Date *</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                       id="end_date" name="end_date"
                                       value="{{ old('end_date', now()->format('Y-m-d')) }}"
                                       required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Statement Format *</label>
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="format"
                                           id="format_pdf" value="pdf" checked>
                                    <label class="form-check-label" for="format_pdf">
                                        <i class="fas fa-file-pdf text-danger me-1"></i> PDF Download
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="format"
                                           id="format_email" value="email"
                                           {{ old('format') == 'email' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="format_email">
                                        <i class="fas fa-envelope text-primary me-1"></i> Email Statement
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="format"
                                           id="format_print" value="print">
                                    <label class="form-check-label" for="format_print">
                                        <i class="fas fa-print text-secondary me-1"></i> Print
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email Options (Conditional) -->
                    <div id="emailOptions" class="mb-3" style="display: none;">
                        <div class="alert alert-warning">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="send_to_member"
                                       id="send_to_member" checked>
                                <label class="form-check-label" for="send_to_member">
                                    Send to member's email: <strong>{{ $user->email ?? 'No email registered' }}</strong>
                                </label>
                            </div>
                            <div class="mb-2">
                                <label for="additional_email" class="form-label small">Additional Email (optional)</label>
                                <input type="email" class="form-control form-control-sm"
                                       id="additional_email" name="additional_email"
                                       placeholder="Enter additional email address">
                            </div>
                            <div>
                                <label for="email_notes" class="form-label small">Email Message (optional)</label>
                                <textarea class="form-control form-control-sm" id="email_notes"
                                          name="email_notes" rows="2"
                                          placeholder="Add a custom message to the email..."></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label">Additional Notes (optional)</label>
                        <textarea class="form-control" id="notes" name="notes"
                                  rows="3" placeholder="Add any notes for the statement...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-file-download me-1"></i> Generate Statement
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Recent Statements -->
        @if($user->savings()->count() > 0)
        <div class="card-custom mt-4">
            <div class="card-header-custom">
                <h6 class="mb-0">
                    <i class="fas fa-history me-2"></i>Recent Statements
                </h6>
            </div>
            <div class="card-body-custom">
                <div class="alert alert-light mb-0">
                    <p class="mb-2"><strong>Statement Summary:</strong></p>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="small text-muted">Total Transactions</div>
                            <div class="fw-bold">{{ $user->savings()->count() }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="small text-muted">Total Deposits</div>
                            <div class="fw-bold text-success">
                                {{ number_format($user->savings()->where('transaction_type', 'deposit')->sum('amount')) }}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="small text-muted">Total Withdrawals</div>
                            <div class="fw-bold text-danger">
                                {{ number_format($user->savings()->where('transaction_type', 'withdrawal')->sum('amount')) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Show/hide email options based on format selection
        $('input[name="format"]').change(function() {
            if ($(this).val() === 'email') {
                $('#emailOptions').slideDown();
            } else {
                $('#emailOptions').slideUp();
            }
        });

        // Trigger change on page load
        $('input[name="format"]:checked').trigger('change');

        // Set max date for end date
        $('#start_date, #end_date').change(function() {
            var startDate = $('#start_date').val();
            var endDate = $('#end_date').val();

            if (startDate && endDate && new Date(startDate) > new Date(endDate)) {
                alert('Start date cannot be after end date!');
                $(this).val('');
            }
        });

        // Set default dates (last 30 days)
        var today = new Date();
        var lastMonth = new Date();
        lastMonth.setMonth(lastMonth.getMonth() - 1);

        $('#end_date').val(today.toISOString().split('T')[0]);
        $('#start_date').val(lastMonth.toISOString().split('T')[0]);
    });
</script>
@endpush
