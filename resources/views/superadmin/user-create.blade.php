@extends('layouts.app')

@section('content')

{{-- INJECTING CUSTOM STYLES from SuperAdmin Dashboard for Consistency --}}
<style>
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
    }

    body.dark-mode {
        --bg-main: #0f172a;
        --bg-card: #1e293b;
        --text-primary: #f1f5f9;
        --text-secondary: #94a3b8;
        --border: #334155;
        --shadow-md: none;
    }
    
    .contacts-container {
        padding: 32px;
        background: var(--bg-main);
        min-height: 100vh;
    }
    
    .page-header {
        margin-bottom: 32px;
    }

    .page-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        letter-spacing: -0.5px;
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
    
    .btn-primary-custom {
        background: var(--primary);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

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
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-list-action:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .btn-list-action.delete:hover {
        background: #ef4444; 
        border-color: #ef4444;
    }

    .form-select-sm {
        font-size: 14px;
        padding: 0.25rem 0.5rem;
    }

    .activity-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }

    .table thead th {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px 20px;
        border: none;
    }
    
    .table tbody tr {
        transition: background-color 0.2s;
        border-bottom: 1px solid var(--border);
    }

    .table tbody td {
        color: var(--text-primary);
        padding: 16px 20px;
        vertical-align: middle;
    }

    @media (max-width: 768px) {
        .table thead { display: none; }
        .table tbody, .table tr, .table td { display: block; width: 100%; }
        .table tr { margin-bottom: 12px; }
        .table td { border: none; position: relative; text-align: right; padding-left: 100px; padding: 10px 16px; }
        .table td:before { 
            content: attr(data-label); position: absolute; left: 10px; width: 90px; padding-right: 10px; 
            white-space: nowrap; font-weight: 600; color: var(--text-secondary); text-align: left;
        }
        .table td:nth-child(1), .table td:nth-child(2) { padding-left: 10px; text-align: left; }
        .table td:nth-child(1):before, .table td:nth-child(2):before { content: none; }
    }

    .toast-container-custom {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
    }

    .toast-custom {
        background-color: var(--primary);
        color: white;
        border: none;
    }

    /* ⭐ NEW: Team Management Button Style ⭐ */
    .btn-team-manage {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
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
                    <li class="breadcrumb-item"><a href="{{ route('users.control') }}">User Control</a></li>
                    <li class="breadcrumb-item active" aria-current="page" style="color: var(--text-secondary);">Create User</li>
                </ol>
            </nav>
            <h2><i class="bi bi-person-plus-fill me-2"></i>Create New User Account</h2>
        </div>
        
        <a href="{{ route('users.control') }}" class="btn btn-primary-custom" style="background: var(--secondary);">
            <i class="bi bi-arrow-left me-1"></i> Back to User Control
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="activity-card p-4">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>

                    <div class="mb-4">
                        <label for="role" class="form-label">User Role</label>
                        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="0" {{ old('role') == 0 ? 'selected' : '' }}>User</option>
                            <option value="1" {{ old('role') == 1 ? 'selected' : '' }}>Admin</option>
                            <option value="3" {{ old('role') == 3 ? 'selected' : '' }}>Team Leader</option> {{-- ⭐ NEW ROLE ⭐ --}}
                            <option value="4" {{ old('role') == 4 ? 'selected' : '' }}>HR</option> {{-- ⭐ ADDED HR ROLE ⭐ --}}
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-check-circle-fill me-2"></i>Create Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection