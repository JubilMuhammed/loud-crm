@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary: #aec736;
        --primary-dark: #8fa82b;
        --bg-main: #f8fafc;
        --bg-card: #ffffff;
        --text-primary: #0f172a;
        --text-secondary: #64748b;
        --border: #e2e8f0;
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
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

    .hr-control-container {
        padding: 32px;
        background: var(--bg-main);
    }

    .page-header h2 {
        font-size: 32px;
        font-weight: 800;
        color: var(--header-color);
        margin: 0 0 32px 0;
        letter-spacing: -0.8px;
        border-bottom: 3px solid var(--header-color);
        padding-bottom: 10px;
        display: inline-block;
        line-height: 1.1;
    }

    .stat-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 24px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
    }

    .stat-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
    }

    .stat-card h6 {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-secondary);
        margin: 0 0 8px 0;
        text-transform: uppercase;
    }

    .stat-card h3 {
        font-size: 32px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .hr-user-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 24px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        transition: var(--transition);
        cursor: pointer;
    }

    .hr-user-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        border-color: var(--primary);
    }

    .hr-user-info h4 {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 8px 0;
    }

    .hr-user-info p {
        font-size: 14px;
        color: var(--text-secondary);
        margin: 0;
    }

    .hr-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-top: 20px;
    }

    .hr-stat-item {
        text-align: center;
        padding: 12px;
        background: var(--bg-main);
        border-radius: 8px;
    }

    .hr-stat-item .value {
        font-size: 24px;
        font-weight: 700;
        color: var(--primary);
    }

    .hr-stat-item .label {
        font-size: 12px;
        color: var(--text-secondary);
        text-transform: uppercase;
    }

    .breadcrumb-item a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .hr-control-container {
            padding: 20px 16px;
        }
        .hr-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="hr-control-container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">HR Controls</li>
        </ol>
    </nav>

    <div class="page-header">
        <h2><i class="bi bi-people-fill me-2"></i>HR Performance Dashboard</h2>
    </div>

    <!-- Overall Statistics -->
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, rgba(174, 199, 54, 0.15), rgba(174, 199, 54, 0.05)); color: var(--primary);">
                    <i class="bi bi-people"></i>
                </div>
                <h6>Total HR Users</h6>
                <h3>{{ $totalStats['total_hr_users'] }}</h3>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(59, 130, 246, 0.05)); color: #3b82f6;">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <h6>Total CVs</h6>
                <h3>{{ $totalStats['total_cvs'] }}</h3>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(34, 197, 94, 0.05)); color: #22c55e;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h6>Hired</h6>
                <h3>{{ $totalStats['hired'] }}</h3>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-card-icon" style="background: linear-gradient(135deg, rgba(251, 146, 60, 0.15), rgba(251, 146, 60, 0.05)); color: #fb923c;">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <h6>Interviews</h6>
                <h3>{{ $totalStats['interviewed'] }}</h3>
            </div>
        </div>
    </div>

    <!-- HR Users List -->
    <div class="row g-4">
        @forelse($hrUsers as $hr)
        <div class="col-lg-6 col-md-12">
            <a href="{{ route('superadmin.hr.show', $hr) }}" class="text-decoration-none">
                <div class="hr-user-card">
                    <div class="hr-user-info">
                        <h4><i class="bi bi-person-badge me-2"></i>{{ $hr->name }}</h4>
                        <p><i class="bi bi-envelope me-2"></i>{{ $hr->email }}</p>
                    </div>
                    
                    <div class="hr-stats">
                        <div class="hr-stat-item">
                            <div class="value">{{ $hr->total_cvs }}</div>
                            <div class="label">Total CVs</div>
                        </div>
                        <div class="hr-stat-item">
                            <div class="value">{{ $hr->shortlisted }}</div>
                            <div class="label">Shortlisted</div>
                        </div>
                        <div class="hr-stat-item">
                            <div class="value">{{ $hr->hired }}</div>
                            <div class="label">Hired</div>
                        </div>
                        <div class="hr-stat-item">
                            <div class="value">{{ $hr->new_cvs }}</div>
                            <div class="label">New</div>
                        </div>
                        <div class="hr-stat-item">
                            <div class="value">{{ $hr->interviewed }}</div>
                            <div class="label">Interviews</div>
                        </div>
                        <div class="hr-stat-item">
                            <div class="value">{{ $hr->rejected }}</div>
                            <div class="label">Rejected</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12">
            <div class="stat-card text-center py-5">
                <i class="bi bi-inbox" style="font-size: 48px; opacity: 0.3; display: block; margin-bottom: 16px;"></i>
                <p class="text-muted">No HR users found in the system</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection