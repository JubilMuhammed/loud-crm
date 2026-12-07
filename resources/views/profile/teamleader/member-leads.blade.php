@extends('layouts.app')

@section('content')

@php
    Illuminate\Pagination\Paginator::useBootstrap();
    use Carbon\Carbon;
    use Illuminate\Support\Str;

    // Define colors for initials/avatars to match the provided leads.index.blade.php
    $colors = ['#fbbf24','#22c55e','#ef4444','#3b82f6','#8b5cf6','#64748b'];

    // Utility function to generate a consistent status badge class name
    if (!function_exists('getLeadStatusClass')) {
        function getLeadStatusClass($status) {
            switch ($status) {
                case 'Attended': return 'attended';
                case 'Not Attended': return 'not-attended';
                case 'Rescheduled': return 'rescheduled';
                case 'Not Interested': return 'not-attended';
                case 'Warm': return 'warm';
                case 'Hot': return 'hot';
                case 'Cold': return 'cold';
                default: return 'n-a';
            }
        }
    }
    // You must ensure renderStatusBadge is available globally or inline its logic here
    if (!function_exists('renderStatusBadge')) {
        function renderStatusBadge(string $status): string {
            $status = trim($status);
            $class = getLeadStatusClass($status);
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

{{-- INJECTED STYLES from leads.index.blade.php --}}
<style>
    /* ... (Your styles remain unchanged here to maintain visual consistency) ... */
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

    /* Leads Table specific styles */
    .leads-table {
        width: 100%;
        border-collapse: collapse;
    }

    .leads-table thead {
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.1), rgba(255, 255, 255, 0));
        border-bottom: 1px solid var(--border);
    }

    .leads-table th {
        padding: 16px 20px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .leads-table td {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        color: var(--text-primary);
        vertical-align: middle;
        transition: var(--transition);
    }
    
    .leads-table tbody tr:hover {
        background: var(--bg-main);
    }
    
    .leads-table tbody tr:last-child td {
        border-bottom: none;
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
    
    .status-badge.n-a {
        background: rgba(100, 116, 139, 0.1);
        color: #64748b;
        border: 1px solid rgba(100, 116, 139, 0.2);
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
    .lead-mobile-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 16px;
        border: 1px solid var(--border);
        margin-bottom: 12px;
        transition: var(--transition);
    }

    .lead-mobile-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--primary);
    }
    
    .lead-list {
        padding: 0 16px;
    }
    
    .lead-details {
        padding-left: 52px;
        font-size: 0.875rem;
    }
    
    .lead-details p {
        color: var(--text-secondary);
    }
    

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .contacts-container {
            padding: 20px 0; /* Remove horizontal padding */
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start !important;
            padding: 0 16px;
        }

        .action-buttons {
            width: 100%;
            flex-direction: row; /* Keep buttons side-by-side on mobile */
            justify-content: space-between;
        }
        
        .action-buttons > * {
            flex-grow: 1;
        }


        .btn-primary-custom,
        .btn-secondary-custom {
            /* width: 100%; - Removed to allow side-by-side */
            justify-content: center;
        }
        
        .search-filter-card {
            padding: 16px;
            margin: 0 16px 24px 16px;
        }
        
        .pagination-controls {
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
        }
        
        .pagination-controls > * {
            flex: 1 1 45%;
        }
        
        .pagination-controls .d-flex {
            flex: 1 1 100%;
            justify-content: flex-end;
        }

        .leads-table {
            display: none;
        }

        .lead-mobile-list {
            display: block;
        }
    }

    @media (min-width: 769px) {
        .lead-mobile-list {
            display: none;
        }
    }
    /* Bulk delete mode styling for leads */
    .action-btn.delete.bulk-mode {
        background: #dc2626 !important;
        border-color: #dc2626 !important;
        color: white !important;
        position: relative;
        animation: pulseRed 2s ease-in-out infinite;
    }

    @keyframes pulseRed {
        0%, 100% { 
            box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.7);
        }
        50% { 
            box-shadow: 0 0 0 6px rgba(220, 38, 38, 0);
        }
    }

    .action-btn.delete.bulk-mode i {
        color: white !important;
    }

    /* Ensure checkbox doesn't interfere with row clicks */
    .lead-checkbox {
        cursor: pointer;
        z-index: 10;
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
                    <li class="breadcrumb-item active" aria-current="page" style="color: var(--text-secondary);">{{ $member->name }}'s Leads</li>
                </ol>
            </nav>
            <h2>Leads by {{ $member->name }}</h2>
        </div>
        <div class="action-buttons">
            {{-- Back Button --}}
            <a href="{{ route('teamleader.members.index') }}" class="btn btn-secondary-custom">
                <i class="bi bi-arrow-left"></i> Back
            </a>
            
            {{-- Import Leads Button --}}
            @if(auth()->user()->canImportLead())
                <button class="btn btn-secondary-custom" data-bs-toggle="modal" data-bs-target="#importLeadsModal">
                    <i class="bi bi-upload"></i> Import
                </button>
            @endif
            
            {{-- Export Leads Button --}}
            <button class="btn btn-secondary-custom" data-bs-toggle="modal" data-bs-target="#exportLeadsModal">
                <i class="bi bi-download"></i> Export
            </button>
            
            {{-- Add Lead Button --}}
            @if(auth()->user()->canAddLead())
                <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addLeadModal">
                    <i class="bi bi-plus-circle"></i> Add Lead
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

    {{-- Bulk Delete Button (Visible if user has Admin/SA/TL role) --}}
    @if(auth()->user()->role == 1 || auth()->user()->role == 2 || auth()->user()->role == 3)
        <button class="btn btn-danger" id="bulkDeleteBtn" style="display: none;" data-bs-toggle="modal" data-bs-target="#bulkDeleteModal">
            <i class="bi bi-trash"></i> Delete Selected
        </button>
    @endif

    {{-- Search and Filter Section --}}
    <div class="search-filter-card">
        {{-- ⭐ FIX: Form action targets the correct member route/ID and uses GET for filters ⭐ --}}
        <form method="GET" action="{{ route('teamleader.member.leads', $member->id) }}" id="searchFilterForm">
            <div class="row g-3 align-items-end">
                {{-- Search Input --}}
                <div class="col-md-3">
                    <div class="search-input-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text"
                               class="form-control"
                               placeholder="Search leads..."
                               name="search"
                               value="{{ request('search') }}"
                               id="searchInput">
                    </div>
                </div>

                {{-- Status Filter (Operational) --}}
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

                {{-- Pagination Controls (Per Page) --}}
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
                            {{ $leads->firstItem() ?? 0 }} - {{ $leads->lastItem() ?? 0 }} of {{ $leads->total() }}
                        </span>
                        <div class="d-flex gap-2">
                            <a href="{{ $leads->previousPageUrl() ?? '#' }}"
                               class="pagination-btn {{ $leads->onFirstPage() ? 'disabled' : '' }}">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                            <a href="{{ $leads->nextPageUrl() ?? '#' }}"
                               class="pagination-btn {{ !$leads->hasMorePages() ? 'disabled' : '' }}">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Leads Table (Desktop) --}}
    <div class="contacts-table-card">
        @if($leads->count())
            <div class="table-responsive">
                <table class="leads-table d-none d-md-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">
                                @if(auth()->user()->role >= 1)
                                    <input type="checkbox" class="form-check-input" id="selectAllLeads">
                                @endif
                            </th>
                            <th style="width: 60px;">ID</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>City</th>
                            <th>Questions</th>
                            <th>Follow-up Date</th>
                            <th>Status</th>
                            <th style="width: 180px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $lead)
                            @php
                                $initials = strtoupper(substr($lead->name, 0, 1)) . (strpos($lead->name, ' ') !== false ? strtoupper(substr($lead->name, strpos($lead->name, ' ') + 1, 1)) : '');
                                $bgColor = $colors[$loop->index % count($colors)];
                                $lastFollowUp = $lead->latestFollowUp;
                                $status = $lastFollowUp->status ?? 'N/A';
                                $statusClass = getLeadStatusClass($status);
                            @endphp
                            <tr onclick="event.target.tagName !== 'BUTTON' && event.target.tagName !== 'A' && event.target.tagName !== 'INPUT' ? bootstrap.Modal.getOrCreateInstance(document.querySelector('#viewLeadModal{{ $lead->id }}')).show() : null">
                                <td onclick="event.stopPropagation()">
                                    @if(auth()->user()->role >= 1)
                                        <input type="checkbox" class="form-check-input lead-checkbox" value="{{ $lead->id }}">
                                    @endif
                                </td>
                                <td><span style="font-weight: 600;">{{ $lead->id }}</span></td>
                                <td>
                                    <div class="contact-name-cell">
                                        <div class="contact-avatar" style="background: {{ $bgColor }};">
                                            {{ $initials }}
                                        </div>
                                        <span class="contact-name">{{ $lead->name }}</span>
                                    </div>
                                </td>
                                <td style="color: var(--text-secondary); font-size: 14px;">
                                    <i class="bi bi-envelope me-1"></i>{{ $lead->email ?: 'N/A' }}<br>
                                    <i class="bi bi-telephone me-1"></i>{{ $lead->phone ?: 'N/A' }}
                                </td>
                                <td style="color: var(--text-secondary);">{{ $lead->city ?: 'N/A' }}</td>
                                <td style="color: var(--text-secondary);">
                                    @if($lead->questions)
                                        <span class="small" title="{{ strip_tags($lead->questions) }}">
                                            {{ Str::limit(strip_tags($lead->questions), 40) }}
                                        </span>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td style="color: var(--text-secondary);">
                                    {{ $lead->latestFollowUp ? \Carbon\Carbon::parse($lead->latestFollowUp->follow_up_date)->format('j M Y') : 'N/A' }}
                                </td>
                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons-group">
                                        @if($lead->phone)
                                            <a href="tel:{{ $lead->phone }}" class="action-btn" title="Call" onclick="event.stopPropagation()">
                                                <i class="bi bi-telephone"></i>
                                            </a>
                                        @endif
                                        <button class="action-btn"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#followUpForm{{ $lead->id }}"
                                                title="Add Follow-up"
                                                onclick="event.stopPropagation()">
                                            <i class="bi bi-plus-circle"></i>
                                        </button>
                                        <button class="action-btn"
                                                data-bs-toggle="modal"
                                                data-bs-target="#viewLeadModal{{ $lead->id }}"
                                                title="View Details"
                                                onclick="event.stopPropagation()">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <a href="{{ route('leads.edit', $lead->id) }}" class="action-btn" title="Edit" onclick="event.stopPropagation()">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('leads.convert', $lead->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to convert this lead to a contact?');" onclick="event.stopPropagation()">
                                            @csrf
                                            <button class="action-btn" title="Convert to Contact" type="submit" style="color: var(--primary); border-color: var(--primary-light);">
                                                <i class="bi bi-person-plus-fill"></i>
                                            </button>
                                        </form>
                                        @php
                                            $canDeleteLead = auth()->user()->role == 2 || auth()->user()->role == 3 || auth()->id() == $lead->created_by;
                                        @endphp
                                        @if($canDeleteLead)
                                            <form action="{{ route('leads.destroy', $lead->id) }}" method="POST" class="d-inline" onsubmit="return confirm('WARNING! Are you sure you want to delete this lead? This is irreversible.');" onclick="event.stopPropagation()">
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
                                <td colspan="9" style="padding: 0; border: none;">
                                    <div class="collapse" id="followUpForm{{ $lead->id }}">
                                        <div class="followup-form-row">
                                            <form action="{{ route('leads.follow-up.store', $lead->id) }}" method="POST">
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
            <div class="lead-mobile-list p-3">
                @foreach($leads as $lead)
                    @php
                        $initials = strtoupper(substr($lead->name, 0, 1)) . (strpos($lead->name, ' ') !== false ? strtoupper(substr($lead->name, strpos($lead->name, ' ') + 1, 1)) : '');
                        $bgColor = $colors[$loop->index % count($colors)];
                        $lastFollowUp = $lead->latestFollowUp;
                        $status = $lastFollowUp->status ?? 'N/A';
                        $statusClass = getLeadStatusClass($status);
                    @endphp
                    <div class="lead-mobile-card" data-bs-toggle="modal" data-bs-target="#viewLeadModal{{ $lead->id }}">
                        @if(auth()->user()->role >= 1)
                            <div class="position-absolute" style="top: 10px; left: 10px;" onclick="event.stopPropagation()">
                                <input type="checkbox" class="form-check-input lead-checkbox" value="{{ $lead->id }}">
                            </div>
                        @endif
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3 flex-grow-1">
                                <div class="contact-avatar" style="background: {{ $bgColor }};">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <div class="contact-name">{{ $lead->name }}</div>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $status }}
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                @if($lead->phone)
                                    <a href="tel:{{ $lead->phone }}" class="action-btn" onclick="event.stopPropagation()">
                                        <i class="bi bi-telephone"></i>
                                    </a>
                                @endif
                                <button class="action-btn"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#followUpFormMobile{{ $lead->id }}"
                                        onclick="event.stopPropagation()">
                                    <i class="bi bi-plus-circle"></i>
                                </button>
                                
                                {{-- Dropdown for more actions --}}
                                <div class="dropdown">
                                    <button class="action-btn" type="button" id="dropdownMenuButtonMobile{{ $lead->id }}" data-bs-toggle="dropdown" aria-expanded="false" onclick="event.stopPropagation()">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButtonMobile{{ $lead->id }}">
                                        <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#viewLeadModal{{ $lead->id }}"><i class="bi bi-eye me-2"></i>View Details</button></li>
                                        <li><a href="{{ route('leads.edit', $lead->id) }}" class="dropdown-item"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                        <li>
                                            <form action="{{ route('leads.convert', $lead->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to convert this lead to a contact?');">
                                                @csrf
                                                <button class="dropdown-item text-primary" type="submit">
                                                    <i class="bi bi-person-plus-fill me-2"></i>Convert to Contact
                                                </button>
                                            </form>
                                        </li>
                                        @php
                                            $canDeleteLead = auth()->user()->role == 2 || auth()->user()->role == 3 || auth()->id() == $lead->created_by;
                                        @endphp
                                        @if($canDeleteLead)
                                            <li>
                                                <form action="{{ route('leads.destroy', $lead->id) }}" method="POST" onsubmit="return confirm('WARNING! Are you sure you want to delete this lead? This is irreversible.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="dropdown-item text-danger" type="submit"><i class="bi bi-trash me-2"></i>Delete</button>
                                                </form>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="small lead-details">
                            <p class="mb-1"><i class="bi bi-envelope me-2"></i>{{ $lead->email ?: 'N/A' }}</p>
                            <p class="mb-1"><i class="bi bi-telephone me-2"></i>{{ $lead->phone ?: 'N/A' }}</p>
                            <p class="mb-0"><i class="bi bi-geo-alt me-2"></i>{{ $lead->city ?: 'N/A' }}</p>
                        </div>
                        
                        {{-- Mobile Follow-up Form --}}
                        <div class="collapse mt-3" id="followUpFormMobile{{ $lead->id }}">
                            <div class="followup-form-row" style="border-radius: 8px;">
                                <form action="{{ route('leads.follow-up.store', $lead->id) }}" method="POST">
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
                                        <div class="col-12 mt-3">
                                            <button type="submit" class="btn btn-primary-custom w-100">Save Follow-up</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-person-x"></i>
                <h5>No leads found</h5>
                <p>No leads found for {{ $member->name }} based on current filters.</p>
                @if(auth()->user()->canAddLead())
                    <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addLeadModal">
                        <i class="bi bi-plus-circle"></i> Add Lead
                    </button>
                @endif
            </div>
        @endif
    </div>
    
    {{-- Pagination outside card on desktop, inside on mobile --}}
    <div class="d-none d-md-block mt-4">
        {{-- ⭐ FIX: Appends query strings to pagination links ⭐ --}}
        {{ $leads->appends(request()->query())->links() }}
    </div>
</div>

{{-- Add Lead Modal --}}
{{-- ... (modal content copied from leads.index.blade.php) ... --}}
<div class="modal fade" id="addLeadModal" tabindex="-1" aria-labelledby="addLeadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addLeadModalLabel">
                    <i class="bi bi-person-plus me-2"></i>Add New Lead
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('leads.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Enter full name" required style="height: 48px; border-radius: 8px;">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Email Address<span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email address" style="height: 48px; border-radius: 8px;">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Phone Number<span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="Enter phone number" style="height: 48px; border-radius: 8px;">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-medium">City<span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control" placeholder="Enter city" style="height: 48px; border-radius: 8px;">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-medium">Questions</label>
                            <textarea name="questions" class="form-control" rows="2" placeholder="Enter questions" style="border-radius: 8px;"></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-medium">Answers</label>
                            <textarea name="answers" class="form-control" rows="2" placeholder="Enter answers" style="border-radius: 8px;"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Creation Date</label>
                            <input type="date" name="creation_date" class="form-control" style="height: 48px; border-radius: 8px;"value="{{ old('creation_date', date('Y-m-d')) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium">Quotation Date</label>
                            <input type="date" name="quotation_date" class="form-control" style="height: 48px; border-radius: 8px;">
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
                        <i class="bi bi-check-circle"></i> Add Lead
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Import Leads Modal --}}
{{-- ... (modal content copied from leads.index.blade.php) ... --}}
<div class="modal fade" id="importLeadsModal" tabindex="-1" aria-labelledby="importLeadsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importLeadsModalLabel">
                    <i class="bi bi-upload me-2"></i> Import Leads
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('leads.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <p class="mb-3" style="color: var(--text-secondary);">Upload a file (<strong>.csv, .xlsx, .xls</strong>) with the correct headers.</p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Choose File</label>
                        <input type="file" name="file" accept=".csv,.xlsx,.xls" required class="form-control" style="height: 48px; border-radius: 8px;">
                        @error('file')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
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

{{-- Export Leads Modal --}}
{{-- ... (modal content copied from leads.index.blade.php) ... --}}
<div class="modal fade" id="exportLeadsModal" tabindex="-1" aria-labelledby="exportLeadsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exportLeadsModalLabel">
                    <i class="bi bi-download me-2"></i>Export Leads
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3">Select the status type to export leads</p>
                <div class="d-grid gap-2">
                    @php
                        // Configuration for lead statuses
                        $statuses = [
                            'All' => ['icon' => 'bi-list-ul', 'bg' => 'btn-outline-secondary', 'text' => 'text-dark'],
                            'Attended' => ['icon' => 'bi-check-circle', 'bg' => 'btn-outline-success', 'text' => 'text-success'],
                            'Not Attended' => ['icon' => 'bi-x-circle', 'bg' => 'btn-outline-danger', 'text' => 'text-danger'],
                            'Rescheduled' => ['icon' => 'bi-calendar-event', 'bg' => 'btn-outline-warning', 'text' => 'text-warning'],
                            'Not Interested' => ['icon' => 'bi-hand-thumbs-down', 'bg' => 'btn-outline-dark', 'text' => 'text-dark'],
                            'Warm' => ['icon' => 'bi-thermometer-half', 'bg' => 'btn-outline-info', 'text' => 'text-info'],
                            'Hot' => ['icon' => 'bi-fire', 'bg' => 'btn-outline-danger', 'text' => 'text-danger'],
                            'Cold' => ['icon' => 'bi-thermometer-snow', 'bg' => 'btn-outline-primary', 'text' => 'text-primary'],
                        ];
                    @endphp

                    @foreach($statuses as $status => $config)
                        <a href="{{ route('leads.export.status', ['status' => $status]) }}"
                            class="btn {{ $config['bg'] }} {{ $config['text'] }} text-start">
                            <i class="{{ $config['icon'] }} me-2"></i> Export - {{ $status }}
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

{{-- View Lead Modals (Loop for each lead) --}}
@foreach($leads as $lead)
<div class="modal fade" id="viewLeadModal{{ $lead->id }}" tabindex="-1" aria-labelledby="viewLeadModalLabel{{ $lead->id }}" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewLeadModalLabel{{ $lead->id }}">{{ $lead->name }} - Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card shadow-sm" style="border-radius: var(--radius); border: 1px solid var(--border);">
                            <div class="card-body text-center">
                                @php
                                    $initials = strtoupper(substr($lead->name, 0, 1)) . (strpos($lead->name, ' ') !== false ? strtoupper(substr($lead->name, strpos($lead->name, ' ') + 1, 1)) : '');
                                    $bgColor = $colors[$loop->index % count($colors)];
                                @endphp
                                <div class="d-flex justify-content-center mb-3">
                                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center"
                                        style="width: 80px; height: 80px; font-size: 32px; background: {{ $bgColor }};">
                                        {{ $initials }}
                                    </div>
                                </div>
                                <h5 class="mb-3" style="color: var(--text-primary);">{{ $lead->name }}</h5>
                                <hr>
                                @php
                                    $latestFollowUp = $lead->latestFollowUp;
                                    $creationDate = $lead->creation_date ? Carbon::parse($lead->creation_date)->format('j M Y') : '--';
                                    $quotationDate = $lead->quotation_date ? Carbon::parse($lead->quotation_date)->format('j M Y') : '--';
                                    $status = $latestFollowUp->status ?? 'N/A';
                                    $statusClass = getLeadStatusClass($status);
                                @endphp
                                <div class="text-start small">
                                    <p class="mb-2"><strong>Email:</strong> {{ $lead->email ?? '--' }}</p>
                                    <p class="mb-2"><strong>Phone:</strong> {{ $lead->phone ?? '--' }}</p>
                                    <p class="mb-2"><strong>City:</strong> {{ $lead->city ?? '--' }}</p>
                                    <p class="mb-2"><strong>Contact Person:</strong> {{ $lead->contact_person ?? '--' }}</p>
                                    <p class="mb-2"><strong>Source:</strong> {{ $lead->source ?? '--' }}</p>
                                    <p class="mb-2"><strong>Sales Agent:</strong> {{ $lead->sales_agent ?? '--' }}</p>
                                    <p class="mb-2"><strong>Creation Date:</strong> {{ $creationDate }}</p>
                                    <p class="mb-2"><strong>Quotation Date:</strong> {{ $quotationDate }}</p>
                                    
                                    <hr class="my-3">
                                    <p class="mb-2"><strong>Questions:</strong> {{ $lead->questions ?? '--' }}</p>
                                    <p class="mb-2"><strong>Answers:</strong> {{ $lead->answers ?? '--' }}</p>
                                    
                                    @if($lead->extra_data)
                                        <hr class="my-3">
                                        @foreach($lead->extra_data as $key => $value)
                                            <p class="mb-2"><strong>{{ ucwords(str_replace(['_', '-'], ' ', $key)) }}:</strong> {{ $value ?? '--' }}</p>
                                        @endforeach
                                    @endif

                                    <hr class="my-3">
                                    <p class="mb-2">
                                        <strong>Latest Status:</strong>
                                        <span class="status-badge {{ $statusClass }}">{{ $status }}</span>
                                    </p>
                                    <p class="mb-2"><strong>Latest Remarks:</strong> {{ $latestFollowUp->remarks ?? '--' }}</p>
                                    @if($latestFollowUp)
                                        <p class="text-muted">
                                            <i class="bi bi-clock-history"></i>
                                            {{ Carbon::parse($latestFollowUp->follow_up_date)->format('j M Y, g:i A') }}
                                        </p>
                                    @endif
                                </div>
                                @if($lead->phone)
                                    <a href="tel:{{ $lead->phone }}" class="btn btn-primary-custom mt-3 w-100">
                                        <i class="bi bi-telephone"></i>Call {{ $lead->phone }}
                                    </a>
                                @endif
                                <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-secondary-custom mt-2 w-100">
                                    <i class="bi bi-pencil"></i>Edit Lead
                                </a>
                                
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card shadow-sm p-3" style="border-radius: var(--radius); border: 1px solid var(--border);">
                            <h5 class="fw-bold mb-3" style="color: var(--text-primary);">
                                <i class="bi bi-clock-history me-2"></i>Activity Timeline
                            </h5>
                            @if($lead->followUps->count())
                                <div style="max-height: 400px; overflow-y: auto;">
                                    @foreach($lead->followUps->sortByDesc('follow_up_date') as $followUp)
                                        @php $fuStatusClass = getLeadStatusClass($followUp->status ?? 'N/A'); @endphp
                                        <div class="alert d-flex align-items-start mb-3" style="background: var(--bg-main); border: 1px solid var(--border); border-radius: 10px;">
                                            <div class="me-3">
                                                <span class="btn btn-sm rounded-circle" style="background: rgba(174, 199, 54, 0.1); color: var(--primary); width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-gear-fill"></i>
                                                </span>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="mb-1">
                                                    <strong>Status:</strong>
                                                    <span class="status-badge {{ $fuStatusClass }}">{{ $followUp->status ?? 'N/A' }}</span>
                                                </div>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($followUp->follow_up_date)->format('j M Y, g:i A') }}
                                                    — By {{ $lead->name }}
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
                            <form action="{{ route('leads.follow-up.store', $lead->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="contact_id" value="{{ $lead->id }}">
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


{{-- JavaScript for bulk delete and general functionality --}}
@if(auth()->user()->role == 1 || auth()->user()->role == 2 || auth()->user()->role == 3)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('selectAllLeads');
        const leadCheckboxes = document.querySelectorAll('.lead-checkbox');
        const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
        const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
        const actionDeleteButtons = document.querySelectorAll('.action-btn.delete');

        // Toggle visibility of the floating bulk delete button
        function toggleBulkDeleteButton() {
            const selectedCount = document.querySelectorAll('.lead-checkbox:checked').length;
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
                leadCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                toggleBulkDeleteButton();
            });
        }
        
        // Individual checkbox change
        leadCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                toggleBulkDeleteButton();
                
                // Update 'select all' state
                const totalCheckboxes = leadCheckboxes.length;
                const checkedCheckboxes = document.querySelectorAll('.lead-checkbox:checked').length;
                
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = totalCheckboxes > 0 && checkedCheckboxes === totalCheckboxes;
                    selectAllCheckbox.indeterminate = checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes;
                }
            });
        });
        
        // Handle floating bulk delete button click
        if (bulkDeleteBtn) {
             bulkDeleteBtn.addEventListener('click', function() {
                const selectedCount = document.querySelectorAll('.lead-checkbox:checked').length;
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
                const checkedCheckboxes = document.querySelectorAll('.lead-checkbox:checked');
                const leadIds = Array.from(checkedCheckboxes).map(cb => cb.value);
                
                // Perform AJAX bulk delete
                fetch('{{ route("leads.bulk-delete") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ lead_ids: leadIds })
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
                    alert('An error occurred while deleting leads.');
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
                    // Check how many leads are selected
                    const checkedCount = document.querySelectorAll('.lead-checkbox:checked').length;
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
        if (leadCheckboxes.length > 0) {
            leadCheckboxes[0].dispatchEvent(new Event('change')); // Trigger initial update
        }

        // Global search/filter handling
        const searchInput = document.getElementById('searchInput');
        const searchForm = document.getElementById('searchFilterForm');

        if (searchInput && searchForm) {
            searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    searchForm.submit();
                }
            });
        }
    });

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
</script>
@endif
@endsection