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
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.3);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.4);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
    }

    body.dark-mode .form-card {
        background-color: var(--bg-card);
        border-color: var(--border);
    }

    body.dark-mode .form-label,
    body.dark-mode .form-control,
    body.dark-mode .form-select,
    body.dark-mode textarea {
        color: var(--text-primary);
    }

    body.dark-mode .form-control,
    body.dark-mode .form-select,
    body.dark-mode textarea {
        background-color: var(--bg-main);
        border-color: var(--border);
    }
    
    .detail-container {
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

    body.dark-mode .page-header h2 {
        color: var(--text-primary);
        border-bottom-color: var(--primary-dark);
    }
    
    .breadcrumb-item a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
    }

    .styled-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }

    .styled-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        background: var(--bg-main);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    body.dark-mode .styled-card-header {
        background: #1a2434;
    }

    .styled-card-header h4 {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-action {
        border-radius: 8px;
        font-weight: 500;
        padding: 8px 16px;
        transition: var(--transition);
        box-shadow: var(--shadow-sm);
    }

    .btn-warning {
        background-color: #ffc107;
        border-color: #ffc107;
        color: var(--text-primary);
    }
    .btn-warning:hover {
        background-color: #e0a800;
        border-color: #e0a800;
        color: var(--text-primary);
        transform: translateY(-1px);
    }

    .btn-success {
        background-color: #198754;
        border-color: #198754;
        color: white;
    }
    .btn-success:hover {
        background-color: #157347;
        border-color: #157347;
        color: white;
        transform: translateY(-1px);
    }

    .styled-card-body {
        padding: 24px;
    }

    .styled-card-body h6 {
        font-size: 14px;
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 10px;
        border-left: 3px solid var(--primary);
        padding-left: 10px;
    }
    
    body.dark-mode .styled-card-body h6 {
         color: var(--text-secondary);
         border-left-color: var(--primary-dark);
    }

    .styled-card-body p {
        font-size: 14px;
        margin-bottom: 8px;
        color: var(--text-primary);
    }
    
    .styled-card-body strong {
        color: var(--text-primary);
        font-weight: 600;
        min-width: 120px;
        display: inline-block;
    }
    
    .file-preview {
        border: 1px solid var(--border);
        border-radius: 8px;
        overflow: hidden;
        margin-top: 15px;
    }
    
    .file-preview img, .file-preview embed {
        border-radius: 8px;
    }

    .badge {
        font-weight: 600;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 11px;
    }
        /* Hide PDF viewer toolbar by cropping it out */
.file-preview embed {
    height: 820px;
    margin-top: -40px;   /* shift upward to hide toolbar */
    overflow: hidden;
}

</style>

<div class="detail-container">
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('hr.cvs.index') }}">CV Management</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $cv->candidate_name }}</li>
            </ol>
        </nav>
        <h2><i class="bi bi-file-person me-2"></i>CV Details: {{ $cv->candidate_name }}</h2>
    </div>

    <div class="styled-card">
        <div class="styled-card-header">
            <h4 class="mb-0">{{ $cv->candidate_name }}</h4>
            <div class="d-flex gap-2">
                @if(Auth::user()->canEditCvs())
                <a href="{{ route('hr.cvs.edit', $cv) }}" class="btn btn-warning btn-action">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                @endif
                @if(Auth::user()->canDownloadCvs() && $cv->file_path)
                <a href="{{ route('hr.cvs.download', $cv) }}" class="btn btn-success btn-action">
                    <i class="bi bi-download me-1"></i> Download
                </a>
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
                    <p><strong>Company:</strong> 
                        @if($cv->company)
                            <span class="badge bg-secondary">{{ $cv->company }}</span>
                        @else
                            N/A
                        @endif
                    </p>
                </div>
                
                {{-- Application Details --}}
                <div class="col-md-6">
                    <h6 class="text-muted">Application Details</h6>
                    <p><strong>Status:</strong> <span class="badge bg-{{ $cv->status_color ?? 'secondary' }}">{{ $cv->status }}</span></p>
                    <p><strong>Application Date:</strong> {{ $cv->application_date ? $cv->application_date->format('M d, Y') : 'N/A' }}</p>
                    @if($cv->file_path)
                    <p><strong>File Type:</strong> {{ strtoupper($cv->file_type) }}</p>
                    <p><strong>File Size:</strong> {{ $cv->formatted_file_size ?? 'N/A' }}</p>
                    @else
                    <p><strong>File:</strong> <span class="text-muted">No file uploaded</span></p>
                    @endif
                </div>
            </div>

            @if($cv->notes)
            <hr class="my-4">
            <h6 class="text-muted">HR Notes</h6>
            <div class="p-3 rounded" style="background: var(--bg-main); border: 1px solid var(--border);">
                <p class="mb-0">{{ $cv->notes }}</p>
            </div>
            @endif

           @if($cv->file_path)
        <hr class="my-4">
        <h6 class="text-muted">File Preview</h6>
        <div class="file-preview">
           @if(method_exists($cv, 'isImage') && $cv->isImage())
    <img src="{{ route('hr.cvs.view', $cv) }}" class="img-fluid" alt="CV Preview">
@elseif(method_exists($cv, 'isPdf') && $cv->isPdf())
    <embed src="{{ route('hr.cvs.view', $cv) }}" type="application/pdf" width="100%" height="800px">
            @else
                <div class="p-5 text-center text-secondary">
                    <i class="bi bi-file-earmark-bar-graph display-4 mb-3"></i>
                    <p>File type not supported for direct preview. Please use the **Download** button.</p>
                </div>
            @endif
        </div>
        @else
            <hr class="my-4">
            <div class="p-5 text-center text-secondary">
                <i class="bi bi-file-earmark-x display-4 mb-3"></i>
                <p>No file has been uploaded for this candidate.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection