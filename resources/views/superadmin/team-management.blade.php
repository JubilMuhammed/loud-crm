@extends('layouts.app')

@section('content')
<style>
    /* Inherit main variables for consistency */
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
    
    /* === Page Layout and Header Styles === */
    .contacts-container {
        padding: 32px;
        background: var(--bg-main);
        min-height: 100vh;
    }
    .page-header { 
        margin-bottom: 32px; 
    }
    
    /* STYLISH HEADER MATCH */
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
    
    /* Breadcrumb link color */
    .breadcrumb-item a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
    }
    
    /* Back Button Custom Styling (matching the dark theme from sidebar a) */
    .btn-primary-custom {
        background-color: var(--secondary);
        border-color: var(--secondary);
        color: white;
        border-radius: 10px;
        font-weight: 500;
        padding: 10px 20px;
        transition: var(--transition);
    }
    .btn-primary-custom:hover {
        background-color: #334155;
        border-color: #334155;
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
        color: white;
    }

    /* === Card/Table Styles === */
    .activity-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }
    
    .activity-card h3 {
        font-size: 20px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 5px;
    }

    /* Table Styling */
    .table thead th {
        border-bottom: 1px solid var(--border);
        color: var(--text-secondary);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        background-color: var(--bg-main);
        letter-spacing: 0.5px;
        padding: 15px 24px;
    }
    
    body.dark-mode .table thead th {
         background-color: var(--bg-card);
    }

    .table tbody tr {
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
        padding: 15px 24px;
        border-color: var(--border);
    }
    
    /* Select Input Styling */
    .form-select-sm {
        border-radius: 8px;
        border-color: var(--border);
        background-color: var(--bg-main);
        color: var(--text-primary);
    }
    
    body.dark-mode .form-select-sm {
        background-color: #0f172a;
        color: var(--text-primary);
    }

    /* Save Button Specific Styling */
    .btn-save-team {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        font-weight: 600;
        transition: var(--transition);
        border-radius: 8px;
        padding: 8px 15px;
        border: none;
    }
    .btn-save-team:hover {
        opacity: 0.9;
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }
</style>


<div class="contacts-container">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('users.control') }}">User Control</a></li>
                    <li class="breadcrumb-item active" aria-current="page" style="color: var(--text-secondary);">Manage Teams</li>
                </ol>
            </nav>
            <h2><i class="bi bi-diagram-3-fill me-2"></i>Team Management</h2>
        </div>
        
        <a href="{{ route('users.control') }}" class="btn btn-primary-custom">
            <i class="bi bi-arrow-left me-1"></i> Back to User Control
        </a>
    </div>

    {{-- Session Alerts (Styled by Bootstrap) --}}
    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-x-octagon-fill me-2"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <div class="activity-card p-4">
        <h3>Assign Users to Team Leaders</h3>
        <p class="text-secondary mb-4">Select a team leader for each basic user. Unassigned users (Role 0) will appear here.</p>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 30%; padding-left: 24px;">User Name (Role: User)</th>
                        <th style="width: 50%;">Team Leader</th>
                        <th style="width: 20%;" class="text-end" style="padding-right: 24px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Combine users under leaders and unassigned users for the list --}}
                    @php
                        // Note: This logic assumes $unassignedUsers and $teamLeaders are passed from the controller
                        // and that $teamLeaders have a relation called teamMembers.
                        $assignableUsers = $unassignedUsers->concat($teamLeaders->flatMap(fn($leader) => $leader->teamMembers ?? collect()));
                    @endphp

                    @forelse($assignableUsers->sortBy('name') as $user)
                        {{-- Only display basic Users (Role 0) here --}}
                        @if($user->role == 0)
                            <tr id="user-row-{{ $user->id }}">
                                <td class="fw-medium" style="padding-left: 24px;">{{ $user->name }}</td>
                                <td>
                                    <form id="assign-form-{{ $user->id }}" action="{{ route('users.assign-leader', $user->id) }}" method="POST">
                                        @csrf
                                        <select name="team_leader_id" class="form-select form-select-sm d-inline-block w-75">
                                            <option value="" selected>-- Unassigned --</option>
                                            @foreach($teamLeaders as $leader)
                                                <option value="{{ $leader->id }}" 
                                                    {{ $user->team_leader_id == $leader->id ? 'selected' : '' }}>
                                                    {{ $leader->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="text-end" style="padding-right: 24px;">
                                    <button type="submit" form="assign-form-{{ $user->id }}" class="btn btn-sm btn-save-team">
                                        <i class="bi bi-save me-1"></i> Save
                                    </button>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="3" class="text-center p-4 text-muted">No basic users available to assign to a team.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection