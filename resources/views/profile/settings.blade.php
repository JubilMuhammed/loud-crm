@extends('layouts.app')

@section('content')

{{-- Custom styles matching CRM design --}}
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
    }

    .settings-container {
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

    .settings-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .card-header {
        padding: 24px 32px;
        border-bottom: 1px solid var(--border);
    }

    .card-header h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 8px 0;
    }

    .card-header p {
        font-size: 14px;
        color: var(--text-secondary);
        margin: 0;
    }

    .card-body {
        padding: 32px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        font-size: 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        transition: var(--transition);
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
    }

    .btn-save {
        background: var(--primary);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        transition: var(--transition);
        cursor: pointer;
    }

    .btn-save:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .btn-save:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .invalid-feedback {
        color: #ef4444;
        font-size: 13px;
        margin-top: 6px;
        display: block;
    }

    @media (max-width: 768px) {
        .settings-container {
            padding: 20px 16px;
        }

        .card-header, .card-body {
            padding: 20px;
        }
    }
</style>

<div class="settings-container">
    {{-- Page Header --}}
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Settings</li>
            </ol>
        </nav>
        <h2>Account Settings</h2>
    </div>

    {{-- Success Messages --}}
    @if (session('status') === 'profile-updated')
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>Profile updated successfully!
        </div>
    @endif

    @if (session('status') === 'password-updated')
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>Password updated successfully!
        </div>
    @endif

    {{-- Profile Information Card --}}
    <div class="settings-card">
        <div class="card-header">
            <h3><i class="bi bi-person me-2"></i>Profile Information</h3>
            <p>Update your account name and email address.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $user->name) }}" 
                           required 
                           autofocus>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email', $user->email) }}" 
                           required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-save">
                    <i class="bi bi-check-lg me-2"></i>Save Changes
                </button>
            </form>
        </div>
    </div>

    {{-- Password Update Card --}}
    <div class="settings-card">
        <div class="card-header">
            <h3><i class="bi bi-shield-lock me-2"></i>Update Password</h3>
            <p>Ensure your account is using a long, random password to stay secure.</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input type="password" 
                           id="current_password" 
                           name="current_password" 
                           class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" 
                           required>
                    @error('current_password', 'updatePassword')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">New Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-control @error('password', 'updatePassword') is-invalid @enderror" 
                           required>
                    @error('password', 'updatePassword')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" 
                           required>
                    @error('password_confirmation', 'updatePassword')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-save">
                    <i class="bi bi-shield-check me-2"></i>Update Password
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
