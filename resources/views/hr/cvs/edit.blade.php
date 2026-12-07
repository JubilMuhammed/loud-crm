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

    .page-container {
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

    .form-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        padding: 32px;
        box-shadow: var(--shadow-md);
        max-width: 900px;
        margin: 0 auto;
    }

    .form-card h3 {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-control,
    .form-select {
        border: 1.5px solid var(--border);
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 14px;
        transition: var(--transition);
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        outline: none;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: var(--transition);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
        background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    }

    .btn-secondary {
        background: var(--bg-main);
        color: var(--text-secondary);
        border: 1px solid var(--border);
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 500;
        transition: var(--transition);
    }

    .btn-secondary:hover {
        background: var(--border);
        color: var(--text-primary);
    }

    .text-danger {
        color: #ef4444 !important;
    }

    .invalid-feedback {
        color: #ef4444;
        font-size: 13px;
        margin-top: 4px;
    }

    .is-invalid {
        border-color: #ef4444 !important;
    }

    .mb-3 {
        margin-bottom: 24px;
    }

    @media (max-width: 768px) {
        .page-container {
            padding: 20px 16px;
        }

        .page-header h2 {
            font-size: 24px;
        }

        .form-card {
            padding: 24px 16px;
        }
    }
    .file-upload-area {
    border: 2px dashed var(--border);
    border-radius: var(--radius);
    padding: 48px 32px;
    text-align: center;
    transition: var(--transition);
    cursor: pointer;
    background: var(--bg-card);
}

.file-upload-area:hover {
    border-color: var(--primary);
    background: rgba(174, 199, 54, 0.05);
}

.file-upload-area.dragover {
    border-color: var(--primary);
    background: rgba(174, 199, 54, 0.1);
    transform: scale(1.02);
}

.file-upload-area i {
    font-size: 48px;
    color: var(--primary);
    margin-bottom: 16px;
    display: block;
}

.file-upload-area p {
    margin: 0;
    color: var(--text-primary);
}

.file-upload-area .text-muted {
    color: var(--text-secondary) !important;
    font-size: 13px;
}

#fileInfo {
    margin-top: 16px;
}

#fileInfo .badge {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
}
</style>

<div class="page-container">
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('hr.cvs.index') }}">CVs</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
        <h2>Edit CV</h2>
    </div>

    <div class="form-card">
        <h3>
            <i class="bi bi-pencil-square"></i>
            Update Candidate: {{ $cv->candidate_name }}
        </h3>

        <form action="{{ route('hr.cvs.update', $cv) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Candidate Name -->
                <div class="col-md-6 mb-3">
                    <label for="candidate_name" class="form-label">
                        Candidate Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           class="form-control @error('candidate_name') is-invalid @enderror" 
                           id="candidate_name"
                           name="candidate_name" 
                           value="{{ old('candidate_name', $cv->candidate_name) }}" 
                           placeholder="Enter full name"
                           required>
                    @error('candidate_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">
                    <label for="candidate_email" class="form-label">Email Address</label>
                    <input type="email" 
                           class="form-control @error('candidate_email') is-invalid @enderror" 
                           id="candidate_email"
                           name="candidate_email" 
                           value="{{ old('candidate_email', $cv->candidate_email) }}"
                           placeholder="candidate@example.com">
                    @error('candidate_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="col-md-6 mb-3">
                    <label for="candidate_phone" class="form-label">Phone Number</label>
                    <input type="text" 
                           class="form-control @error('candidate_phone') is-invalid @enderror" 
                           id="candidate_phone"
                           name="candidate_phone" 
                           value="{{ old('candidate_phone', $cv->candidate_phone) }}"
                           placeholder="+1 234 567 8900">
                    @error('candidate_phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Position Applied -->
                <div class="col-md-6 mb-3">
                    <label for="position_applied" class="form-label">Position Applied For</label>
                    <input type="text" 
                           class="form-control @error('position_applied') is-invalid @enderror" 
                           id="position_applied"
                           name="position_applied" 
                           value="{{ old('position_applied', $cv->position_applied) }}"
                           placeholder="e.g., Software Engineer">
                    @error('position_applied')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- ⭐ NEW: Company Dropdown -->
                <div class="col-md-6 mb-3">
                    <label for="company" class="form-label">Company</label>
                    <select class="form-select @error('company') is-invalid @enderror" 
                            id="company" 
                            name="company">
                        <option value="">Select Company</option>
                        <option value="Loudimc" {{ old('company', $cv->company) == 'Loudimc' ? 'selected' : '' }}>Loudimc</option>
                        <option value="Dacademy" {{ old('company', $cv->company) == 'Dacademy' ? 'selected' : '' }}>Dacademy</option>
                        <option value="Bizzatom" {{ old('company', $cv->company) == 'Bizzatom' ? 'selected' : '' }}>Bizzatom</option>
                    </select>
                    @error('company')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Application Date -->
                <div class="col-md-6 mb-3">
                    <label for="application_date" class="form-label">Application Date</label>
                    <input type="date" 
                           class="form-control @error('application_date') is-invalid @enderror" 
                           id="application_date"
                           name="application_date" 
                           value="{{ old('application_date', $cv->application_date?->format('Y-m-d')) }}">
                    @error('application_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select class="form-select @error('status') is-invalid @enderror" 
                            id="status"
                            name="status" 
                            required>
                        <option value="New" {{ old('status', $cv->status) == 'New' ? 'selected' : '' }}>New</option>
                        <option value="Reviewed" {{ old('status', $cv->status) == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                        <option value="Shortlisted" {{ old('status', $cv->status) == 'Shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                        <option value="Rejected" {{ old('status', $cv->status) == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="Interview Scheduled" {{ old('status', $cv->status) == 'Interview Scheduled' ? 'selected' : '' }}>Interview Scheduled</option>
                        <option value="Hired" {{ old('status', $cv->status) == 'Hired' ? 'selected' : '' }}>Hired</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Notes -->
                <div class="col-12 mb-3">
                    <label for="notes" class="form-label">Additional Notes</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                              id="notes"
                              name="notes" 
                              rows="4"
                              placeholder="Add any relevant notes or comments about the candidate...">{{ old('notes', $cv->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
<!-- Current File Info -->
@if($cv->file_path)
<div class="col-12 mb-3">
    <label class="form-label">Current CV File</label>
    <div class="p-3 rounded" style="background: var(--bg-main); border: 1px solid var(--border);">
        <i class="bi bi-file-earmark-check text-success me-2"></i>
        <strong>{{ $cv->original_filename }}</strong>
        <span class="text-muted ms-2">({{ $cv->formatted_file_size }})</span>
    </div>
</div>
@endif

<!-- File Upload -->
<div class="col-12 mb-3">
    <label class="form-label">
        {{ $cv->file_path ? 'Replace CV File (Optional)' : 'Upload CV File (Optional)' }}
    </label>
    <div class="file-upload-area" id="fileUploadArea">
        <input type="file" 
               class="d-none" 
               id="cv_file" 
               name="cv_file" 
               accept=".pdf,.jpg,.jpeg,.png,.gif,.webp">
        <i class="bi bi-cloud-arrow-up"></i>
        <p class="fw-semibold mb-2">Drag & drop file here or click to browse</p>
        <p class="text-muted mb-0">Accepted formats: PDF, JPG, PNG, GIF, WEBP (Max: 10MB)</p>
        <div id="fileInfo" class="d-none">
            <span class="badge" id="fileName"></span>
        </div>
    </div>
    @error('cv_file')
        <div class="text-danger small mt-2">{{ $message }}</div>
    @enderror
</div>
            <!-- Submit Buttons -->
            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('hr.cvs.show', $cv) }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Update CV
                </button>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileUploadArea = document.getElementById('fileUploadArea');
    const fileInput = document.getElementById('cv_file');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');

    fileUploadArea.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            const file = this.files[0];
            displayFileName(file);
        }
    });

    fileUploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        fileUploadArea.classList.add('dragover');
    });

    fileUploadArea.addEventListener('dragleave', () => {
        fileUploadArea.classList.remove('dragover');
    });

    fileUploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        fileUploadArea.classList.remove('dragover');
        
        if (e.dataTransfer.files.length > 0) {
            fileInput.files = e.dataTransfer.files;
            const file = e.dataTransfer.files[0];
            displayFileName(file);
        }
    });

    function displayFileName(file) {
        const fileSize = (file.size / 1024 / 1024).toFixed(2);
        fileName.innerHTML = `<i class="bi bi-file-earmark-check me-2"></i>${file.name} <span class="ms-2 opacity-75">(${fileSize} MB)</span>`;
        fileInfo.classList.remove('d-none');
    }
});
</script>
@endsection