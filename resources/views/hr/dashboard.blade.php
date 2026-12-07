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

    .dashboard-container {
        padding: 32px;
        background: var(--bg-main);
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

    .stat-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 24px;
        border: 1px solid var(--border);
        transition: var(--transition);
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary);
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

    .stat-card-icon.primary {
        background: linear-gradient(135deg, rgba(174, 199, 54, 0.15), rgba(174, 199, 54, 0.05));
        color: var(--primary);
    }

    .stat-card-icon.info {
        background: linear-gradient(135deg, rgba(251, 146, 60, 0.15), rgba(251, 146, 60, 0.05));
        color: #fb923c;
    }

    .stat-card-icon.success {
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(34, 197, 94, 0.05));
        color: #22c55e;
    }

    .stat-card-icon.blue {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(59, 130, 246, 0.05));
        color: #3b82f6;
    }

    .stat-card h6 {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-secondary);
        margin: 0 0 8px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-card h3 {
        font-size: 32px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .dashboard-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-md);
    }

    .dashboard-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        background: #ffffff6e;
        color: var(--text-primary);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    body.dark-mode .dashboard-card-header {
        background: linear-gradient(90deg, var(--primary-dark) 1%, #1e293b 30%);
    }

    .dashboard-card-header h5 {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dashboard-card-body {
        padding: 0;
        flex: 1;
        overflow-y: auto;
    }

    .dashboard-card-body::-webkit-scrollbar {
        width: 4px;
    }

    .dashboard-card-body::-webkit-scrollbar-thumb {
        background: var(--border);
        border-radius: 2px;
    }

    .table-responsive {
        padding: 0;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: var(--bg-main);
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--border);
        padding: 16px 24px;
    }

    .table tbody td {
        padding: 16px 24px;
        vertical-align: middle;
        border-bottom: 1px solid var(--border);
        color: var(--text-primary);
    }

    .table tbody tr:hover {
        background: var(--bg-main);
    }

    .badge {
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 13px;
        border-radius: 8px;
    }

    .btn-outline-primary {
        border: 1.5px solid var(--primary);
        color: var(--primary);
        transition: var(--transition);
    }

    .btn-outline-primary:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 20px 16px;
        }

        .page-header h2 {
            font-size: 24px;
        }

        .stat-card h3 {
            font-size: 24px;
        }
    }
      /* Primary Button Style */
    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
        transition: var(--transition);
        color: white;
        border-radius: 8px;
        font-weight: 600;
    }
    
    .btn-primary:hover {
        background-color: var(--primary-dark);
        border-color: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="dashboard-container">
    <!-- Page Header -->
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">HR Dashboard</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h2><i class="bi bi-briefcase-fill me-2"></i>HR Dashboard 👋</h2>
               @if(Auth::user()->canUploadCvs())
    <a href="{{ route('hr.cvs.create') }}" class="btn btn-primary">
        <i class="bi bi-file-earmark-arrow-up me-2"></i>Upload CV
    </a>
    @endif

        </div>
    </div>

   <!-- Statistics Cards -->
<div class="row g-4 mb-4">
    {{-- 1️⃣ New Applications --}}
    <div class="col-lg-3 col-md-6">
        <a href="{{ route('hr.cvs.index', ['status' => 'new']) }}" class="stat-card">
            <div class="stat-card-icon blue">
                <i class="bi bi-inbox"></i>
            </div>
            <h6>New Applications</h6>
            <h3>{{ $newCVs }}</h3>
        </a>
    </div>

    {{-- 2️⃣ Interviews Scheduled --}}
    <div class="col-lg-3 col-md-6">
        <a href="{{ route('hr.cvs.index', ['status' => 'interviewed']) }}" class="stat-card">
            <div class="stat-card-icon info">
                <i class="bi bi-calendar-check"></i>
            </div>
            <h6>Interviews Scheduled</h6>
            <h3>{{ $interviewed }}</h3>
        </a>
    </div>

    {{-- 3️⃣ Shortlisted --}}
    <div class="col-lg-3 col-md-6">
        <a href="{{ route('hr.cvs.index', ['status' => 'shortlisted']) }}" class="stat-card">
            <div class="stat-card-icon success">
                <i class="bi bi-star"></i>
            </div>
            <h6>Shortlisted</h6>
            <h3>{{ $shortlisted }}</h3>
        </a>
    </div>

    {{-- 4️⃣ Total CVs --}}
    <div class="col-lg-3 col-md-6">
        <a href="{{ route('hr.cvs.index') }}" class="stat-card">
            <div class="stat-card-icon primary">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <h6>Total CVs</h6>
            <h3>{{ $totalCVs }}</h3>
        </a>
    </div>
</div>

    <!-- Recent CVs Table -->
    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <h5>
                <i class="bi bi-clock-history"></i>
                Recent Applications
            </h5>
            <a href="{{ route('hr.cvs.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="dashboard-card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Candidate Name</th>
                            <th>Position</th>
                            <th>Application Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCVs as $cv)
                        <tr>
                            <td><strong>{{ $cv->candidate_name }}</strong></td>
                            <td>{{ $cv->position_applied ?? 'N/A' }}</td>
                            <td>{{ $cv->application_date ? $cv->application_date->format('M d, Y') : 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $cv->status_color ?? 'secondary' }}">
                                    {{ $cv->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('hr.cvs.show', $cv) }}" 
                                   class="btn btn-sm btn-outline-primary"
                                   title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-inbox" style="font-size: 48px; opacity: 0.3; display: block; margin-bottom: 16px;"></i>
                                <p>No CVs uploaded yet</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection