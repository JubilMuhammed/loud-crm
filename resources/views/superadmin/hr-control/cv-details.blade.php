@extends('layouts.app')

@section('content')
<style>
    /* Inherit/Copy ALL styles from hr.cvs.show.blade.php or ensure they are in a shared CSS file */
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
    
    .detail-container { padding: 32px; background: var(--bg-main); }
    .page-header { margin-bottom: 32px; }
    .page-header h2 { 
        font-size: 32px; font-weight: 800; color: var(--header-color); margin: 0; 
        border-bottom: 3px solid var(--header-color); padding-bottom: 10px; display: inline-block; line-height: 1.1; 
    }
    .breadcrumb-item a { color: var(--primary); text-decoration: none; font-weight: 500; }
    .styled-card { background: var(--bg-card); border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow-md); overflow: hidden; }
    .styled-card-header { padding: 20px 24px; border-bottom: 1px solid var(--border); background: var(--bg-main); display: flex; justify-content: space-between; align-items: center; }
    .styled-card-header h4 { font-size: 18px; font-weight: 600; color: var(--text-primary); margin: 0; display: flex; align-items: center; gap: 8px; }
    .btn-action { border-radius: 8px; font-weight: 500; padding: 8px 16px; transition: var(--transition); box-shadow: var(--shadow-sm); }
    .btn-warning { background-color: #ffc107; border-color: #ffc107; color: var(--text-primary); }
    .btn-success { background-color: #198754; border-color: #198754; color: white; }
    .btn-danger { background-color: #dc3545; border-color: #dc3545; color: white; }
    .styled-card-body { padding: 24px; }
    .styled-card-body h6 { font-size: 14px; font-weight: 600; color: var(--primary); margin-bottom: 10px; border-left: 3px solid var(--primary); padding-left: 10px; }
    .styled-card-body p { font-size: 14px; margin-bottom: 8px; color: var(--text-primary); }
    .styled-card-body strong { color: var(--text-primary); font-weight: 600; min-width: 120px; display: inline-block; }
    .file-preview { border: 1px solid var(--border); border-radius: 8px; overflow: hidden; margin-top: 15px; }
    .badge { font-weight: 600; padding: 6px 10px; border-radius: 6px; font-size: 11px; }
    /* End of copied styles */
</style>

<div class="detail-container">
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('superadmin.hr.index') }}">HR Controls</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $cv->candidate_name }}</li>
            </ol>
        </nav>
        <h2><i class="bi bi-file-person me-2"></i>CV Details: {{ $cv->candidate_name }}</h2>
        {{-- Show who uploaded it --}}
        <p class="text-muted small mt-2">Uploaded by: 
            <a href="{{ route('superadmin.hr.show', $cv->user_id) }}" class="text-secondary text-decoration-none fw-semibold">
                {{ $cv->user->name ?? 'N/A' }} (HR)
            </a>
        </p>
    </div>

    <div class="styled-card">
        <div class="styled-card-header">
            <h4 class="mb-0">{{ $cv->candidate_name }}</h4>
            <div class="d-flex gap-2">
                
                {{-- SuperAdmin Edit Button (Requires superadmin.hr.cv.edit route) --}}
                @if(Auth::user()->canEditCvs())
                <a href="{{ route('superadmin.hr.cv.edit', $cv) }}" class="btn btn-warning btn-action" title="Edit CV">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                @endif
                
                {{-- Download Button (Uses the defined superadmin route) --}}
                @if(Auth::user()->canDownloadCvs())
                <a href="{{ route('superadmin.hr.cv.download', $cv) }}" class="btn btn-success btn-action" title="Download CV">
                    <i class="bi bi-download me-1"></i> Download
                </a>
                @endif
                
                {{-- Delete Button (Requires superadmin.hr.cv.destroy route) --}}
                @if(Auth::user()->canDeleteCvs())
                <form action="{{ route('superadmin.hr.cv.destroy', $cv) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('WARNING: Are you sure you want to delete this CV permanently?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-action" title="Delete CV">
                        <i class="bi bi-trash me-1"></i> Delete
                    </button>
                </form>
                @endif
            </div>
        </div>
        <div class="styled-card-body">
            <div class="row g-4">
                {{-- Candidate Information --}}
                <div class="col-md-6">
                    <h6 class="text-muted">Candidate Information</h6>
                    <p><strong>Name:</strong> {{ $cv->candidate_name }}</p>
                    <p><strong>Email:</strong> {{ $cv->candidate_email ?? 'N/A' }}</p>
                    <p><strong>Phone:</strong> {{ $cv->candidate_phone ?? 'N/A' }}</p>
                    <p><strong>Position Applied:</strong> {{ $cv->position_applied ?? 'N/A' }}</p>
                </div>
                
                {{-- Application Details --}}
                <div class="col-md-6">
                    <h6 class="text-muted">Application Details</h6>
                    <p><strong>Status:</strong> <span class="badge bg-{{ $cv->status_color ?? 'secondary' }}">{{ $cv->status }}</span></p>
                    <p><strong>Application Date:</strong> {{ $cv->application_date ? $cv->application_date->format('M d, Y') : 'N/A' }}</p>
                    <p><strong>File Type:</strong> {{ strtoupper($cv->file_type) }}</p>
                    <p><strong>File Size:</strong> {{ $cv->formatted_file_size ?? 'N/A' }}</p>
                </div>
            </div>

            @if($cv->notes)
            <hr class="my-4">
            <h6 class="text-muted">HR Notes</h6>
            <div class="p-3 rounded" style="background: var(--bg-main); border: 1px solid var(--border);">
                <p class="mb-0">{{ $cv->notes }}</p>
            </div>
            @endif

            <hr class="my-4">
            <h6 class="text-muted">File Preview</h6>
            <div class="file-preview">
                {{-- Use asset('storage/...') for public files --}}
                @if(method_exists($cv, 'isImage') && $cv->isImage())
                    <img src="{{ asset('storage/' . $cv->file_path) }}" class="img-fluid" alt="CV Preview">
                @elseif(method_exists($cv, 'isPdf') && $cv->isPdf())
                   <embed src="{{ route('superadmin.hr.cv.file-view', $cv) }}" type="application/pdf" width="100%" height="800px">
                @else
                    <div class="p-5 text-center text-secondary">
                        <i class="bi bi-file-earmark-bar-graph display-4 mb-3"></i>
                        <p>File type not supported for direct preview. Please use the **Download** button.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection