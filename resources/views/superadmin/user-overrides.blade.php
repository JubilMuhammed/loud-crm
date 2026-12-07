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
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.4);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
    }
    
    .permissions-container {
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

    .permissions-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }

    .permissions-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        background: #ffffff6e;
        color: var(--text-primary);
        font-weight: 600;
        font-size: 16px;
    }
    
    body.dark-mode .permissions-card-header {
        background: linear-gradient(90deg, var(--primary-dark) 1%, #1e293b 30%);
    }

    .permissions-card-body {
        padding: 24px;
    }

    .table-wrapper {
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--border);
        background: var(--bg-card);
    }

    .table {
        margin-bottom: 0;
        font-size: 13px;
    }

    .table thead th {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 12px;
        border-bottom: 2px solid var(--border);
        background: var(--bg-main);
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    body.dark-mode .table thead th {
        background: #1a2434;
    }
    
    .table tbody tr {
        transition: background-color 0.2s;
        border-bottom: 1px solid var(--border);
    }

    .table tbody tr:hover {
        background: var(--bg-main);
    }

    body.dark-mode .table tbody tr:hover {
        background: #1a2434;
    }

    .table tbody td {
        color: var(--text-primary);
        padding: 14px 12px;
        vertical-align: middle;
        border-color: var(--border);
    }
    
    .table tbody td:first-child {
        font-weight: 600;
        color: var(--text-primary);
    }

    .form-select-sm {
        height: 36px;
        border-radius: 8px;
        border: 1.5px solid var(--border);
        background: var(--bg-main);
        color: var(--text-primary);
        padding: 6px 12px;
        transition: var(--transition);
        font-size: 12px;
        font-weight: 600;
        min-width: 110px;
        cursor: pointer;
    }

    .form-select-sm:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        outline: none;
        background: var(--bg-card);
    }

    .form-select-sm:hover {
        border-color: var(--primary-light);
    }

    body.dark-mode .form-select-sm {
        background: #1a2434;
        border-color: #334155;
    }
    
    body.dark-mode .form-select-sm:focus {
        background: var(--bg-card);
    }

    /* Custom styled select options */
    .form-select-sm option[value="1"] {
        background: #d1f4dd;
        color: #0f5132;
        font-weight: 600;
    }
    
    .form-select-sm option[value="0"] {
        background: #f8d7da;
        color: #842029;
        font-weight: 600;
    }

    body.dark-mode .form-select-sm option[value="1"] {
        background: #198754;
        color: #e2f0e6;
    }
    
    body.dark-mode .form-select-sm option[value="0"] {
        background: #dc3545;
        color: #fce2e5;
    }

    /* Visual indicator for selected value */
    .form-select-sm[data-value="1"] {
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.08), rgba(34, 197, 94, 0.03));
        border-color: #86efac;
        color: #166534;
    }

    .form-select-sm[data-value="0"] {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.08), rgba(239, 68, 68, 0.03));
        border-color: #fca5a5;
        color: #991b1b;
    }

    body.dark-mode .form-select-sm[data-value="1"] {
        background: rgba(34, 197, 94, 0.15);
        color: #86efac;
    }

    body.dark-mode .form-select-sm[data-value="0"] {
        background: rgba(239, 68, 68, 0.15);
        color: #fca5a5;
    }
    
    .badge {
        font-size: 11px;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .alert {
        border-radius: 10px;
        border: 1px solid;
        padding: 16px 20px;
        margin-bottom: 24px;
    }

    .alert-success {
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(34, 197, 94, 0.05));
        border-color: #86efac;
        color: #166534;
    }

    .alert-danger {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05));
        border-color: #fca5a5;
        color: #991b1b;
    }

    body.dark-mode .alert-success {
        background: rgba(34, 197, 94, 0.15);
        border-color: #198754;
        color: #86efac;
    }
    
    body.dark-mode .alert-danger {
        background: rgba(239, 68, 68, 0.15);
        border-color: #dc3545;
        color: #fca5a5;
    }

    body.dark-mode .alert .btn-close {
        filter: invert(1);
    }

    .table-responsive-scroll {
        display: block;
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table-responsive-scroll::-webkit-scrollbar {
        height: 8px;
    }

    .table-responsive-scroll::-webkit-scrollbar-track {
        background: var(--bg-main);
        border-radius: 4px;
    }

    .table-responsive-scroll::-webkit-scrollbar-thumb {
        background: var(--border);
        border-radius: 4px;
    }

    .table-responsive-scroll::-webkit-scrollbar-thumb:hover {
        background: var(--text-secondary);
    }

    @media (max-width: 1400px) {
        .table {
            min-width: 1600px;
        }
    }

    @media (max-width: 992px) {
        .permissions-container {
            padding: 20px 16px;
        }

        .page-header h2 {
            font-size: 24px;
        }

        .permissions-card-body {
            padding: 16px;
        }

        .table {
            font-size: 12px;
        }

        .form-select-sm {
            min-width: 95px;
            font-size: 11px;
        }
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 20px;
            padding-bottom: 8px;
        }

        .btn-primary-custom {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="permissions-container">
    {{-- Page Header --}}
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">User Permissions</li>
            </ol>
        </nav>
        <h2><i class="bi bi-shield-lock me-2"></i>User Permissions</h2>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2" style="font-size: 20px;"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 20px;"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 20px;"></i>
                <div>Please fix the validation errors below.</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    {{-- Permissions Management Card --}}
    <div class="permissions-card">
        <div class="permissions-card-header">
            <i class="bi bi-sliders me-2"></i>
            Manage Individual User Permissions
        </div>
        <div class="permissions-card-body">
            <form action="{{ route('superadmin.access.users.update') }}" method="POST">
                @csrf
                
                <div class="table-wrapper">
                    <div class="table-responsive-scroll">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="min-width: 150px;">User Name</th>
                                    <th style="min-width: 100px;">Role</th>
                                    <th style="min-width: 120px;">View Contacts</th>
                                    <th style="min-width: 120px;">Edit Contacts</th>
                                    <th style="min-width: 120px;">Add Contacts</th>
                                    <th style="min-width: 120px;">Import Contacts</th>
                                    <th style="min-width: 120px;">Export Contacts</th>
                                    <th style="min-width: 120px;">View Leads</th>
                                    <th style="min-width: 120px;">Edit Leads</th>
                                    <th style="min-width: 120px;">Add Leads</th>
                                    <th style="min-width: 120px;">Import Leads</th>
                                    <th style="min-width: 120px;">Export Leads</th>
                                    <th style="min-width: 120px;">View CVs</th>
                                    <th style="min-width: 120px;">Upload CVs</th>
                                    <th style="min-width: 120px;">Edit CVs</th>
                                    <th style="min-width: 120px;">Delete CVs</th>
                                    <th style="min-width: 120px;">Download CVs</th>
                                    <th style="min-width: 120px;">Transfer Assets</th>
                                    <th style="min-width: 120px;">Divide Assets</th>
                                    <th style="min-width: 120px;">Delete Contacts</th>
                                    <th style="min-width: 120px;">Delete Leads</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($usersToManage as $user)
                                    @php
                                        $override = $user->accessOverrides; 
                                        
                                        $roleBadge = match($user->role) {
                                            2 => '<span class="badge bg-danger text-white">SuperAdmin</span>',
                                            4 => '<span class="badge text-white" style="background-color: #6c757d;">HR</span>', 
                                            3 => '<span class="badge bg-warning text-dark">Team Leader</span>',
                                            1 => '<span class="badge bg-success text-white">Admin</span>',
                                            default => '<span class="badge bg-info text-white">User</span>',
                                        };
                                        
                                        $canViewLeads = $override->can_view_leads ?? 1;
                                        $canViewContacts = $override->can_view_contacts ?? 1;
                                        $canEditContact = $override->can_edit_contact ?? 1;
                                        $canAddLead = $override->can_add_lead ?? 1;
                                        $canEditLead = $override->can_edit_lead ?? 1; // <--- NEW
                                        $canImportLead = $override->can_import_lead ?? 1;
                                        $canExportLead = $override->can_export_lead ?? 1;
                                        $canAddContact = $override->can_add_contact ?? 1;
                                        $canImportContact = $override->can_import_contact ?? 1;
                                        $canExportContact = $override->can_export_contact ?? 1;
                                        $canViewCvs = $override->can_view_cvs ?? 1;
                                        $canUploadCvs = $override->can_upload_cvs ?? 1;
                                        $canEditCvs = $override->can_edit_cvs ?? 1;
                                        $canDeleteCvs = $override->can_delete_cvs ?? 1;
                                        $canDownloadCvs = $override->can_download_cvs ?? 1; 
                                    @endphp
                                    <tr>
                                        <td>
                                            <i class="bi bi-person-circle me-2" style="color: var(--primary);"></i>
                                            {{ $user->name }}
                                        </td>
                                        <td>{!! $roleBadge !!}</td>
                                        
                                        {{-- View Contacts --}}
                                        <td>
                                            <input type="hidden" name="user_access[{{ $loop->index }}][user_id]" value="{{ $user->id }}">
                                            <select name="user_access[{{ $loop->index }}][can_view_contacts]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canViewContacts }}">
                                                <option value="1" {{ $canViewContacts == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canViewContacts == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>

                                        {{-- Edit Contacts --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_edit_contact]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canEditContact }}">
                                                <option value="1" {{ $canEditContact == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canEditContact == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>
                                        
                                        {{-- Add Contacts --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_add_contact]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canAddContact }}">
                                                <option value="1" {{ $canAddContact == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canAddContact == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>
                                        
                                        {{-- Import Contacts --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_import_contact]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canImportContact }}">
                                                <option value="1" {{ $canImportContact == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canImportContact == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>

                                        {{-- Export Contacts --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_export_contact]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canExportContact }}">
                                                <option value="1" {{ $canExportContact == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canExportContact == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>
                                        
                                        {{-- View Leads --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_view_leads]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canViewLeads }}">
                                                <option value="1" {{ $canViewLeads == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canViewLeads == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>
                                        {{-- Edit Leads --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_edit_lead]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canEditLead }}">
                                                <option value="1" {{ $canEditLead == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canEditLead == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>
                                        {{-- Add Leads --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_add_lead]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canAddLead }}">
                                                <option value="1" {{ $canAddLead == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canAddLead == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>

                                        {{-- Import Leads --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_import_lead]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canImportLead }}">
                                                <option value="1" {{ $canImportLead == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canImportLead == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>

                                        {{-- Export Leads --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_export_lead]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canExportLead }}">
                                                <option value="1" {{ $canExportLead == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canExportLead == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>
                                        
                                        {{-- View CVs --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_view_cvs]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canViewCvs }}">
                                                <option value="1" {{ $canViewCvs == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canViewCvs == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>

                                        {{-- Upload CVs --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_upload_cvs]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canUploadCvs }}">
                                                <option value="1" {{ $canUploadCvs == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canUploadCvs == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>

                                        {{-- Edit CVs --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_edit_cvs]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canEditCvs }}">
                                                <option value="1" {{ $canEditCvs == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canEditCvs == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>

                                        {{-- Delete CVs --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_delete_cvs]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canDeleteCvs }}">
                                                <option value="1" {{ $canDeleteCvs == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canDeleteCvs == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>

                                        {{-- Download CVs --}}
                                        <td>
                                            <select name="user_access[{{ $loop->index }}][can_download_cvs]" 
                                                    class="form-select form-select-sm permission-select" 
                                                    data-value="{{ $canDownloadCvs }}">
                                                <option value="1" {{ $canDownloadCvs == 1 ? 'selected' : '' }}>✓ Allowed</option>
                                                <option value="0" {{ $canDownloadCvs == 0 ? 'selected' : '' }}>✕ Restricted</option>
                                            </select>
                                        </td>
                                        {{-- Transfer Assets --}}
<td>
    <select name="user_access[{{ $loop->index }}][can_transfer_assets]" 
            class="form-select form-select-sm permission-select" 
            data-value="{{ $override->can_transfer_assets ?? 1 }}">
        <option value="1" {{ ($override->can_transfer_assets ?? 1) == 1 ? 'selected' : '' }}>✓ Allowed</option>
        <option value="0" {{ ($override->can_transfer_assets ?? 1) == 0 ? 'selected' : '' }}>✕ Restricted</option>
    </select>
</td>

{{-- Divide Assets --}}
<td>
    <select name="user_access[{{ $loop->index }}][can_divide_assets]" 
            class="form-select form-select-sm permission-select" 
            data-value="{{ $override->can_divide_assets ?? 1 }}">
        <option value="1" {{ ($override->can_divide_assets ?? 1) == 1 ? 'selected' : '' }}>✓ Allowed</option>
        <option value="0" {{ ($override->can_divide_assets ?? 1) == 0 ? 'selected' : '' }}>✕ Restricted</option>
    </select>
</td>
@php
    $canDeleteContact = $override->can_delete_contact ?? 1;
    $canDeleteLead = $override->can_delete_lead ?? 1;
@endphp

{{-- Delete Contacts --}}
<td>
    <select name="user_access[{{ $loop->index }}][can_delete_contact]" 
            class="form-select form-select-sm permission-select" 
            data-value="{{ $canDeleteContact }}">
        <option value="1" {{ $canDeleteContact == 1 ? 'selected' : '' }}>✓ Allowed</option>
        <option value="0" {{ $canDeleteContact == 0 ? 'selected' : '' }}>✕ Restricted</option>
    </select>
</td>

{{-- Delete Leads --}}
<td>
    <select name="user_access[{{ $loop->index }}][can_delete_lead]" 
            class="form-select form-select-sm permission-select" 
            data-value="{{ $canDeleteLead }}">
        <option value="1" {{ $canDeleteLead == 1 ? 'selected' : '' }}>✓ Allowed</option>
        <option value="0" {{ $canDeleteLead == 0 ? 'selected' : '' }}>✕ Restricted</option>
    </select>
</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="text-end pt-4">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save me-2"></i>Save All Permissions
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update select styling based on selected value
    const selects = document.querySelectorAll('.permission-select');
    
    selects.forEach(select => {
        select.addEventListener('change', function() {
            this.setAttribute('data-value', this.value);
        });
    });
});
</script>

@endsection