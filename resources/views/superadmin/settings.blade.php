@extends('layouts.app')

@section('content')

<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2">
            <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}" class="text-decoration-none" style="color: #aec736;">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none" style="color: #5e5b5bff;">Access Control</a></li>
        </ol>
    </nav>
    <h2 class="mb-0 fw-bold" style="color: #0000009f;">Global Access Control</h2><br>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">Toggle Visibility by Role (SuperAdmin Control)</div>
        <div class="card-body">
            <form action="{{ route('superadmin.settings.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                {{-- ======================== USER (ROLE 0) CONTROLS ======================== --}}
                <h5 class="mb-3 mt-2 text-primary">User (Role 0) Access</h5>

                <div class="row mb-4 g-3">
                    <div class="col-md-6">
                        <label class="form-check-label fw-bold mb-2" for="access_leads_user">Leads Visibility (Users)</label>
                        <select name="access_leads_user" id="access_leads_user" class="form-select" required>
                            <option value="1" {{ ($settings['access_leads_user'] ?? '1') == '1' ? 'selected' : '' }}>Allow Access (Visible)</option>
                            <option value="0" {{ ($settings['access_leads_user'] ?? '1') == '0' ? 'selected' : '' }}>Restrict Access (Hidden)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-check-label fw-bold mb-2" for="access_contacts_user">Contacts Visibility (Users)</label>
                        <select name="access_contacts_user" id="access_contacts_user" class="form-select" required>
                            <option value="1" {{ ($settings['access_contacts_user'] ?? '1') == '1' ? 'selected' : '' }}>Allow Access (Visible)</option>
                            <option value="0" {{ ($settings['access_contacts_user'] ?? '1') == '0' ? 'selected' : '' }}>Restrict Access (Hidden)</option>
                        </select>
                    </div>
                </div>

                <hr>

                {{-- ======================== ADMIN (ROLE 1) CONTROLS ======================== --}}
                <h5 class="mb-3 mt-4 text-success">Admin (Role 1) Access</h5>

                <div class="row mb-4 g-3">
                    <div class="col-md-6">
                        <label class="form-check-label fw-bold mb-2" for="access_leads_admin">Leads Visibility (Admins)</label>
                        <select name="access_leads_admin" id="access_leads_admin" class="form-select" required>
                            <option value="1" {{ ($settings['access_leads_admin'] ?? '1') == '1' ? 'selected' : '' }}>Allow Access (Visible)</option>
                            <option value="0" {{ ($settings['access_leads_admin'] ?? '1') == '0' ? 'selected' : '' }}>Restrict Access (Hidden)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-check-label fw-bold mb-2" for="access_contacts_admin">Contacts Visibility (Admins)</label>
                        <select name="access_contacts_admin" id="access_contacts_admin" class="form-select" required>
                            <option value="1" {{ ($settings['access_contacts_admin'] ?? '1') == '1' ? 'selected' : '' }}>Allow Access (Visible)</option>
                            <option value="0" {{ ($settings['access_contacts_admin'] ?? '1') == '0' ? 'selected' : '' }}>Restrict Access (Hidden)</option>
                        </select>
                    </div>
                </div>


                <button type="submit" class="btn btn-primary mt-3">
                    <i class="bi bi-save me-2"></i>Save Global Settings
                </button>
            </form>
        </div>
    </div>
</div>

@endsection