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

    .profile-container {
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

    .profile-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .profile-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        padding: 40px 32px;
        color: white;
        display: flex;
        align-items: center;
        gap: 24px;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        border: 4px solid rgba(255, 255, 255, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .profile-info h3 {
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 8px 0;
    }

    .profile-role {
        font-size: 14px;
        opacity: 0.9;
        margin: 0;
    }

    .profile-details {
        padding: 32px;
    }

    .detail-row {
        display: flex;
        padding: 16px 0;
        border-bottom: 1px solid var(--border);
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: var(--text-secondary);
        width: 180px;
        flex-shrink: 0;
    }

    .detail-value {
        color: var(--text-primary);
        font-weight: 500;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        padding: 32px;
    }

    .stat-card {
        background: var(--bg-main);
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        transition: var(--transition);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    .stat-value {
        font-size: 32px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 8px;
    }

    .stat-label {
        font-size: 14px;
        color: var(--text-secondary);
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .profile-container {
            padding: 20px 16px;
        }

        .profile-header {
            flex-direction: column;
            text-align: center;
            padding: 32px 20px;
        }

        .profile-details {
            padding: 20px;
        }

        .detail-row {
            flex-direction: column;
            gap: 8px;
        }

        .detail-label {
            width: auto;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            padding: 20px;
        }
    }
</style>

<div class="profile-container">
    {{-- Page Header --}}
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Profile</li>
            </ol>
        </nav>
        <h2>My Profile</h2>
    </div>

    {{-- Profile Card --}}
    <div class="profile-card">
        {{-- Profile Header with Avatar --}}
        <div class="profile-header">
            <div class="profile-avatar">
                @php
                    $initials = strtoupper(substr($user->name, 0, 1)) . 
                                (strpos($user->name, ' ') !== false ? strtoupper(substr($user->name, strpos($user->name, ' ') + 1, 1)) : '');
                @endphp
                {{ $initials }}
            </div>
            <div class="profile-info">
                <h3>{{ $user->name }}</h3>
                <p class="profile-role">
                    @if($user->role == 2)
                        Super Administrator
                    @elseif($user->role == 1)
                        Administrator
                    @elseif($user->role == 3)
                        Team Leader
                    @elseif($user->role == 4)
                        HR Manager
                    @else
                        User
                    @endif
                </p>
            </div>
        </div>

        {{-- Profile Details --}}
        <div class="profile-details">
            <div class="detail-row">
                <div class="detail-label"><i class="bi bi-envelope me-2"></i>Email Address</div>
                <div class="detail-value">{{ $user->email }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label"><i class="bi bi-calendar me-2"></i>Member Since</div>
                <div class="detail-value">{{ $user->created_at->format('F d, Y') }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label"><i class="bi bi-clock me-2"></i>Last Updated</div>
                <div class="detail-value">{{ $user->updated_at->diffForHumans() }}</div>
            </div>
        </div>
    </div>

    {{-- Statistics Card --}}
    <div class="profile-card">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $contactsCount ?? 0 }}</div>
                <div class="stat-label">Contacts Created</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $leadsCount ?? 0 }}</div>
                <div class="stat-label">Leads Created</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $activitiesCount ?? 0 }}</div>
                <div class="stat-label">Total Activities</div>
            </div>
        </div>
    </div>
</div>

@endsection
