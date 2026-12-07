@extends('layouts.app')

@section('content')
<style>
    /* Inherited and Extended Styles from layouts.blade.php */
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

    .cv-container { 
        padding: 32px; 
    }
    
    .cv-container .page-header {
        margin-bottom: 32px;
    }

    .cv-container .page-header h2 {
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
    
    .cv-container .page-header h2 i {
        color: var(--header-color);
    }
    
    body.dark-mode .cv-container .page-header h2 {
        color: var(--text-primary);
        border-bottom-color: var(--primary-dark);
    }
    
    body.dark-mode .cv-container .page-header h2 i {
        color: var(--text-primary);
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
    
    .filter-card, .cv-card {
        background: var(--bg-card); 
        border-radius: var(--radius); 
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        margin-bottom: 24px;
    }

    .filter-card {
        padding: 20px;
    }
    
    .cv-card {
        padding: 0;
    }
    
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
    
    .form-control, .form-select {
        border-radius: 8px;
        border-color: var(--border);
        background-color: var(--bg-main);
        color: var(--text-primary);
        padding: 10px 15px;
    }
    
    body.dark-mode .form-control, body.dark-mode .form-select {
        background-color: #0f172a;
        border-color: var(--border);
        color: var(--text-primary);
    }

    .table thead th {
        border-bottom: 1px solid var(--border);
        color: var(--text-secondary);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        background-color: var(--bg-main);
        letter-spacing: 0.5px;
        padding: 15px 10px;
    }
    
    body.dark-mode .table thead th {
         background-color: var(--bg-card);
         color: var(--text-secondary);
    }

    .table-hover tbody tr {
        transition: background-color 0.15s ease-in-out;
    }
    
    .table-hover tbody tr:hover {
        background-color: var(--bg-main);
    }
    
    body.dark-mode .table-hover tbody tr:hover {
        background-color: #1a2434;
    }
    
    .table tbody td {
        color: var(--text-primary);
        vertical-align: middle;
        font-size: 14px;
        padding: 15px 10px;
        border-color: var(--border);
    }

    .table tbody td.ps-4 {
        padding-left: 20px !important;
    }
    
    .table tbody td.pe-4 {
        padding-right: 20px !important;
    }

    .badge {
        font-weight: 600;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 11px;
        text-transform: uppercase;
    }
    
    .d-flex.justify-content-end.gap-1 .btn-sm {
        border-radius: 8px;
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        transition: var(--transition);
        border: 1px solid var(--border);
        background: var(--bg-main);
        color: var(--text-secondary);
    }

    .d-flex.justify-content-end.gap-1 .btn-sm.btn-outline-primary:hover {
        background-color: var(--primary);
        color: white;
        border-color: var(--primary);
    }
    
    .d-flex.justify-content-end.gap-1 .btn-sm.btn-outline-warning:hover {
        background-color: #ffc107;
        color: black;
        border-color: #ffc107;
    }

    .d-flex.justify-content-end.gap-1 .btn-sm.btn-outline-success:hover {
        background-color: #198754;
        color: white;
        border-color: #198754;
    }

    .d-flex.justify-content-end.gap-1 .btn-sm.btn-outline-danger:hover {
        background-color: #dc3545;
        color: white;
        border-color: #dc3545;
    }

    /* Custom Pagination Styles */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 20px;
        flex-wrap: wrap;
    }

    .pagination-wrapper .pagination {
        margin: 0;
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pagination-wrapper .page-item {
        margin: 0;
    }

    .pagination-wrapper .page-link {
        border: 1px solid var(--border);
        border-radius: 8px;
        color: var(--text-primary);
        background-color: var(--bg-main);
        transition: var(--transition);
        padding: 8px 12px;
        font-weight: 500;
        min-width: 40px;
        text-align: center;
    }

    .pagination-wrapper .page-link:hover {
        background-color: var(--primary);
        color: white;
        border-color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .pagination-wrapper .page-item.active .page-link {
        background-color: var(--primary);
        border-color: var(--primary);
        color: white;
        font-weight: 700;
    }

    .pagination-wrapper .page-item.disabled .page-link {
        color: var(--text-secondary);
        background-color: var(--border);
        border-color: var(--border);
        cursor: not-allowed;
        opacity: 0.5;
    }

    /* Arrow Styling */
    .pagination-wrapper .page-link i {
        margin: 0 4px;
        font-size: 14px;
    }

    body.dark-mode .pagination-wrapper .page-link {
        background-color: #1a2434;
        border-color: var(--border);
        color: var(--text-primary);
    }

    body.dark-mode .pagination-wrapper .page-link:hover {
        background-color: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    body.dark-mode .pagination-wrapper .page-item.active .page-link {
        background-color: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    body.dark-mode .pagination-wrapper .page-item.disabled .page-link {
        background-color: #334155;
        border-color: #334155;
    }

    .pagination-info {
        text-align: center;
        color: var(--text-secondary);
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 12px;
    }
    
    @media (max-width: 768px) {
        .cv-container {
            padding: 20px 16px;
        }
        .cv-container .page-header h2 {
            font-size: 24px;
            padding-bottom: 5px;
            border-bottom-width: 2px;
        }
        .col-md-5, .col-md-3, .col-md-2 {
            width: 100%;
        }
        .filter-card .row > div {
            margin-bottom: 8px;
        }
        .pagination-wrapper {
            padding: 16px;
        }
        .pagination-wrapper .page-link {
            padding: 6px 10px;
            min-width: 36px;
            font-size: 13px;
        }
    }
</style>

<div class="cv-container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">All CVs</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4 page-header">
        <h2><i class="bi bi-file-earmark-text me-2"></i>CV Management</h2>
        @if(Auth::user()->canUploadCvs())
        <a href="{{ route('hr.cvs.create') }}" class="btn btn-primary">
            <i class="bi bi-file-earmark-arrow-up me-2"></i>Upload New CV
        </a>
        @endif
    </div>

    <div class="filter-card">
        <form action="{{ route('hr.cvs.index') }}" method="GET" class="row g-3">
            <div class="col-lg-4 col-md-12">
                <input type="text" class="form-control" name="search" 
                        placeholder="Search by name, email, phone, or position..." 
                        value="{{ request('search') }}">
            </div>
            <div class="col-lg-2 col-md-4">
                <select class="form-select" name="status">
                    <option value="All">All Statuses</option>
                    <option value="New" {{ request('status') == 'New' ? 'selected' : '' }}>New</option>
                    <option value="Reviewed" {{ request('status') == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                    <option value="Shortlisted" {{ request('status') == 'Shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                    <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="Interview Scheduled" {{ request('status') == 'Interview Scheduled' ? 'selected' : '' }}>Interview Scheduled</option>
                    <option value="Hired" {{ request('status') == 'Hired' ? 'selected' : '' }}>Hired</option>
                </select>
            </div>
            <!-- ⭐ NEW: Company Filter -->
            <div class="col-lg-2 col-md-4">
                <select class="form-select" name="company">
                    <option value="All">All Companies</option>
                    <option value="Loudimc" {{ request('company') == 'Loudimc' ? 'selected' : '' }}>Loudimc</option>
                    <option value="Dacademy" {{ request('company') == 'Dacademy' ? 'selected' : '' }}>Dacademy</option>
                    <option value="Bizzatom" {{ request('company') == 'Bizzatom' ? 'selected' : '' }}>Bizzatom</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-4">
                <select class="form-select" name="perPage">
                    <option value="15" {{ request('perPage') == 15 ? 'selected' : '' }}>15 per page</option>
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

    <div class="cv-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Candidate</th>
                        <th>Contact</th>
                        <th>Position</th>
                        <th>Company</th>
                        <th>File Type</th>
                        <th>Application Date</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cvs as $index => $cv)
                    <tr>
                        <td class="ps-4">{{ $cvs->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-bold">{{ $cv->candidate_name }}</div>
                        </td>
                        <td>
                            <small class="d-block">{{ $cv->candidate_email ?? 'N/A' }}</small>
                            <small class="text-muted">{{ $cv->candidate_phone ?? 'N/A' }}</small>
                        </td>
                        <td>{{ $cv->position_applied ?? 'N/A' }}</td>
                        <td>
                            @if($cv->company)
                                <span class="badge bg-secondary">{{ $cv->company }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($cv->file_path)
                                @if(method_exists($cv, 'isPdf') && $cv->isPdf())
                                    <span class="badge bg-danger"><i class="bi bi-file-pdf"></i> PDF</span>
                                @elseif(method_exists($cv, 'isImage') && $cv->isImage())
                                    <span class="badge bg-info"><i class="bi bi-file-image"></i> Image</span>
                                @else
                                    <span class="badge bg-secondary">{{ strtoupper($cv->file_type ?? 'N/A') }}</span>
                                @endif
                            @else
                                <span class="text-muted">No File</span>
                            @endif
                        </td>
                        <td>{{ $cv->application_date ? $cv->application_date->format('M d, Y') : 'N/A' }}</td>
                        <td><span class="badge bg-{{ $cv->status_color ?? 'secondary' }}">{{ $cv->status }}</span></td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-1">
                                @if(Auth::user()->canViewCvs())
                                <a href="{{ route('hr.cvs.show', $cv) }}" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @endif
                                
                                @if(Auth::user()->canEditCvs())
                                <a href="{{ route('hr.cvs.edit', $cv) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endif
                                
                                @if(Auth::user()->canDownloadCvs() && $cv->file_path)
                                <a href="{{ route('hr.cvs.download', $cv) }}" class="btn btn-sm btn-outline-success" title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                                @endif
                                
                                @if(Auth::user()->canDeleteCvs())
                                <form action="{{ route('hr.cvs.destroy', $cv) }}" method="POST" class="d-inline"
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
                        <td colspan="9" class="text-center py-4 text-muted">No CVs found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($cvs->hasPages())
        <div class="pagination-wrapper">
            <div style="width: 100%; text-align: center;">
                <!-- Pagination Info -->
                <div class="pagination-info">
                    Showing {{ $cvs->firstItem() ?? 0 }} to {{ $cvs->lastItem() ?? 0 }} of {{ $cvs->total() }} results
                </div>

                <!-- Custom Pagination with Arrows -->
                <ul class="pagination">
                    {{-- Previous Page Link --}}
                    @if ($cvs->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="bi bi-chevron-left"></i>
                                Previous
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $cvs->previousPageUrl() }}" rel="prev">
                                <i class="bi bi-chevron-left"></i>
                                Previous
                            </a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @php
                        $currentPage = $cvs->currentPage();
                        $lastPage = $cvs->lastPage();
                        $onEachSide = 1; // Number of pages to show on each side of current page
                    @endphp

                    {{-- First Page --}}
                    @if ($currentPage > 3)
                        <li class="page-item">
                            <a class="page-link" href="{{ $cvs->url(1) }}">1</a>
                        </li>
                    @endif

                    {{-- Left Ellipsis --}}
                    @if ($currentPage > 4)
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    @endif

                    {{-- Page Numbers Around Current Page --}}
                    @for ($page = max(1, $currentPage - $onEachSide); $page <= min($lastPage, $currentPage + $onEachSide); $page++)
                        @if ($page == $currentPage)
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $cvs->url($page) }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endfor

                    {{-- Right Ellipsis --}}
                    @if ($currentPage < $lastPage - 3)
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    @endif

                    {{-- Last Page --}}
                    @if ($currentPage < $lastPage - 2)
                        <li class="page-item">
                            <a class="page-link" href="{{ $cvs->url($lastPage) }}">{{ $lastPage }}</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection