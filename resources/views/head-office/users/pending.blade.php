@extends('layouts.app')

@section('title', 'Pending Approvals - Head Office')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="page-title mb-1">Pending Approvals</h1>
                <p class="page-subtitle mb-0">Review and approve/reject new user registrations</p>
                <div class="d-flex align-items-center mt-2">
                    <span class="badge bg-warning me-2">
                        <i class="fas fa-user-clock me-1"></i> {{ $users->total() }} Pending
                    </span>
                    <small class="text-muted">
                        <i class="fas fa-calendar-alt me-1"></i> {{ now()->format('F j, Y') }}
                    </small>
                </div>
            </div>
            <div>
                <a href="{{ route('head-office.users.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-users me-2"></i> View All Users
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-custom">
            <div class="card-header-custom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pending User Registrations</h5>
                <div class="d-flex">
                    <form method="GET" action="{{ route('head-office.users.pending') }}" class="d-flex">
                        <div class="input-group input-group-sm me-2" style="width: 200px;">
                            <input type="text" class="form-control" name="search" placeholder="Search..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                        <a href="{{ route('head-office.users.pending') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-redo"></i>
                        </a>
                    </form>
                </div>
            </div>
            <div class="card-body-custom">
                @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Applicant</th>
                                <th>Contact</th>
                                <th>Role</th>
                                <th>Branch</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm bg-light rounded-circle me-2">
                                            @if($user->profile_picture)
                                            <img src="{{ asset('storage/' . $user->profile_picture) }}" class="rounded-circle" style="width: 36px; height: 36px; object-fit: cover;">
                                            @else
                                            <span class="avatar-initials">{{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $user->full_name }}</h6>
                                            <small class="text-muted">@if($user->member_number) ID: {{ $user->member_number }} @endif</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small"><i class="fas fa-envelope me-1 text-muted"></i>{{ $user->email }}</div>
                                    <div class="small"><i class="fas fa-phone me-1 text-muted"></i>{{ $user->phone }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ getRoleColor($user->role) }}">
                                        <i class="fas fa-{{ getRoleIcon($user->role) }} me-1"></i>{{ $user->role_label }}
                                    </span>
                                </td>
                                <td>{{ $user->registeredAtBranch->name ?? 'Online' }}</td>
                                <td>
                                    <div class="small">{{ $user->created_at->format('M d, Y') }}</div>
                                    <div class="text-muted smaller">{{ $user->created_at->diffForHumans() }}</div>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-success" onclick="openActionModal({{ $user->id }}, '{{ $user->full_name }}', 'approve')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger" onclick="openActionModal({{ $user->id }}, '{{ $user->full_name }}', 'reject')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <a href="{{ route('head-office.users.show', $user->id) }}" class="btn btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $users->links() }}</div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5>All Clear!</h5>
                    <p class="text-muted">No pending registrations.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="actionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" id="modalHeader">
                <h5 class="modal-title text-white" id="actionModalLabel text-white">Confirm Action</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="modalMessage"></p>
                <div class="mb-3">
                    <label for="actionNotes" class="form-label">Notes/Remarks</label>
                    <textarea class="form-control" id="actionNotes" rows="3" placeholder="Enter reason or additional info..."></textarea>
                    <div id="notesError" class="text-danger small d-none">Notes are required for rejection.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirmActionButton" class="btn">Confirm</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>

    .table-custom th{
        background-color: rgb(17, 67, 22);
    }
</style>
@endpush

@push('scripts')
<script>
let currentUserAction = {
    userId: null,
    type: null // 'approve' or 'reject'
};

const actionModal = new bootstrap.Modal(document.getElementById('actionModal'));

function openActionModal(userId, userName, type) {
    currentUserAction.userId = userId;
    currentUserAction.type = type;

    const header = document.getElementById('modalHeader');
    const msg = document.getElementById('modalMessage');
    const btn = document.getElementById('confirmActionButton');
    const notesInput = document.getElementById('actionNotes');
    const errorDiv = document.getElementById('notesError');

    // Reset UI
    notesInput.value = '';
    errorDiv.classList.add('d-none');

    if (type === 'approve') {
        header.className = 'modal-header bg-success';
        msg.innerHTML = `Are you sure you want to <strong>approve</strong> registration for <strong>${userName}</strong>?`;
        btn.className = 'btn btn-success';
        btn.innerText = 'Approve User';
    } else {
        header.className = 'modal-header bg-danger';
        msg.innerHTML = `Are you sure you want to <strong>reject</strong> registration for <strong>${userName}</strong>?`;
        btn.className = 'btn btn-danger';
        btn.innerText = 'Reject User';
    }

    actionModal.show();
}

document.getElementById('confirmActionButton').addEventListener('click', function() {
    const notes = document.getElementById('actionNotes').value;
    const errorDiv = document.getElementById('notesError');
    const userId = currentUserAction.userId;
    const type = currentUserAction.type;

    // Validation: Rejection requires notes based on your Controller logic
    if (type === 'reject' && !notes.trim()) {
        errorDiv.classList.remove('d-none');
        return;
    }

    // Disable button to prevent double clicks
    this.disabled = true;
    this.innerText = 'Processing...';

    fetch(`/head-office/users/${userId}/${type}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify({ notes: notes })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            actionModal.hide();
            showToast(`User ${type}d successfully!`, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            throw new Error(data.message || 'Server error');
        }
    })
    .catch(error => {
        showToast(error.message, 'error');
        this.disabled = false;
        this.innerText = 'Confirm';
    });
});

function showToast(message, type = 'info') {
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.className = 'position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }

    const bgColor = type === 'success' ? 'bg-success' : 'bg-danger';
    const toastHtml = `
        <div class="toast show align-items-center text-white ${bgColor} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>`;
    toastContainer.innerHTML = toastHtml;
}
</script>
@endpush
