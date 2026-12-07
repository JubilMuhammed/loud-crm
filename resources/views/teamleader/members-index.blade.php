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

    .team-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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
        position: relative;
        overflow: hidden;
    }

    .stat-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, var(--primary), var(--primary-dark));
        opacity: 0;
        transition: var(--transition);
    }

    .stat-box:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary);
    }

    .stat-box:hover::before {
        opacity: 1;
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
        font-size: 13px;
        font-weight: 600;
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

    .stat-box .stat-name {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-primary);
        margin-top: 4px;
    }

    .team-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        overflow: hidden;
    }

    .team-card-header {
        padding: 24px;
        border-bottom: 1px solid var(--border);
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.05), transparent);
    }

    .team-card-header h4 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Table Styling - Matching Leads Design */
    .team-table {
        width: 100%;
        border-collapse: collapse;
    }

    .team-table thead {
        background:#ffffff;
        border-bottom: 1px solid var(--border);
    }

    .team-table th {
        padding: 16px 20px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        text-align: left;
    }

    .team-table td {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        color: var(--text-primary);
        vertical-align: middle;
    }

    .team-table tbody tr {
        transition: var(--transition);
        cursor: pointer;
    }

    .team-table tbody tr:hover {
        background: var(--bg-main);
    }

    .team-table tbody tr:last-child td {
        border-bottom: none;
    }

    .member-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
        color: white;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        box-shadow: var(--shadow-sm);
    }

    .member-name-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .member-name {
        font-weight: 600;
        color: var(--text-primary);
    }

    .member-meta {
        display: flex;
        gap: 16px;
        font-size: 13px;
        color: var(--text-secondary);
    }

    .member-meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .member-meta-item i {
        color: var(--primary);
        font-size: 14px;
    }

    .action-buttons-group {
        display: flex;
        gap: 6px;
        justify-content: flex-end;
    }

    .action-btn {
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
        cursor: pointer;
        text-decoration: none;
        font-size: 16px;
    }

    .action-btn:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .action-btn.leads:hover {
        background: #3b82f6;
        border-color: #3b82f6;
    }

    .badge-role {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    /* Mobile Cards */
    .member-mobile-list {
        padding: 16px;
    }

    .member-mobile-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 16px;
        border: 1px solid var(--border);
        margin-bottom: 12px;
        transition: var(--transition);
    }

    .member-mobile-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--primary);
    }

    .empty-state {
        padding: 80px 24px;
        text-align: center;
    }

    .empty-state i {
        font-size: 64px;
        opacity: 0.3;
        color: var(--text-secondary);
        margin-bottom: 16px;
        display: block;
    }

    .empty-state h5 {
        color: var(--text-primary);
        margin-bottom: 8px;
        font-weight: 600;
    }

    .empty-state p {
        color: var(--text-secondary);
        margin-bottom: 0;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .team-container {
            padding: 20px 0;
        }

        .page-header {
            padding: 0 16px;
        }

        .team-stats {
            padding: 0 16px;
            grid-template-columns: 1fr;
        }

        .team-card {
            margin: 0 16px;
        }

        .team-table {
            display: none;
        }

        .member-mobile-list {
            display: block;
        }

        .team-card-header {
            padding: 16px;
        }
    }

    @media (min-width: 769px) {
        .member-mobile-list {
            display: none;
        }
    }
</style>

<div class="team-container">
    {{-- Page Header --}}
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Team Members</li>
                </ol>
            </nav>
            <h2>Team Members</h2>
        </div>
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
            <div class="stat-name">{{ $leaderName }}</div>
        </div>
    </div>

    {{-- Team Members Table Card --}}
    <div class="team-card">
        @if($teamMembers->count() > 0)
            {{-- Desktop Table View --}}
            <div class="table-responsive d-none d-md-block">
                <table class="team-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Member Since</th>
                            <th>Role</th>
                            <th style="width: 120px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teamMembers as $member)
                            @php
                                $initials = strtoupper(substr($member->name, 0, 1));
                                $colors = ['#fbbf24','#22c55e','#ef4444','#3b82f6','#8b5cf6','#64748b'];
                                $bgColor = $colors[$loop->index % count($colors)];
                            @endphp
                            <tr>
                                <td><span style="font-weight: 600;">{{ $member->id }}</span></td>
                                <td>
                                    <div class="member-name-cell">
                                        <div class="member-avatar" style="background: {{ $bgColor }};">
                                            {{ $initials }}
                                        </div>
                                        <span class="member-name">{{ $member->name }}</span>
                                    </div>
                                </td>
                                <td style="color: var(--text-secondary); font-size: 14px;">
                                    <i class="bi bi-envelope me-1"></i>{{ $member->email }}
                                </td>
                                <td>
                                    <div class="member-meta">
                                        <div class="member-meta-item">
                                            <i class="bi bi-calendar-plus"></i>
                                            <span>{{ \Carbon\Carbon::parse($member->created_at)->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-role">
                                        <i class="bi bi-person me-1"></i>User
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons-group">
                                        <a href="{{ route('teamleader.member.leads', $member->id) }}" 
                                           class="action-btn leads" 
                                           title="View Leads">
                                            <i class="bi bi-people"></i>
                                        </a>
                                        <a href="{{ route('teamleader.member.contacts', $member->id) }}" 
                                           class="action-btn" 
                                           title="View Contacts">
                                            <i class="bi bi-person-lines-fill"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile List View --}}
            <div class="member-mobile-list">
                @foreach($teamMembers as $member)
                    @php
                        $initials = strtoupper(substr($member->name, 0, 1));
                        $colors = ['#fbbf24','#22c55e','#ef4444','#3b82f6','#8b5cf6','#64748b'];
                        $bgColor = $colors[$loop->index % count($colors)];
                    @endphp
                    <div class="member-mobile-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3 flex-grow-1">
                                <div class="member-avatar" style="background: {{ $bgColor }};">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <div class="member-name">{{ $member->name }}</div>
                                    <span class="badge-role mt-1">
                                        <i class="bi bi-person me-1"></i>User
                                    </span>
                                </div>
                            </div>
                            <span class="text-muted small">ID: {{ $member->id }}</span>
                        </div>
                        
                        <div class="small mb-3" style="color: var(--text-secondary);">
                            <p class="mb-1"><i class="bi bi-envelope me-2"></i>{{ $member->email }}</p>
                            <p class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Joined {{ \Carbon\Carbon::parse($member->created_at)->format('M d, Y') }}</p>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('teamleader.member.leads', $member->id) }}" 
                               class="btn btn-sm" 
                               style="flex: 1; background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border-radius: 8px; padding: 10px; font-weight: 600;">
                                <i class="bi bi-people me-1"></i>View Leads
                            </a>
                            <a href="{{ route('teamleader.member.contacts', $member->id) }}" 
                               class="btn btn-sm" 
                               style="flex: 1; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; border-radius: 8px; padding: 10px; font-weight: 600;">
                                <i class="bi bi-person-lines-fill me-1"></i>View Contacts
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-people"></i>
                <h5>No Team Members Yet</h5>
                <p>You don't have any team members assigned to you yet.<br>
                Contact your SuperAdmin to assign users to your team.</p>
            </div>
        @endif
    </div>
</div>

@endsection