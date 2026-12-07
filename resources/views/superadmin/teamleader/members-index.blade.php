@extends('layouts.app')

@section('content')

<style>
    :root {
        --primary: #aec736;
        --primary-dark: #8fa82b;
        --primary-light: #c5dc5f;
        --secondary: #1e293b;
        --bg-main: #f8fafc;
        --bg-card: #ffffff;
        --text-primary: #0f172a;
        --text-secondary: #64748b;
        --border: #e2e8f0;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --radius: 12px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --header-color: #aec736;
    }

    body.dark-mode {
        --bg-main: #0f172a;
        --bg-card: #1e293b;
        --text-primary: #f1f5f9;
        --text-secondary: #94a3b8;
        --border: #334155;
    }

    .team-container {
        padding: 32px;
        background: var(--bg-main);
        min-height: 100vh;
    }

    .page-header {
        margin-bottom: 32px;
    }

    .page-header h2 {
        font-size: 32px;
        font-weight: 800;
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

    .breadcrumb-item a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
    }

    .breadcrumb-item a:hover {
        color: var(--primary-dark);
    }

    .team-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }

    .team-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .stat-box {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 24px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        transition: var(--transition);
    }

    .stat-box:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary);
    }

    .stat-box-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
        background: linear-gradient(135deg, rgba(174, 199, 54, 0.15), rgba(174, 199, 54, 0.05));
        color: var(--primary);
    }

    .stat-box h6 {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-secondary);
        margin: 0 0 8px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-box h3 {
        font-size: 32px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .member-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 20px;
        border: 1px solid var(--border);
        margin-bottom: 16px;
        transition: var(--transition);
    }

    .member-card:hover {
        transform: translateX(4px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary);
    }

    .member-avatar {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 20px;
        color: white;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        box-shadow: var(--shadow-sm);
    }

    .member-info h5 {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 4px 0;
    }

    .member-info p {
        font-size: 14px;
        color: var(--text-secondary);
        margin: 0;
    }

    .member-meta {
        display: flex;
        gap: 16px;
        margin-top: 12px;
    }

    .member-meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: var(--text-secondary);
    }

    .member-meta-item i {
        color: var(--primary);
    }

    /* ⭐ NEW: Action Buttons Styling ⭐ */
    .member-actions {
        display: flex;
        gap: 8px;
        margin-top: 12px;
    }

    .btn-action {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-leads {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
    }

    .btn-leads:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        color: white;
    }

    .btn-contacts {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
    }

    .btn-contacts:hover {
        background: linear-gradient(135deg, var(--primary-dark), #7a8a24);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(174, 199, 54, 0.4);
        color: white;
    }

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

    .empty-state {
        padding: 64px 32px;
        text-align: center;
        color: var(--text-secondary);
    }

    .empty-state i {
        font-size: 64px;
        opacity: 0.3;
        margin-bottom: 24px;
        display: block;
        color: var(--primary);
    }

    .empty-state h4 {
        color: var(--text-primary);
        margin-bottom: 12px;
    }

    @media (max-width: 768px) {
        .team-container {
            padding: 20px 16px;
        }

        .page-header h2 {
            font-size: 24px;
        }

        .member-card {
            padding: 16px;
        }

        .member-meta {
            flex-direction: column;
            gap: 8px;
        }

        .member-actions {
            flex-direction: column;
        }

        .btn-action {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="team-container">
    {{-- Page Header --}}
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page" style="color: var(--text-secondary);">Team Members</li>
            </ol>
        </nav>
        <h2><i class="bi bi-people-fill me-2"></i>My Team Members</h2>
    </div>

    {{-- Team Statistics --}}
    <div class="team-stats">
        <div class="stat-box">
            <div class="stat-box-icon">
                <i class="bi bi-people"></i>
            </div>
            <h6>Total Members</h6>
            <h3>{{ $teamMembers->count() }}</h3>
        </div>

        <div class="stat-box">
            <div class="stat-box-icon">
                <i class="bi bi-person-check"></i>
            </div>
            <h6>Team Leader</h6>
            <h3 style="font-size: 20px; margin-top: 8px;">{{ $leaderName }}</h3>
        </div>
    </div>

    {{-- Team Members List --}}
    <div class="team-card">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0" style="color: var(--text-primary); font-weight: 600;">
                    <i class="bi bi-list-ul me-2"></i>Team Member Directory
                </h4>
            </div>

            @if($teamMembers->count() > 0)
                @foreach($teamMembers as $member)
                    <div class="member-card">
                        <div class="d-flex align-items-start">
                            {{-- Avatar --}}
                            <div class="member-avatar">
                                {{ strtoupper(substr($member->name, 0, 1)) }}
                            </div>

                            {{-- Member Info --}}
                            <div class="flex-grow-1 ms-3">
                                <div class="member-info">
                                    <h5>{{ $member->name }}</h5>
                                    <p>{{ $member->email }}</p>
                                </div>

                                <div class="member-meta">
                                    <div class="member-meta-item">
                                        <i class="bi bi-calendar-plus"></i>
                                        <span>Joined {{ \Carbon\Carbon::parse($member->created_at)->format('M d, Y') }}</span>
                                    </div>
                                    <div class="member-meta-item">
                                        <i class="bi bi-person-badge"></i>
                                        <span>ID: {{ $member->id }}</span>
                                    </div>
                                </div>

                                {{-- ⭐ NEW: Action Buttons ⭐ --}}
                                <div class="member-actions">
                                    <a href="{{ route('teamleader.member.leads', $member->id) }}" class="btn-action btn-leads">
                                        <i class="bi bi-people"></i>
                                        View Leads
                                    </a>
                                    <a href="{{ route('teamleader.member.contacts', $member->id) }}" class="btn-action btn-contacts">
                                        <i class="bi bi-person-lines-fill"></i>
                                        View Contacts
                                    </a>
                                </div>
                            </div>

                            {{-- Role Badge --}}
                            <div class="ms-3">
                                <span class="badge bg-info text-white px-3 py-2" style="font-size: 13px;">
                                    <i class="bi bi-person me-1"></i>User
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <i class="bi bi-people"></i>
                    <h4>No Team Members Yet</h4>
                    <p>You don't have any team members assigned to you yet.<br>
                    Contact your SuperAdmin to assign users to your team.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection