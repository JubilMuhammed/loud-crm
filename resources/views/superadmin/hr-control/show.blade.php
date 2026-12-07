@extends('layouts.app')

@section('content')
<style>
    /* Inherit main variables */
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

    .performance-container {
        padding: 32px;
        background: var(--bg-main);
    }

    .page-header h2 {
        font-size: 32px;
        font-weight: 800;
        color: var(--header-color);
        margin: 0 0 8px 0;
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

    .dashboard-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }

    .dashboard-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        background: var(--bg-main);
    }

    .dashboard-card-header h5 {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
    }

    .table thead th {
        background: var(--bg-main);
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        padding: 16px 24px;
    }

    .table tbody td {
        padding: 16px 24px;
        color: var(--text-primary);
        border-color: var(--border);
    }

    .table tbody tr:hover {
        background: var(--bg-main);
    }

    .badge {
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
    }
    
    /* Filter Card Styling */
    .filter-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        padding: 20px;
        margin-bottom: 24px;
    }
    .form-control, .form-select, .btn-primary {
        border-radius: 8px;
    }
    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
        color: white;
    }
    .btn-primary:hover {
        background-color: var(--primary-dark);
        border-color: var(--primary-dark);
    }
</style>

<div class="performance-container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('superadmin.hr.index') }}">HR Controls</a></li>
            <li class="breadcrumb-item active">{{ $user->name }}</li>
        </ol>
    </nav>

    <div class="page-header mb-4">
        <h2><i class="bi bi-person-badge me-2"></i>{{ $user->name }}'s Performance</h2>
        <p class="text-muted mb-0"><i class="bi bi-envelope me-2"></i>{{ $user->email }}</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <h6 class="text-muted text-uppercase" style="font-size: 14px;">Total CVs</h6>
                <h3 class="fw-bold" style="color: var(--primary);">{{ $stats['total_cvs'] }}</h3>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <h6 class="text-muted text-uppercase" style="font-size: 14px;">Shortlisted</h6>
                <h3 class="fw-bold" style="color: #22c55e;">{{ $stats['shortlisted'] }}</h3>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <h6 class="text-muted text-uppercase" style="font-size: 14px;">Interviewed</h6>
                <h3 class="fw-bold" style="color: #fb923c;">{{ $stats['interviewed'] }}</h3>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <h6 class="text-muted text-uppercase" style="font-size: 14px;">Hired</h6>
                <h3 class="fw-bold" style="color: #3b82f6;">{{ $stats['hired'] }}</h3>
            </div>
        </div>
    </div>
    
    <div class="filter-card">
        {{-- The route is 'superadmin.hr.show' which expects the User object ($user) --}}
        <form action="{{ route('superadmin.hr.show', $user) }}" method="GET" class="row g-3">
            <div class="col-lg-5 col-md-12">
                <input type="text" class="form-control" name="search" 
                        placeholder="Search by name, email, phone, or position..." 
                        value="{{ request('search') }}">
            </div>
            <div class="col-lg-3 col-md-4">
                <select class="form-select" name="status">
                    <option value="All">All Statuses</option>
                    {{-- Status options. Using the same statuses as your HR controller. --}}
                    @php
                        $statuses = ['New', 'Reviewed', 'Shortlisted', 'Rejected', 'Interview Scheduled', 'Hired'];
                    @endphp
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-4">
                <select class="form-select" name="perPage">
                    <option value="15" {{ request('perPage', 15) == 15 ? 'selected' : '' }}>15 per page</option>
                    <option value="30" {{ request('perPage') == 30 ? 'selected' : '' }}>30 per page</option>
                    <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50 per page</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <div class="dashboard-card">
        <div class="dashboard-card-header">
            <h5><i class="bi bi-file-earmark-text me-2"></i>All CVs Managed ({{ $cvs->total() }} Total)</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Candidate</th>
                        <th>Contact</th>
                        <th>Position</th>
                        <th>Application Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cvs as $cv)
                    <tr>
                        <td><strong>{{ $cv->candidate_name }}</strong></td>
                        <td>
                            <small class="d-block">{{ $cv->candidate_email ?? 'N/A' }}</small>
                            <small class="text-muted">{{ $cv->candidate_phone ?? 'N/A' }}</small>
                        </td>
                        <td>{{ $cv->position_applied ?? 'N/A' }}</td>
                        <td>{{ $cv->application_date ? $cv->application_date->format('M d, Y') : 'N/A' }}</td>
                        <td>
                            <span class="badge bg-{{ $cv->status_color ?? 'secondary' }}">{{ $cv->status }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                {{-- VIEW CV --}}
                                <a href="{{ route('superadmin.hr.cv.view', $cv) }}" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                {{-- EDIT CV --}}
                                @if(Auth::user()->canEditCvs())
                                <a href="{{ route('superadmin.hr.cv.edit', $cv) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endif
                                {{-- DOWNLOAD CV --}}
                                @if(Auth::user()->canDownloadCvs())
                                <a href="{{ route('superadmin.hr.cv.download', $cv) }}" class="btn btn-sm btn-outline-success" title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                                @endif
                                {{-- DELETE CV --}}
                                @if(Auth::user()->canDeleteCvs())
                                <form action="{{ route('superadmin.hr.cv.destroy', $cv) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this CV?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No CVs match the current filter criteria for this HR user.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination (Includes filter parameters) --}}
        @if($cvs->hasPages())
        <div class="p-3">
            {{ $cvs->appends(request()->except('page'))->links() }}
        </div>
        @endif
    </div>
</div>
@endsection