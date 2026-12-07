@extends('layouts.app')

@section('content')

{{-- INJECTING CUSTOM STYLES from SuperAdmin Dashboard for Consistency --}}
<style>
    /* Inheriting Root Variables from Main Layout */
    :root {
        --primary: #aec736;
        --primary-dark: #8fa82b;
        --secondary: #1e293b;
        --bg-main: #f8fafc;
        --bg-card: #ffffff;
        --text-primary: #0f172a;
        --text-secondary: #64748b;
        --border: #e2e8f0;
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --radius: 12px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --header-color: #aec736; /* Added for consistency */
    }

    body.dark-mode {
        --bg-main: #0f172a;
        --bg-card: #1e293b;
        --text-primary: #f1f5f9;
        --text-secondary: #94a3b8;
        --border: #334155;
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.4);
    }
    
    .contacts-container {
        padding: 32px;
        background: var(--bg-main);
        min-height: 100vh;
    }
    
    /* === Page Header Matching Dashboard Style === */
    .page-header {
        margin-bottom: 32px;
    }

    .page-header h2 {
        font-size: 32px; /* Adopted Dashboard font size */
        font-weight: 800; /* Bolder look */
        color: var(--header-color);
        margin: 0;
        letter-spacing: -0.8px;
        border-bottom: 3px solid var(--header-color);
        padding-bottom: 10px;
        display: inline-block;
        line-height: 1.1;
    }

    body.dark-mode .page-header h2 {
        color: var(--text-primary);
        border-bottom-color: var(--primary-dark);
    }

    .breadcrumb {
        background: none;
        padding: 0;
        margin-bottom: 8px;
    }

    .breadcrumb-item a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
    }

    .breadcrumb-item a:hover {
        color: var(--primary-dark);
    }
    
    /* Primary Action Button (Create User) */
    .btn-primary-custom {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: var(--shadow-md);
    }
    
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(174, 199, 54, 0.4);
    }

    /* List Action Button (Edit/Delete icons) */
    .btn-list-action {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--bg-main);
        color: var(--text-secondary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        text-decoration: none;
    }

    .btn-list-action:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    .btn-list-action.delete:hover {
        background: #ef4444; 
        border-color: #ef4444;
    }
    
    /* Role Select/Apply Button Styling */
    .form-select-sm {
        font-size: 14px;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        border-color: var(--border);
        background-color: var(--bg-main);
        color: var(--text-primary);
    }
    
    body.dark-mode .form-select-sm {
        background-color: #1a2434;
        color: var(--text-primary);
        border-color: #334155;
    }
    
    .update-role-btn {
        background: var(--primary);
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 13px;
        transition: var(--transition);
    }
    .update-role-btn:hover {
        background: var(--primary-dark);
        transform: scale(1.05);
    }

    /* Card/Table Container */
    .activity-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }

    /* Table Styling */
    .table thead th {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        background: var(--bg-main);
    }
    
    body.dark-mode .table thead th {
        background: var(--bg-card);
    }
    
    .table tbody tr {
        transition: background-color 0.2s;
        border-bottom: 1px solid var(--border);
    }
    
    .table-hover tbody tr:hover {
        background-color: var(--bg-main);
    }
    
    body.dark-mode .table-hover tbody tr:hover {
        background-color: #1a2434;
    }

    .table tbody td {
        color: var(--text-primary);
        padding: 16px 20px;
        vertical-align: middle;
        border-color: var(--border);
    }
    
    .table tbody td.ps-4 { padding-left: 20px !important; }
    .table tbody td.pe-4 { padding-right: 20px !important; }

    /* Mobile Responsiveness for Table */
    @media (max-width: 768px) {
        .page-header h2 { font-size: 24px; }
        .page-header .d-flex { flex-direction: column; align-items: stretch !important; }
        .page-header .d-flex a { margin-bottom: 10px; }

        .table thead { display: none; }
        .table tbody, .table tr, .table td { display: block; width: 100%; }
        .table tr { margin-bottom: 12px; border: 1px solid var(--border); border-radius: var(--radius); }
        .table tbody tr:hover { background-color: transparent !important; }
        
        .table td { border: none; position: relative; text-align: right; padding-left: 100px; padding: 10px 16px; }
        .table td:before { 
            content: attr(data-label); position: absolute; left: 10px; width: 90px; padding-right: 10px; 
            white-space: nowrap; font-weight: 600; color: var(--text-secondary); text-align: left;
            font-size: 13px;
        }
        .table td:nth-child(1), .table td:nth-child(2) { padding-left: 10px; text-align: left; }
        .table td:nth-child(1):before, .table td:nth-child(2):before { content: attr(data-label); display: block; position: relative; width: auto; }
        
        .table td[data-label="Role"] > div { justify-content: flex-end; }
        .table td[data-label="Actions"] { padding-left: 16px; text-align: center; }
        .table td[data-label="Actions"] .d-flex { justify-content: center; }
    }

    /* Toast Styles */
    .toast-container-custom {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
    }
    
    .bg-success { background-color: #198754 !important; }
    .bg-danger { background-color: #dc3545 !important; }
    .bg-info { background-color: #0dcaf0 !important; }
    .bg-primary { background-color: #0d6efd !important; }
    
    .toast.bg-success { background-color: #198754 !important; }
    .toast.bg-danger { background-color: #dc3545 !important; }
    
    /* ⭐ Team Management Button Style (Matching previous instruction) ⭐ */
    .btn-team-manage {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: var(--shadow-md);
    }

    .btn-team-manage:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(102, 126, 234, 0.4);
    }
</style>

<div class="contacts-container">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page" style="color: var(--text-secondary);">User Control</li>
                </ol>
            </nav>
            <h2><i class="bi bi-people-fill me-2"></i>User Account Management</h2>
        </div>
        
        <div class="d-flex gap-2">
            {{-- ⭐ NEW: Team Management Button ⭐ --}}
            <a href="{{ route('users.team-management') }}" class="btn btn-team-manage">
                <i class="bi bi-diagram-3-fill me-1"></i> Manage Teams
            </a>
            
            <a href="{{ route('users.create') }}" class="btn btn-primary-custom">
                <i class="bi bi-person-plus-fill me-1"></i> Create New User
            </a>
        </div>
    </div>

    <div class="activity-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Team</th> {{-- ⭐ NEW COLUMN ⭐ --}}
                            <th>Created On</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            @php
                                $currentRole = $user->role;
                                $roleBadge = $currentRole == 2 ? 'SuperAdmin' : 
                                            ($currentRole == 3 ? 'Team Leader' : 
                                            ($currentRole == 1 ? 'Admin' : 'User'));
                                $roleClass = $currentRole == 2 ? 'danger' : 
                                            ($currentRole == 3 ? 'info' : 
                                            ($currentRole == 1 ? 'success' : 'primary'));
                            @endphp
                            <tr>
                                <td class="ps-4" data-label="ID">{{ $user->id }}</td>
                                <td class="fw-medium" data-label="Name">{{ $user->name }}</td>
                                <td data-label="Email">{{ $user->email }}</td>
                                
                                <td data-label="Role" style="min-width: 250px;">
                                    @if(Auth::id() !== $user->id)
                                        <div class="d-flex align-items-center gap-2">
                                            <select 
                                                class="form-select form-select-sm role-select" 
                                                data-user-id="{{ $user->id }}"
                                                style="width: 140px;"
                                                data-current-role="{{ $currentRole }}"
                                            >
                                                <option value="0" {{ $currentRole == 0 ? 'selected' : '' }}>User</option>
                                                <option value="1" {{ $currentRole == 1 ? 'selected' : '' }}>Admin</option>
                                                <option value="3" {{ $currentRole == 3 ? 'selected' : '' }}>Team Leader</option>
                                                <option value="4" {{ $currentRole == 4 ? 'selected' : '' }}>HR</option> {{-- ⭐ ADDED HR ROLE ⭐ --}}
                                                @if($currentRole == 2)
                                                    <option value="2" selected>SuperAdmin</option>
                                                @endif
                                            </select>
                                            
                                            <button type="button" 
                                                    class="btn btn-sm btn-primary update-role-btn" 
                                                    data-user-id="{{ $user->id }}"
                                                    title="Apply new role">
                                                Apply Role
                                            </button>
                                        </div>
                                    @else
                                        <span class="badge bg-danger">Current User</span>
                                    @endif
                                </td>
                                
                                {{-- ⭐ NEW: Team Information Column ⭐ --}}
                                <td data-label="Team">
                                    @if($user->role == 3) {{-- Assuming Role 3 is Team Leader --}}
                                        {{-- This assumes a teamMembers relationship on User model --}}
                                        <span class="badge text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                            <i class="bi bi-star-fill me-1"></i>Leader of {{ $user->teamMembers->count() }}
                                        </span>
                                    @elseif($user->team_leader_id)
                                        {{-- This assumes a teamLeader relationship on User model --}}
                                        <span class="badge bg-info">
                                            <i class="bi bi-person-check-fill me-1"></i>{{ $user->teamLeader->name ?? 'Unknown' }}
                                        </span>
                                    @else
                                        <span class="text-muted small">No Team</span>
                                    @endif
                                </td>
                                
                                <td data-label="Created On">{{ \Carbon\Carbon::parse($user->created_at)->format('M d, Y') }}</td>
                                
                               <td class="text-end pe-4" data-label="Actions">
    <div class="d-flex justify-content-end gap-2">
        @if(Auth::id() !== $user->id)
            {{-- Change Password Button --}}
            <button type="button" 
                    class="btn-list-action" 
                    onclick="openPasswordModal({{ $user->id }}, '{{ $user->name }}')"
                    title="Change Password">
                <i class="bi bi-key-fill"></i>
            </button>
            
            {{-- Delete Button --}}
            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING! Are you sure you want to delete {{ $user->name }}? This is irreversible.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-list-action delete" title="Delete Account">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        @else
            <span class="text-muted small" style="color: var(--text-secondary) !important;">(N/A)</span>
        @endif
    </div>
</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center p-4 text-muted">No other user accounts found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="toast-container-custom"></div>
{{-- Password Change Modal --}}
<div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: var(--radius);">
            <div class="modal-header" style="border-bottom: 1px solid var(--border);">
                <h5 class="modal-title" id="passwordModalLabel" style="color: var(--text-primary);">
                    <i class="bi bi-key-fill me-2"></i>Change Password
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="passwordChangeForm">
                    <input type="hidden" id="userId" name="user_id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="color: var(--text-primary);">User Name</label>
                        <input type="text" id="userName" class="form-control" readonly style="background: var(--bg-main); color: var(--text-secondary); border-color: var(--border);">
                    </div>
                    
                    <div class="mb-3">
                        <label for="newPassword" class="form-label fw-bold" style="color: var(--text-primary);">
                            New Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control" 
                                   id="newPassword" 
                                   name="password"
                                   required 
                                   minlength="8"
                                   placeholder="Enter new password (min 8 characters)"
                                   style="background: var(--bg-card); color: var(--text-primary); border-color: var(--border);">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('newPassword')">
                                <i class="bi bi-eye-fill" id="newPassword-icon"></i>
                            </button>
                        </div>
                        <small class="text-muted">Minimum 8 characters required</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label fw-bold" style="color: var(--text-primary);">
                            Confirm New Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control" 
                                   id="confirmPassword" 
                                   name="password_confirmation"
                                   required 
                                   minlength="8"
                                   placeholder="Re-enter new password"
                                   style="background: var(--bg-card); color: var(--text-primary); border-color: var(--border);">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirmPassword')">
                                <i class="bi bi-eye-fill" id="confirmPassword-icon"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning d-flex align-items-center" role="alert" style="font-size: 13px;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>
                            The user will need to use this new password on their next login.
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--border);">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary-custom" onclick="submitPasswordChange()">
                    <i class="bi bi-check-circle me-1"></i> Change Password
                </button>
            </div>
        </div>
    </div>
</div>


<script>
function showToast(message, color = 'success') {
    const toastContainer = document.querySelector('.toast-container-custom');
    
    let bgColorClass = `bg-${color}`;
    if (color === 'success') bgColorClass = 'bg-success';
    if (color === 'danger') bgColorClass = 'bg-danger';
    if (color === 'primary') bgColorClass = 'bg-primary';

    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white ${bgColorClass} border-0`;
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    toast.style.marginBottom = '10px';

    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body fw-bold">
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;

    toastContainer.prepend(toast); 
    
    if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
        const bsToast = new bootstrap.Toast(toast, { delay: 4000 });
        bsToast.show();
        toast.addEventListener('hidden.bs.toast', () => { toast.remove(); });
    } else {
        toast.style.opacity = 1;
        setTimeout(() => toast.remove(), 4000);
    }
}

// Password visibility toggle
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('bi-eye-fill');
        icon.classList.add('bi-eye-slash-fill');
    } else {
        field.type = 'password';
        icon.classList.remove('bi-eye-slash-fill');
        icon.classList.add('bi-eye-fill');
    }
}

// Open password change modal
function openPasswordModal(userId, userName) {
    document.getElementById('userId').value = userId;
    document.getElementById('userName').value = userName;
    document.getElementById('newPassword').value = '';
    document.getElementById('confirmPassword').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('passwordModal'));
    modal.show();
}

// Submit password change
function submitPasswordChange() {
    const userId = document.getElementById('userId').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    // Validation
    if (newPassword.length < 8) {
        showToast('Password must be at least 8 characters long', 'danger');
        return;
    }
    
    if (newPassword !== confirmPassword) {
        showToast('Passwords do not match!', 'danger');
        return;
    }
    
    // Send AJAX request
    const routeUrl = window.location.origin + '/users/' + userId + '/change-password';
    
    fetch(routeUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ 
            password: newPassword,
            password_confirmation: confirmPassword
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('passwordModal')).hide();
        } else {
            showToast(data.error || 'Failed to change password', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Network error occurred', 'danger');
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const updateButtons = document.querySelectorAll('.update-role-btn');

    updateButtons.forEach(button => {
        const selectElement = button.closest('td').querySelector('select');
        
        selectElement.setAttribute('data-current-role', selectElement.value); 

        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            const newRole = selectElement.value;
            const routeUrl = window.location.origin + '/users/' + userId + '/update-role'; 
            const originalRole = selectElement.getAttribute('data-current-role');

            if (userId == {{ Auth::id() }}) {
                showToast('You cannot change your own role from this panel.', 'danger');
                return;
            }

            fetch(routeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ role: newRole })
            })
            .then(response => {
                if (!response.ok) {
                    selectElement.value = originalRole; 
                    response.json().then(data => {
                        showToast(data.error || 'Failed to update role.', 'danger');
                    });
                    return;
                }
                return response.json();
            })
            .then(data => {
                if (data && data.success) {
                    const roleText = (newRole == 2 ? 'SuperAdmin' : 
                                     (newRole == 3 ? 'Team Leader' : 
                                     (newRole == 4 ? 'HR' :
                                     (newRole == 1 ? 'Admin' : 'User'))));
                    showToast(`Role updated to ${roleText} successfully!`, 'success');
                    selectElement.setAttribute('data-current-role', newRole);
                    
                    setTimeout(() => location.reload(), 1500); 
                }
            })
            .catch(error => {
                console.error('AJAX Error:', error);
                showToast('A network error occurred while updating the role.', 'danger');
                selectElement.value = originalRole;
            });
        });
    });
});
</script>

@endsection