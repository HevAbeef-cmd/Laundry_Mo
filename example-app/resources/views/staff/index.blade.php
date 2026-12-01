@extends('layouts.app')

@section('title', 'Staff Management')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-person-badge me-2 text-primary"></i>Staff & User Accounts</h3>
        <p class="text-muted mb-0">Manage system access roles, staff members, and account credentials.</p>
    </div>
    <button type="button" class="btn btn-primary fw-semibold w-100 w-sm-auto text-nowrap" id="openCreateStaffBtn">
        <i class="bi bi-person-plus me-1"></i> Add Staff Account
    </button>
</div>

<!-- Mobile Staff Cards -->
<div class="d-md-none d-flex flex-column gap-2 mb-3">
    @foreach($staff as $u)
        <article class="card shadow-sm {{ !$u->active ? 'opacity-75' : '' }}">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <div class="fw-bold fs-6">{{ $u->name }}</div>
                        <div class="small text-muted">{{ $u->email }}</div>
                        @if($u->phone)
                            <div class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $u->phone }}</div>
                        @endif
                    </div>
                    <div class="d-flex flex-column align-items-end gap-1">
                        <span class="badge {{ $u->role === 'owner' ? 'bg-danger' : 'bg-primary' }}">
                            {{ ucfirst($u->role) }}
                        </span>
                        @if($u->active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Deactivated</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                    <button type="button" class="btn btn-sm btn-light border flex-grow-1 btn-edit-staff"
                        data-id="{{ $u->id }}"
                        data-name="{{ $u->name }}"
                        data-email="{{ $u->email }}"
                        data-phone="{{ $u->phone }}"
                        data-role="{{ $u->role }}"
                        data-active="{{ $u->active ? '1' : '0' }}">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    @if($u->id !== auth()->id())
                        <form action="{{ route('staff.toggle', $u) }}" method="POST" class="flex-grow-1">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-light border w-100 {{ $u->active ? 'text-danger' : 'text-success' }}">
                                <i class="bi {{ $u->active ? 'bi-person-x' : 'bi-person-check' }}"></i> {{ $u->active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        <form action="{{ route('staff.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete account for {{ $u->name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Account">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </article>
    @endforeach
</div>

<article class="card shadow-sm">
    <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($staff as $u)
                    <tr class="{{ !$u->active ? 'table-secondary opacity-75' : '' }}">
                        <td class="fw-bold">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->phone ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $u->role === 'owner' ? 'bg-danger' : 'bg-primary' }}">
                                {{ ucfirst($u->role) }}
                            </span>
                        </td>
                        <td>
                            @if($u->active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Deactivated</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $u->created_at->format('M d, Y') }}</td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-light border btn-edit-staff"
                                    data-id="{{ $u->id }}"
                                    data-name="{{ $u->name }}"
                                    data-email="{{ $u->email }}"
                                    data-phone="{{ $u->phone }}"
                                    data-role="{{ $u->role }}"
                                    data-active="{{ $u->active ? '1' : '0' }}"
                                    title="Edit Account">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                @if($u->id !== auth()->id())
                                    <form action="{{ route('staff.toggle', $u) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-light border {{ $u->active ? 'text-danger' : 'text-success' }}"
                                            title="{{ $u->active ? 'Deactivate Account' : 'Activate Account' }}">
                                            <i class="bi {{ $u->active ? 'bi-person-x' : 'bi-person-check' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('staff.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete account for {{ $u->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light border text-danger" title="Delete Account">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($staff->hasPages())
        <div class="card-footer bg-transparent py-3">
            {{ $staff->links('pagination::bootstrap-5') }}
        </div>
    @endif
</article>

<!-- Native Dialog: Create Staff Account -->
<dialog id="createStaffDialog" class="p-0 border-0 rounded-3 shadow-lg" style="max-width: 520px; width: calc(100% - 2rem); overscroll-behavior: contain;">
    <div class="card border-0">
        <form action="{{ route('staff.store') }}" method="POST">
            @csrf
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-person-plus me-1 text-primary"></i> Add Staff Account</h5>
                <button type="button" class="btn-close" onclick="document.getElementById('createStaffDialog').close()" aria-label="Close"></button>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" autocomplete="name" required placeholder="e.g. Maria Santos" autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" autocomplete="email" required placeholder="e.g. maria@laundry.test">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Mobile Phone</label>
                    <input type="tel" name="phone" class="form-control" autocomplete="tel" inputmode="tel" placeholder="e.g. 09171234567">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <option value="staff" selected>Staff (Can create orders, receive payments, update status)</option>
                        <option value="owner">Owner / Administrator (Full system access)</option>
                    </select>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password" required minlength="6" placeholder="Minimum 6 characters">
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex justify-content-end gap-2 py-3">
                <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('createStaffDialog').close()">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm fw-semibold">Create Account</button>
            </div>
        </form>
    </div>
</dialog>

<!-- Native Dialog: Edit Staff Account -->
<dialog id="editStaffDialog" class="p-0 border-0 rounded-3 shadow-lg" style="max-width: 520px; width: calc(100% - 2rem); overscroll-behavior: contain;">
    <div class="card border-0">
        <form id="editStaffForm" method="POST">
            @csrf
            @method('PUT')
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-pencil me-1 text-primary"></i> Edit Account</h5>
                <button type="button" class="btn-close" onclick="document.getElementById('editStaffDialog').close()" aria-label="Close"></button>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editStaffName" class="form-control" autocomplete="name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="editStaffEmail" class="form-control" autocomplete="email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Mobile Phone</label>
                    <input type="tel" name="phone" id="editStaffPhone" class="form-control" autocomplete="tel" inputmode="tel">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                    <select name="role" id="editStaffRole" class="form-select" required>
                        <option value="staff">Staff</option>
                        <option value="owner">Owner / Administrator</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Reset Password (Optional)</label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password" placeholder="Leave blank to keep current password">
                </div>

                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" name="active" value="1" id="editStaffActive">
                    <label class="form-check-label fw-semibold small" for="editStaffActive">Account is Active</label>
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex justify-content-end gap-2 py-3">
                <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('editStaffDialog').close()">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm fw-semibold">Update Account</button>
            </div>
        </form>
    </div>
</dialog>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const createDialog = document.getElementById('createStaffDialog');
    const openCreateBtn = document.getElementById('openCreateStaffBtn');
    if (createDialog && openCreateBtn) {
        openCreateBtn.addEventListener('click', () => createDialog.showModal());
        createDialog.addEventListener('click', (e) => {
            const rect = createDialog.getBoundingClientRect();
            const isInDialog = (rect.top <= e.clientY && e.clientY <= rect.top + rect.height
                && rect.left <= e.clientX && e.clientX <= rect.left + rect.width);
            if (!isInDialog) createDialog.close();
        });
    }

    const editDialog = document.getElementById('editStaffDialog');
    const editForm = document.getElementById('editStaffForm');
    if (editDialog) {
        editDialog.addEventListener('click', (e) => {
            const rect = editDialog.getBoundingClientRect();
            const isInDialog = (rect.top <= e.clientY && e.clientY <= rect.top + rect.height
                && rect.left <= e.clientX && e.clientX <= rect.left + rect.width);
            if (!isInDialog) editDialog.close();
        });
    }

    document.querySelectorAll('.btn-edit-staff').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            editForm.action = `/staff/${id}`;
            document.getElementById('editStaffName').value = this.dataset.name;
            document.getElementById('editStaffEmail').value = this.dataset.email;
            document.getElementById('editStaffPhone').value = this.dataset.phone || '';
            document.getElementById('editStaffRole').value = this.dataset.role;
            document.getElementById('editStaffActive').checked = this.dataset.active === '1';

            if (editDialog) editDialog.showModal();
        });
    });
});
</script>
@endpush
