@extends('layouts.app')

@section('content')

{{-- 1. PAGINATION FIX: Ensure Bootstrap styling for pagination links --}}
@php
    Illuminate\Pagination\Paginator::useBootstrap();
    use Carbon\Carbon;

    // TEMPORARY HELPER FUNCTION: This should ideally be in a helper file/AppServiceProvider
    if (!function_exists('renderStatusBadge')) {
        function renderStatusBadge(string $status): string {
            $status = trim($status);
            $class = match($status) {
                'Attended' => 'attended',
                'Not Attended', 'Not Interested' => 'not-attended',
                'Rescheduled' => 'rescheduled',
                'Warm' => 'warm',
                'Hot' => 'hot',
                'Cold' => 'cold',
                default => 'default'
            };
            
            $style = match($status) {
                'Attended' => 'background: rgba(34, 197, 94, 0.1); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.2);',
                'Not Attended', 'Not Interested' => 'background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2);',
                'Rescheduled' => 'background: rgba(251, 191, 36, 0.1); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.2);',
                'Warm' => 'background: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.2);',
                'Hot' => 'background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2);',
                'Cold' => 'background: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.2);',
                default => 'background: rgba(100, 116, 139, 0.1); color: #64748b; border: 1px solid rgba(100, 116, 139, 0.2);'
            };
            
            return '<span class="status-badge ' . $class . '" style="' . $style . '">' . e($status) . '</span>';
        }
    }
@endphp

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
    }

    body.dark-mode {
        --bg-main: #0f172a;
        --bg-card: #1e293b;
        --text-primary: #f1f5f9;
        --text-secondary: #94a3b8;
        --border: #334155;
    }

    .contacts-container {
        padding: 32px;
        background: var(--bg-main);
        min-height: 100vh;
    }

    .page-header {
        margin-bottom: 32px;
    }

    .page-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        letter-spacing: -0.5px;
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

    .action-buttons {
        display: flex;
        gap: 12px;
    }

    .btn-primary-custom {
        background: var(--primary);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary-custom:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .btn-secondary-custom {
        background: var(--secondary);
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-secondary-custom:hover {
        background: #0f172a;
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .search-filter-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 24px;
        border: 1px solid var(--border);
        margin-bottom: 24px;
    }

    .search-input-wrapper {
        position: relative;
    }

    .search-input-wrapper input {
        padding-left: 48px;
        height: 48px;
        border-radius: 10px;
        border: 1px solid var(--border);
        transition: var(--transition);
    }

    .search-input-wrapper input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        outline: none;
    }

    .search-input-wrapper .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
    }

    .filter-select {
        height: 48px;
        border-radius: 10px;
        border: 1px solid var(--border);
        transition: var(--transition);
        color: var(--text-primary);
    }

    .filter-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        outline: none;
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 16px;
        justify-content: flex-end;
    }

    .pagination-text {
        color: var(--text-secondary);
        font-size: 14px;
    }

    .pagination-btn {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        cursor: pointer;
    }

    .pagination-btn:hover:not(.disabled) {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .pagination-btn.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .contacts-table-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        overflow: hidden;
    }

    .contacts-table {
        width: 100%;
    }

    .contacts-table thead {
        background: #ffffffff;
        border-bottom: 1px solid var(--border);
    }

    .contacts-table th {
        padding: 16px 20px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .contacts-table td {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        color: var(--text-primary);
        vertical-align: middle;
    }

    .contacts-table tbody tr {
        transition: var(--transition);
        cursor: pointer;
    }

    .contacts-table tbody tr:hover {
        background: var(--bg-main);
    }

    .contact-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
        color: white;
    }

    .contact-name-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .contact-name {
        font-weight: 600;
        color: var(--text-primary);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-badge.attended {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
        border: 1px solid rgba(34, 197, 94, 0.2);
    }

    .status-badge.not-attended {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .status-badge.rescheduled {
        background: rgba(251, 191, 36, 0.1);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.2);
    }

    .status-badge.warm {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .status-badge.hot {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .status-badge.cold {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--bg-main);
        color: var(--text-secondary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        cursor: pointer;
        text-decoration: none;
    }

    .action-btn:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .action-btn.delete:hover {
        background: #ef4444;
        border-color: #ef4444;
    }

    .action-buttons-group {
        display: flex;
        gap: 6px;
        justify-content: flex-end;
    }

    .followup-form-row {
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.05), rgba(255, 255, 255, 0));
        padding: 20px;
    }

    .followup-form-row .form-control,
    .followup-form-row .form-select {
        height: 44px;
        border-radius: 8px;
        border: 1px solid var(--border);
    }

    .followup-form-row .form-control:focus,
    .followup-form-row .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        outline: none;
    }

    .empty-state {
        padding: 80px 24px;
        text-align: center;
    }

    .empty-state i {
        font-size: 64px;
        opacity: 0.3;
        color: var(--text-secondary);
        margin-bottom: 16px;
        display: block;
    }

    .empty-state h5 {
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .empty-state p {
        color: var(--text-secondary);
        margin-bottom: 24px;
    }

    /* Mobile List View */
    .contact-mobile-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 16px;
        border: 1px solid var(--border);
        margin-bottom: 12px;
        transition: var(--transition);
    }

    .contact-mobile-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--primary);
    }

    /* Modal Styling */
    .modal-content {
        border-radius: var(--radius);
        border: none;
        box-shadow: var(--shadow-lg);
    }

    .modal-header {
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.1), rgba(255, 255, 255, 0));
        border-bottom: 1px solid var(--border);
        padding: 20px 24px;
    }

    .modal-title {
        font-weight: 700;
        color: var(--text-primary);
    }

    .modal-body {
        padding: 24px;
    }

    .modal-footer {
        border-top: 1px solid var(--border);
        padding: 20px 24px;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .contacts-container {
            padding: 20px 16px;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .action-buttons {
            width: 100%;
            flex-direction: column;
        }

        .btn-primary-custom,
        .btn-secondary-custom {
            width: 100%;
            justify-content: center;
        }

        .pagination-controls {
            flex-wrap: wrap;
        }

        .contacts-table {
            display: none;
        }

        .contact-mobile-list {
            display: block;
        }
    }

    @media (min-width: 769px) {
        .contact-mobile-list {
            display: none;
        }
    }
    .action-btn.delete.bulk-mode {
        background: #dc2626 !important;
        border-color: #dc2626 !important;
        color: white !important;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }
</style>

<div class="contacts-container">
    {{-- Page Header --}}
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('teamleader.members.index') }}">Team Members</a></li>
                    <li class="breadcrumb-item active" aria-current="page" style="color: var(--text-secondary);">{{ $member->name }}'s Contacts</li>
                </ol>
            </nav>
            <h2>Contacts by {{ $member->name }}</h2>
        </div>
        <div class="action-buttons">
            {{-- Simplified buttons for TL member view --}}
            <a href="{{ route('teamleader.members.index') }}" class="btn btn-secondary-custom">
                <i class="bi bi-arrow-left"></i> Back to Team
            </a>
            @if(auth()->user()->canImportContact())
                <button class="btn btn-secondary-custom" data-bs-toggle="modal" data-bs-target="#importContactsModal">
                    <i class="bi bi-upload"></i> Import
                </button>
            @endif
            
            <button class="btn btn-secondary-custom" data-bs-toggle="modal" data-bs-target="#exportContactsModal">
                <i class="bi bi-download"></i> Export
            </button>
            
            @if(auth()->user()->canAddContact())
                <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addContactModal">
                    <i class="bi bi-plus-circle"></i> Add Contact
                </button>
            @endif
        </div>
    </div>

    {{-- Alerts --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    {{-- Team Leader/Admin can perform bulk delete on team member contacts --}}
    @if(auth()->user()->role == 1 || auth()->user()->role == 2 || auth()->user()->role == 3)
        <button class="btn btn-danger" id="bulkDeleteBtn" style="display: none;" data-bs-toggle="modal" data-bs-target="#bulkDeleteModal">
            <i class="bi bi-trash"></i> Delete Selected
        </button>
    @endif

    {{-- Search and Filter Section --}}
    <div class="search-filter-card">
        {{-- ⭐ FIX: Form action targets the correct route/member ID and uses GET for filters ⭐ --}}
        <form method="GET" action="{{ route('teamleader.member.contacts', $member->id) }}" id="searchFilterForm">
            <div class="row g-3 align-items-end">
                {{-- Search Input --}}
                <div class="col-md-3">
                    <div class="search-input-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text"
                               class="form-control"
                               placeholder="Search contacts..."
                               name="search"
                               value="{{ request('search') }}"
                               id="searchInput">
                    </div>
                </div>

                {{-- Operational Status Filter --}}
                <div class="col-md-2">
                    <select name="status" class="form-select filter-select" onchange="this.form.submit()">
                        <option value="All" {{ request('status') == 'All' || !request('status') ? 'selected' : '' }}>All Statuses</option>
                        <option value="Attended" {{ request('status') == 'Attended' ? 'selected' : '' }}>Attended</option>
                        <option value="Not Attended" {{ request('status') == 'Not Attended' ? 'selected' : '' }}>Not Attended</option>
                        <option value="Rescheduled" {{ request('status') == 'Rescheduled' ? 'selected' : '' }}>Rescheduled</option>
                        <option value="Not Interested" {{ request('status') == 'Not Interested' ? 'selected' : '' }}>Not Interested</option>
                    </select>
                </div>

                {{-- Temperature Filter --}}
                <div class="col-md-2">
                    <select name="sales_status" class="form-select filter-select" onchange="this.form.submit()">
                        <option value="All" {{ request('sales_status') == 'All' || !request('sales_status') ? 'selected' : '' }}>Other Statuses</option>
                        <option value="Warm" {{ request('sales_status') == 'Warm' ? 'selected' : '' }}>Warm</option>
                        <option value="Hot" {{ request('sales_status') == 'Hot' ? 'selected' : '' }}>Hot</option>
                        <option value="Cold" {{ request('sales_status') == 'Cold' ? 'selected' : '' }}>Cold</option>
                    </select>
                </div>

                {{-- Pagination Controls --}}
                <div class="col-md-5">
                    <div class="pagination-controls">
                        <span class="pagination-text">Per Page</span>
                        <select name="perPage" class="form-select filter-select" style="width: auto;" onchange="this.form.submit()">
                            <option value="10" {{ request('perPage', 15) == 10 ? 'selected' : '' }}>10</option>
                            <option value="15" {{ request('perPage', 15) == 15 ? 'selected' : '' }}>15</option>
                            <option value="25" {{ request('perPage', 15) == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('perPage', 15) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('perPage', 15) == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <span class="pagination-text">
                            {{ $contacts->firstItem() ?? 0 }} - {{ $contacts->lastItem() ?? 0 }} of {{ $contacts->total() }}
                        </span>
                        <div class="d-flex gap-2">
                            <a href="{{ $contacts->previousPageUrl() ?? '#' }}"
                               class="pagination-btn {{ $contacts->onFirstPage() ? 'disabled' : '' }}">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                            <a href="{{ $contacts->nextPageUrl() ?? '#' }}"
                               class="pagination-btn {{ !$contacts->hasMorePages() ? 'disabled' : '' }}">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Contacts Table (Desktop) --}}
    <div class="contacts-table-card">
        @if($contacts->count())
            <div class="table-responsive">
                <table class="contacts-table d-none d-md-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">
                                @if(auth()->user()->role >= 1)
                                    <input type="checkbox" class="form-check-input" id="selectAllContacts">
                                @endif
                            </th>
                            <th style="width: 60px;">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th style="width: 180px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                            @php
                                $initials = strtoupper(substr($contact->name, 0, 1)) . (strpos($contact->name, ' ') !== false ? strtoupper(substr($contact->name, strpos($contact->name, ' ') + 1, 1)) : '');
                                $colors = ['#fbbf24','#22c55e','#ef4444','#3b82f6','#8b5cf6','#64748b'];
                                $bgColor = $colors[$loop->index % count($colors)];
                                $lastFollowUp = $contact->latestFollowUp;
                                $status = $lastFollowUp->status ?? 'N/A';
                            @endphp
                            <tr onclick="event.target.tagName !== 'BUTTON' && event.target.tagName !== 'A' && event.target.tagName !== 'INPUT' ? document.querySelector('#viewContactModal{{ $contact->id }}').querySelector('[data-bs-dismiss]').click() || bootstrap.Modal.getOrCreateInstance(document.querySelector('#viewContactModal{{ $contact->id }}')).show() : null">
                                <td onclick="event.stopPropagation()">
                                    @if(auth()->user()->role >= 1)
                                        <input type="checkbox" class="form-check-input contact-checkbox" value="{{ $contact->id }}">
                                    @endif
                                </td>
                                <td>
                                    <span style="font-weight: 600;">
                                        {{ $loop->iteration + ($contacts->currentPage() - 1) * $contacts->perPage() }}
                                    </span>
                                </td>
                                <td>
                                    <div class="contact-name-cell">
                                        <div class="contact-avatar" style="background: {{ $bgColor }};">
                                            {{ $initials }}
                                        </div>
                                        <span class="contact-name">{{ $contact->name }}</span>
                                    </div>
                                </td>
                                <td style="color: var(--text-secondary);">{{ $contact->email ?: 'N/A' }}</td>
                                <td style="color: var(--text-secondary);">{{ $contact->phone ?: 'N/A' }}</td>
                                <td>
                                    {!! renderStatusBadge($status) !!}
                                </td>
                                <td>
                                    <div class="action-buttons-group">
                                        @if($contact->phone)
                                            <a href="tel:{{ $contact->phone }}" class="action-btn" title="Call" onclick="event.stopPropagation()">
                                                <i class="bi bi-telephone"></i>
                                            </a>
                                        @endif
                                        <button class="action-btn"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#followUpForm{{ $contact->id }}"
                                                title="Add Follow-up"
                                                onclick="event.stopPropagation()">
                                            <i class="bi bi-plus-circle"></i>
                                        </button>
                                        <button class="action-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#viewContactModal{{ $contact->id }}"
                                                title="View Details"
                                                onclick="event.stopPropagation()">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        
                                        {{-- Team Leader or Admin/SuperAdmin can edit/delete team members' contacts --}}
                                        @php
                                            $canEditDelete = auth()->user()->role == 2 || auth()->user()->role == 1 || (auth()->user()->role == 3 && $contact->user_id == $member->id);
                                        @endphp

                                        @if($canEditDelete)
                                            <a href="{{ route('contacts.edit', $contact->id) }}" class="action-btn" title="Edit" onclick="event.stopPropagation()">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING! Are you sure you want to delete this contact? This is irreversible.');" onclick="event.stopPropagation()">
                                                @csrf
                                                @method('DELETE')
                                                <button class="action-btn delete" title="Delete" type="submit">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            {{-- Collapsible Follow-up Form Row --}}
                            <tr>
                                <td colspan="7" style="padding: 0; border: none;">
                                    <div class="collapse" id="followUpForm{{ $contact->id }}">
                                        <div class="followup-form-row">
                                            <form action="{{ route('contacts.follow-up.store', $contact->id) }}" method="POST">
                                                @csrf
                                                <div class="row g-3 align-items-end">
                                                    <div class="col-md-3">
                                                        <label class="form-label" style="font-size: 13px; font-weight: 600; color: var(--text-secondary);">Follow-up Date</label>
                                                        <input type="date" name="follow_up_date" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label" style="font-size: 13px; font-weight: 600; color: var(--text-secondary);">Status</label>
                                                        <select name="status" class="form-select" required>
                                                            <option value="Attended">Attended</option>
                                                            <option value="Not Attended">Not Attended</option>
                                                            <option value="Rescheduled">Rescheduled</option>
                                                            <option value="Not Interested">Not Interested</option>
                                                            <option value="Warm">Warm</option>
                                                            <option value="Hot">Hot</option>
                                                            <option value="Cold">Cold</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label" style="font-size: 13px; font-weight: 600; color: var(--text-secondary);">Remarks</label>
                                                        <input type="text" name="remarks" class="form-control" placeholder="Optional remarks">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="submit" class="btn btn-primary-custom w-100">
                                                            <i class="bi bi-check-circle"></i> Save
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile List View --}}
            <div class="contact-mobile-list p-3">
                @foreach($contacts as $contact)
                    @php
                        $initials = strtoupper(substr($contact->name, 0, 1)) . (strpos($contact->name, ' ') !== false ? strtoupper(substr($contact->name, strpos($contact->name, ' ') + 1, 1)) : '');
                        $colors = ['#fbbf24','#22c55e','#ef4444','#3b82f6','#8b5cf6','#64748b'];
                        $bgColor = $colors[$loop->index % count($colors)];
                        $lastFollowUp = $contact->latestFollowUp;
                        $status = $lastFollowUp->status ?? 'N/A';
                    @endphp
                    <div class="contact-mobile-card" data-bs-toggle="modal" data-bs-target="#viewContactModal{{ $contact->id }}">
                        @if(auth()->user()->role >= 1)
                            <div class="position-absolute" style="top: 10px; left: 10px;" onclick="event.stopPropagation()">
                                <input type="checkbox" class="form-check-input contact-checkbox" value="{{ $contact->id }}">
                            </div>
                        @endif
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3 flex-grow-1">
                                <div class="contact-avatar" style="background: {{ $bgColor }};">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <div class="contact-name">{{ $contact->name }}</div>
                                    {!! renderStatusBadge($status) !!}
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                @if($contact->phone)
                                    <a href="tel:{{ $contact->phone }}" class="action-btn" onclick="event.stopPropagation()">
                                        <i class="bi bi-telephone"></i>
                                    </a>
                                @endif
                                <button class="action-btn"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#followUpFormMobile{{ $contact->id }}"
                                        onclick="event.stopPropagation()">
                                    <i class="bi bi-plus-circle"></i>
                                </button>
                                
                                {{-- Additional mobile actions (View/Edit/Delete) --}}
                                @php
                                    $canEditDelete = auth()->user()->role == 2 || auth()->user()->role == 1 || (auth()->user()->role == 3 && $contact->user_id == $member->id);
                                @endphp
                                <button class="action-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#viewContactModal{{ $contact->id }}"
                                    title="View Details"
                                    onclick="event.stopPropagation()">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @if($canEditDelete)
                                    <a href="{{ route('contacts.edit', $contact->id) }}" class="action-btn" title="Edit" onclick="event.stopPropagation()">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING! Are you sure you want to delete this contact? This is irreversible.');" onclick="event.stopPropagation()">
                                        @csrf
                                        @method('DELETE')
                                        <button class="action-btn delete" title="Delete" type="submit">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        <div class="small" style="color: var(--text-secondary); margin-left: 52px;">
                            <p class="mb-1"><i class="bi bi-envelope me-2"></i>{{ $contact->email ?: 'N/A' }}</p>
                            <p class="mb-0"><i class="bi bi-telephone me-2"></i>{{ $contact->phone ?: 'N/A' }}</p>
                        </div>
                        
                        {{-- Mobile Follow-up Form --}}
                        <div class="collapse mt-3" id="followUpFormMobile{{ $contact->id }}">
                            <div class="followup-form-row" style="border-radius: 8px;">
                                <form action="{{ route('contacts.follow-up.store', $contact->id) }}" method="POST">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label" style="font-size: 13px; font-weight: 600;">Date</label>
                                            <input type="date" name="follow_up_date" class="form-control" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label" style="font-size: 13px; font-weight: 600;">Status</label>
                                            <select name="status" class="form-select" required>
                                                <option value="Attended">Attended</option>
                                                <option value="Not Attended">Not Attended</option>
                                                <option value="Rescheduled">Rescheduled</option>
                                                <option value="Not Interested">Not Interested</option>
                                                <option value="Warm">Warm</option>
                                                <option value="Hot">Hot</option>
                                                <option value="Cold">Cold</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label" style="font-size: 13px; font-weight: 600;">Remarks</label>
                                            <input type="text" name="remarks" class="form-control">
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary-custom w-100">Save Follow-up</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            {{-- 2. FIX: Pagination Links with Appends --}}
            <div class="p-3 border-top">
                {{ $contacts->appends(request()->query())->links() }}
            </div>

        @else
            <div class="empty-state">
                <i class="bi bi-person-x"></i>
                <h5>No contacts found</h5>
                <p>No contacts found for {{ $member->name }} based on current filters.</p>
            </div>
        @endif
    </div>
</div>

{{-- Bulk Delete Confirmation Modal --}}
<div class="modal fade" id="bulkDeleteModal" tabindex="-1" aria-labelledby="bulkDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bulkDeleteModalLabel">
                    <i class="bi bi-exclamation-triangle text-danger me-2"></i>Confirm Bulk Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the selected contact(s)?</p>
                <p class="text-danger"><strong>This action cannot be undone.</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="deleteSelectedBtn">
                    <i class="bi bi-trash"></i> Delete Selected
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Import Contacts Modal --}}
<div class="modal fade" id="importContactsModal" tabindex="-1" aria-labelledby="importContactsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importContactsModalLabel">
                    <i class="bi bi-upload me-2"></i> Import Contacts
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('contacts.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <p class="mb-3" style="color: var(--text-secondary);">Upload a file (<strong>.csv, .xlsx, .xls</strong>) with the correct headers.</p>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Choose File</label>
                        <input type="file" name="file" accept=".csv,.xlsx,.xls" required class="form-control" style="height: 48px; border-radius: 8px;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-upload"></i> Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Export Contacts Modal --}}
<div class="modal fade" id="exportContactsModal" tabindex="-1" aria-labelledby="exportContactsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exportContactsModalLabel">
                    <i class="bi bi-download me-2"></i>Export Contacts
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Select the status type to export contacts</p>
                <div class="d-grid gap-2">
                    @php
                        $statuses = ['All', 'Attended', 'Not Attended', 'Rescheduled', 'Not Interested', 'Warm', 'Hot', 'Cold'];
                        $iconMap = [
                            'All' => 'bi-list-ul',
                            'Attended' => 'bi-check-circle',
                            'Not Attended' => 'bi-x-circle',
                            'Rescheduled' => 'bi-calendar-event',
                            'Not Interested' => 'bi-hand-thumbs-down',
                            'Warm' => 'bi-thermometer-half',
                            'Hot' => 'bi-fire',
                            'Cold' => 'bi-thermometer-snow',
                        ];
                    @endphp
                    @foreach($statuses as $status)
                        <a href="{{ route('contacts.export.status', ['status' => $status]) }}" 
                           class="btn btn-outline-primary text-start">
                            <i class="bi {{ $iconMap[$status] }} me-2"></i> Export - {{ $status }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- Add Contact Modal --}}
<div class="modal fade" id="addContactModal" tabindex="-1" aria-labelledby="addContactModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addContactModalLabel">
                    <i class="bi bi-person-plus me-2"></i>Add New Contact
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('contacts.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Enter full name" required style="height: 48px; border-radius: 8px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email address" style="height: 48px; border-radius: 8px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="Enter phone number" style="height: 48px; border-radius: 8px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Creation Date</label>
                            <input type="date" name="creation_date" class="form-control" style="height: 48px; border-radius: 8px;" value="{{ old('creation_date', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Quotation Date</label>
                            <input type="date" name="quotation_date" class="form-control" style="height: 48px; border-radius: 8px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="Enter location" style="height: 48px; border-radius: 8px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Contact Person</label>
                            <input type="text" name="contact_person" class="form-control" placeholder="Enter contact person" style="height: 48px; border-radius: 8px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Source</label>
                            <select name="source" id="sourceSelect" class="form-select" style="height: 48px; border-radius: 8px;" onchange="toggleSourceInput(this)">
                                <option value="">Select source</option>
                                <option value="Facebook">Facebook</option>
                                <option value="Instagram">Instagram</option>
                                <option value="LinkedIn">LinkedIn</option>
                                <option value="WhatsApp">WhatsApp</option>
                                <option value="Phone Call">Phone Call</option>
                                <option value="Website">Website</option>
                                <option value="Referral">Referral</option>
                                <option value="Walk-in">Walk-in</option>
                                <option value="Other">Other</option>
                            </select>
                            <input type="text" name="source_other" id="sourceOther" class="form-control mt-2" placeholder="Please specify" style="height: 48px; border-radius: 8px; display: none;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Sales Agent</label>
                            <input type="text" name="sales_agent" class="form-control" placeholder="Enter sales agent" style="height: 48px; border-radius: 8px;" value="{{ auth()->user()->name }}" readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-circle"></i> Add Contact
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View Contact Modals (Loop for each contact) --}}
@foreach($contacts as $contact)
<div class="modal fade" id="viewContactModal{{ $contact->id }}" tabindex="-1" aria-labelledby="viewContactModalLabel{{ $contact->id }}" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewContactModalLabel{{ $contact->id }}">{{ $contact->name }} - Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card shadow-sm" style="border-radius: var(--radius); border: 1px solid var(--border);">
                            <div class="card-body text-center">
                                @php
                                    $initials = strtoupper(substr($contact->name, 0, 1)) . (strpos($contact->name, ' ') !== false ? strtoupper(substr($contact->name, strpos($contact->name, ' ') + 1, 1)) : '');
                                    $colors = ['#fbbf24','#22c55e','#ef4444','#3b82f6','#8b5cf6','#64748b'];
                                    $bgColor = $colors[$loop->index % count($colors)];
                                @endphp
                                <div class="d-flex justify-content-center mb-3">
                                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center"
                                        style="width: 80px; height: 80px; font-size: 32px; background: {{ $bgColor }};">
                                        {{ $initials }}
                                    </div>
                                </div>
                                <h5 class="mb-3" style="color: var(--text-primary);">{{ $contact->name }}</h5>
                                <hr>
                                @php
                                    $latestFollowUp = $contact->latestFollowUp;
                                    $creationDateRaw = $contact->creation_date ?? $contact->created_at;
                                    $creationDate = $creationDateRaw ? Carbon::parse($creationDateRaw)->format('j M Y') : '--';
                                    $quotationDate = $contact->quotation_date ? Carbon::parse($contact->quotation_date)->format('j M Y') : '--';
                                @endphp
                                <div class="text-start small">
                                    <p class="mb-2"><strong>Email:</strong> {{ $contact->email ?? '--' }}</p>
                                    <p class="mb-2"><strong>Phone:</strong> {{ $contact->phone ?? '--' }}</p>
                                    <p class="mb-2"><strong>Organization:</strong> {{ $contact->organization_name ?? '--' }}</p>
                                    <p class="mb-2"><strong>Contact Person:</strong> {{ $contact->contact_person ?? '--' }}</p>
                                    <p class="mb-2"><strong>Location:</strong> {{ $contact->location ?? '--' }}</p>
                                    <p class="mb-2"><strong>Source:</strong> {{ $contact->source ?? '--' }}</p>
                                    <p class="mb-2"><strong>Sales Agent:</strong> {{ $contact->sales_agent ?? '--' }}</p>
                                    <p class="mb-2"><strong>Creation Date:</strong> {{ $creationDate }}</p>
                                    <p class="mb-2"><strong>Quotation Date:</strong> {{ $quotationDate }}</p>
                                    <p class="mb-2"><strong>Notes:</strong> {{ $contact->notes ?? '--' }}</p>

                                    @if($contact->extra_data)
                                        <hr class="my-3">
                                        @foreach($contact->extra_data as $key => $value)
                                            <p class="mb-2"><strong>{{ ucwords(str_replace(['_', '-'], ' ', $key)) }}:</strong> {{ $value ?? '--' }}</p>
                                        @endforeach
                                    @endif

                                    <hr class="my-3">
                                    <p class="mb-2">
                                        <strong>Latest Status:</strong>
                                        {!! renderStatusBadge($latestFollowUp->status ?? 'N/A') !!}
                                    </p>
                                    <p class="mb-2"><strong>Latest Remarks:</strong> {{ $latestFollowUp->remarks ?? '--' }}</p>
                                    @if($latestFollowUp)
                                        <p class="text-muted">
                                            <i class="bi bi-clock-history"></i>
                                            {{ Carbon::parse($latestFollowUp->follow_up_date)->format('j M Y, g:i A') }}
                                        </p>
                                    @endif
                                </div>
                                @if($contact->phone)
                                    <a href="tel:{{ $contact->phone }}" class="btn btn-primary-custom mt-3 w-100">
                                        <i class="bi bi-telephone"></i>Call {{ $contact->phone }}
                                    </a>
                                @endif
                                <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-secondary-custom mt-2 w-100">
                                    <i class="bi bi-pencil"></i>Edit Contact
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card shadow-sm p-3" style="border-radius: var(--radius); border: 1px solid var(--border);">
                            <h5 class="fw-bold mb-3" style="color: var(--text-primary);">
                                <i class="bi bi-clock-history me-2"></i>Activity Timeline
                            </h5>
                            @if($contact->followUps->count())
                                <div style="max-height: 400px; overflow-y: auto;">
                                    @foreach($contact->followUps->sortByDesc('follow_up_date') as $followUp)
                                        <div class="alert d-flex align-items-start mb-3" style="background: var(--bg-main); border: 1px solid var(--border); border-radius: 10px;">
                                            <div class="me-3">
                                                <span class="btn btn-sm rounded-circle" style="background: rgba(174, 199, 54, 0.1); color: var(--primary); width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-gear-fill"></i>
                                                </span>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="mb-1">
                                                    <strong>Status:</strong>
                                                    {!! renderStatusBadge($followUp->status ?? 'N/A') !!}
                                                </div>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($followUp->follow_up_date)->format('j M Y, g:i A') }}
                                                    — By {{ $contact->name }}
                                                </small>
                                                @if($followUp->remarks)
                                                    <p class="mt-2 mb-0 small">{{ $followUp->remarks }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-muted text-center py-4">
                                    <i class="bi bi-clock-history" style="font-size: 48px; opacity: 0.3;"></i>
                                    <p>No follow-ups found.</p>
                                </div>
                            @endif

                            <hr class="my-4">
                            <h6 class="fw-bold mb-3" style="color: var(--text-primary);">Add Follow-Up</h6>
                            <form action="{{ route('contacts.follow-up.store', $contact->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="contact_id" value="{{ $contact->id }}">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label" style="font-size: 13px; font-weight: 600;">Date</label>
                                        <input type="date" name="follow_up_date" class="form-control" required style="height: 44px; border-radius: 8px;">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" style="font-size: 13px; font-weight: 600;">Status</label>
                                        <select name="status" class="form-select" required style="height: 44px; border-radius: 8px;">
                                            <option value="Attended">Attended</option>
                                            <option value="Not Attended">Not Attended</option>
                                            <option value="Rescheduled">Rescheduled</option>
                                            <option value="Not Interested">Not Interested</option>
                                            <option value="Warm">Warm</option>
                                            <option value="Hot">Hot</option>
                                            <option value="Cold">Cold</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label" style="font-size: 13px; font-weight: 600;">Remarks</label>
                                        <input type="text" name="remarks" class="form-control" placeholder="Optional" style="height: 44px; border-radius: 8px;">
                                    </div>
                                </div>
                                <div class="text-end mt-3">
                                    <button class="btn btn-primary-custom">
                                        <i class="bi bi-plus-circle"></i> Add Follow-Up
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach


@if(auth()->user()->role == 1 || auth()->user()->role == 2 || auth()->user()->role == 3)
<script>
    // Toggle source input field
    function toggleSourceInput(selectElement) {
        const sourceOther = document.getElementById('sourceOther');
        const sourceSelect = document.getElementById('sourceSelect');
        
        if (selectElement.value === 'Other') {
            sourceOther.style.display = 'block';
            sourceOther.required = true;
            sourceSelect.removeAttribute('name');
            sourceOther.setAttribute('name', 'source');
        } else {
            sourceOther.style.display = 'none';
            sourceOther.required = false;
            sourceOther.removeAttribute('name');
            sourceSelect.setAttribute('name', 'source');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('selectAllContacts');
        const contactCheckboxes = document.querySelectorAll('.contact-checkbox');
        const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
        const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
        const actionDeleteButtons = document.querySelectorAll('.action-btn.delete');

        // Toggle visibility of the floating bulk delete button
        function toggleBulkDeleteButton() {
            const selectedCount = document.querySelectorAll('.contact-checkbox:checked').length;
            if (selectedCount > 0) {
                bulkDeleteBtn.style.display = 'block';
                bulkDeleteBtn.innerHTML = `<i class="bi bi-trash"></i> Delete ${selectedCount} Selected`;
            } else {
                bulkDeleteBtn.style.display = 'none';
            }
        }

        // Select/Deselect All
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                contactCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                toggleBulkDeleteButton();
            });
        }
        
        // Individual checkbox change
        contactCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                toggleBulkDeleteButton();
                
                // Update 'select all' state
                const totalCheckboxes = contactCheckboxes.length;
                const checkedCheckboxes = document.querySelectorAll('.contact-checkbox:checked').length;
                
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = totalCheckboxes > 0 && checkedCheckboxes === totalCheckboxes;
                    selectAllCheckbox.indeterminate = checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes;
                }
            });
        });
        
        // Handle floating bulk delete button click
        if (bulkDeleteBtn) {
             bulkDeleteBtn.addEventListener('click', function() {
                const selectedCount = document.querySelectorAll('.contact-checkbox:checked').length;
                if (selectedCount > 0) {
                    const bulkDeleteModal = new bootstrap.Modal(document.getElementById('bulkDeleteModal'));
                    document.getElementById('bulkDeleteModalLabel').innerHTML = `<i class="bi bi-exclamation-triangle text-danger me-2"></i>Confirm Bulk Delete (${selectedCount} items)`;
                    bulkDeleteModal.show();
                }
            });
        }

        // Handle confirmation modal delete button click
        if (deleteSelectedBtn) {
            deleteSelectedBtn.addEventListener('click', function() {
                const checkedCheckboxes = document.querySelectorAll('.contact-checkbox:checked');
                const contactIds = Array.from(checkedCheckboxes).map(cb => cb.value);
                
                // Perform AJAX bulk delete
                fetch('{{ route("contacts.bulk-delete") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ contact_ids: contactIds })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting contacts.');
                });
                
                // Hide modal after action initiation
                bootstrap.Modal.getInstance(document.getElementById('bulkDeleteModal'))?.hide();
            });
        }

        // Intercept single delete form submissions
        actionDeleteButtons.forEach(deleteBtn => {
            const form = deleteBtn.closest('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Check how many contacts are selected
                    const checkedCount = document.querySelectorAll('.contact-checkbox:checked').length;
                    if (checkedCount <= 1) {
                        // Allow single delete to proceed if confirmed (default browser confirm)
                    } else {
                         // If bulk selected, prevent single delete and show bulk modal
                        e.preventDefault();
                        e.stopPropagation();
                        // Call the bulk delete function
                        document.getElementById('bulkDeleteBtn').click(); 
                    }
                });
            }
        });
        
        // Initial state check
        if (contactCheckboxes.length > 0) {
            contactCheckboxes[0].dispatchEvent(new Event('change')); // Trigger initial update
        }
    });
</script>
@endif
@endsection