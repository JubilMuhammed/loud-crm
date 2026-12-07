@extends('layouts.app')

@section('content')

@php
    use Carbon\Carbon;
    $hiddenItems = session('hidden_recent_items', []);
    // Note: The renderStatusBadge function is assumed to be defined elsewhere (e.g., in a helper file or AppServiceProvider) for the badges to work.
    if (!function_exists('renderStatusBadge')) {
        function renderStatusBadge($status) {
            $class = match($status) {
                'New' => 'bg-primary text-white',
                'Attended' => 'bg-success text-white',
                'Call Later' => 'bg-info text-white',
                'Not Interested' => 'bg-secondary text-white',
                'Wrong Number' => 'bg-danger text-white',
                'Quotation Sent' => 'bg-warning text-dark',
                'Quotation Received' => 'bg-success text-white',
                'Registered' => 'bg-primary text-white',
                'Cold' => 'bg-light text-dark',
                'Warm' => 'bg-warning text-dark',
                'Hot' => 'bg-danger text-white',
                default => 'bg-light text-secondary',
            };
            return "<span class='badge {$class} px-2 py-1' style='min-width: 60px;'>{$status}</span>";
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
        /* New variable for stylish header color */
        --header-color: #aec736; 
    }

    body.dark-mode {
        --bg-main: #0f172a;
        --bg-card: #1e293b;
        --text-primary: #f1f5f9;
        --text-secondary: #94a3b8;
        --border: #334155;
    }

    .dashboard-container {
        padding: 32px;
        background: var(--bg-main);
    }

    .page-header {
        margin-bottom: 32px;
    }

    /* *************** STYLISH HEADER UPDATE *************** */
    .page-header h2 {
        font-size: 32px; /* Slightly larger */
        font-weight: 800; /* Bolder */
        color: var(--header-color); /* Use the new primary color */
        margin: 0;
        letter-spacing: -0.8px; /* Tighter spacing */
        border-bottom: 3px solid var(--header-color);
        padding-bottom: 10px;
        display: inline-block;
        line-height: 1.1;
    }
    /* ***************************************************** */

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

    .stat-card {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        padding: 32px 24px;
        border: 1.5px solid var(--border);
        transition: all var(--transition-base);
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(174, 199, 54, 0.05) 0%, transparent 100%);
        opacity: 0;
        transition: opacity var(--transition-base);
    }
    
    .stat-card:hover::before {
        opacity: 1;
    }

    .stat-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary);
    }

    .stat-card-icon {
        width: 56px;
        height: 56px;
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 20px;
        transition: transform var(--transition-base);
    }
    
    .stat-card:hover .stat-card-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .stat-card-icon.primary {
        background: linear-gradient(135deg, rgba(174, 199, 54, 0.2), rgba(174, 199, 54, 0.08));
        color: var(--primary);
        box-shadow: 0 4px 12px rgba(174, 199, 54, 0.2);
    }

    .stat-card-icon.success {
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(34, 197, 94, 0.08));
        color: #22c55e;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2);
    }

    .stat-card h6 {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-secondary);
        margin: 0 0 12px 0;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .stat-card h3 {
        font-size: 38px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        line-height: 1;
    }

    .dashboard-card {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1.5px solid var(--border);
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-lg);
        transition: var(--transition-base);
    }
    
    .dashboard-card:hover {
        box-shadow: var(--shadow-xl);
    }

    .dashboard-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        /* Styled gradient to emphasize primary color */
        background: #ffffff6e; 
        color: var(--text-primary);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    
    body.dark-mode .dashboard-card-header {
         background: linear-gradient(90deg, var(--primary-dark) 1%, #1e293b 30%);
    }


    .dashboard-card-header h5 {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .dashboard-card-header h5 i {
        color: var(--text-primary); /* Ensure icon color is readable */
    }

    .dashboard-card-body {
        padding: 0;
        flex: 1;
        overflow-y: auto;
    }

    .dashboard-card-body::-webkit-scrollbar {
        width: 4px;
    }

    .dashboard-card-body::-webkit-scrollbar-thumb {
        background: var(--border);
        border-radius: 2px;
    }

    .item-list-item {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border);
        transition: all var(--transition-base);
        cursor: pointer;
        position: relative;
    }
    
    .item-list-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 3px;
        height: 100%;
        background: var(--primary);
        transform: scaleX(0);
        transition: transform var(--transition-base);
    }

    .item-list-item:hover {
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.05) 0%, transparent 100%);
        transform: translateX(2px);
    }
    
    .item-list-item:hover::before {
        transform: scaleX(1);
    }

    .item-list-item:last-child {
        border-bottom: none;
    }

    .item-name {
        font-size: 15px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 6px;
    }

    .item-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-left: 8px;
    }

    .item-badge.contact {
        background: rgba(174, 199, 54, 0.1);
        color: var(--primary);
        border: 1px solid rgba(174, 199, 54, 0.2);
    }

    .item-badge.lead {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .item-meta {
        font-size: 13px;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .item-actions {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--bg-main);
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        font-size: 16px;
        text-decoration: none;
    }

    .action-btn:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .empty-state {
        padding: 60px 24px;
        text-align: center;
        color: var(--text-secondary);
    }

    .empty-state i {
        font-size: 56px;
        opacity: 0.25;
        margin-bottom: 20px;
        display: block;
        color: var(--primary);
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    .collapse-header {
        cursor: pointer;
        user-select: none;
    }

    .collapse-icon {
        transition: transform 0.3s ease;
        font-size: 18px;
    }

    .collapse-icon.rotated {
        transform: rotate(180deg);
    }

    .collapse-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease-in-out;
    }

    .collapse-content.expanded {
        max-height: 2000px;
    }

    .category-card {
        border-left: 4px solid;
    }

    .category-card.hot {
        border-left-color: #ef4444;
    }

    .category-card.warm {
        border-left-color: #fbbf24;
    }

    .category-card.cold {
        border-left-color: #3b82f6;
    }

    .category-badge {
        font-size: 13px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
    }

    .category-badge.hot {
        background: linear-gradient(135deg, #dbdbdbff, #dbdbdbff);
        color: white;
    }

    .category-badge.warm {
        background: linear-gradient(135deg, #dbdbdbff, #dbdbdbff);
        color: white;
    }

    .category-badge.cold {
        background: linear-gradient(135deg, #dbdbdbff, #dbdbdbff);
        color: white;
    }
    
    .summary-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 24px;
        border: 1px solid var(--border);
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-md); /* Added shadow for depth */
    }
    
    .summary-card h5 {
        color: var(--header-color); /* Highlight summary title */
    }

    .stat-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .stat-item {
        display: flex;
        align-items: center;
        padding: 16px;
        border-radius: 8px;
        background: var(--bg-main);
        transition: var(--transition);
        text-decoration: none;
        color: inherit;
        border: 1px solid var(--border);
    }
    
    .stat-item:hover {
        background: var(--primary-light);
        border-color: var(--primary);
    }

    .stat-icon-small {
        width: 40px;
        height: 40px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-right: 15px;
    }

    .stat-icon-small.contact {
        background: rgba(174, 199, 54, 0.2);
        color: var(--primary);
    }

    .stat-icon-small.lead {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }

    /* Report Download Button Styling */
    .report-download-btn {
        display: inline-flex;
        align-items: center;
        padding: 10px 20px;
        border-radius: 8px;
        background: var(--bg-main);
        border: 1px solid var(--border);
        color: var(--text-primary);
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        gap: 4px;
    }

    .report-download-btn:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .report-download-btn i {
        font-size: 16px;
    }

    @media (max-width: 991px) {
        .stat-item {
            width: 100%;
        }
        .stat-list {
            flex-direction: row;
            flex-wrap: wrap;
        }
        .col-lg-4 .dashboard-card-body {
            max-height: 400px;
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 20px 16px;
        }

        .page-header h2 {
            font-size: 24px;
        }

        .stat-item {
            padding: 12px;
            margin-bottom: 8px;
        }

        .dashboard-card-body {
            max-height: 300px !important;
        }
        
        .stat-list {
            flex-direction: column;
        }

        .dashboard-card-header {
            padding: 16px 20px;
        }

        .report-download-btn {
            font-size: 13px;
            padding: 8px 16px;
        }
    }
    .category-badge.new {
    background: #dbdbdbff;
    color: #000000ff;
    border: 1px solid #dbdbdbff;
}

.category-badge.attended {
    background: #dbdbdbff;
    color: #000000ff;
    border: 1px solid #dbdbdbff;
}

.category-badge.call-later {
    background: #dbdbdbff;
    color: #000000ff;
    border: 1px solid #dbdbdbff;
}

.category-badge.not-interested {
    background: #dbdbdbff;
    color: #000000ff;
    border: 1px solid #dbdbdbff;
}

.category-badge.wrong-number {
    background: #dbdbdbff;
    color: #000000ff;
    border: 1px solid #dbdbdbff;
}

.category-badge.quotation-sent {
    background: #dbdbdbff;
    color: #000000ff;
    border: 1px solid #dbdbdbff;
}

.category-badge.quotation-received {
    background: #dbdbdbff;
    color: #000000ff;
    border: 1px solid #dbdbdbff;
}

.category-badge.registered {
    background: #dbdbdbff;
    color: #000000ff;
    border: 1px solid #dbdbdbff;
}
</style>

<div class="dashboard-container">
    {{-- Page Header --}}
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">User Dashboard</a></li>
            </ol>
        </nav>
        <h2>Dashboard 👋</h2>
    </div>
{{-- ⭐ 1. HR DASHBOARD CONTENT (Shown only for Role 4) ⭐ --}}
    @if(auth()->user()->role == 4)
        @include('dashboard.partials.hr_dashboard_content')
        {{-- Add a separator before core CRM stats --}}
<h3 class="mb-4 mt-5 text-primary"><i class="bi bi-graph-up me-2"></i>CRM Performance</h3>
    @endif
    {{-- ⭐ END HR DASHBOARD CONTENT ⭐ --}}
    {{-- MODIFIED TOP ROW: Counts to the left, Today's Follow-ups to the right --}}
    <div class="row g-4 mb-4">
        {{-- Counts Section (Left: col-md-4) --}}
        <div class="col-lg-4 col-md-12">
            <div class="summary-card">
                <h5 class="fw-bold mb-4">Total Count Summary</h5>
                <div class="stat-list">
                    <a href="{{ route('contacts.page') }}" class="stat-item">
                        <div class="stat-icon-small contact">
                            <i class="bi bi-person-lines-fill"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Total Contacts</h6>
                            <h3 class="mb-0"style="color: #000000ff;">{{ $contactsCount }}</h3>
                        </div>
                    </a>
                    <a href="{{ route('leads.index') }}" class="stat-item">
                        <div class="stat-icon-small lead">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Total Leads</h6>
                            <h3 class="mb-0"style="color: #000000ff;">{{ $leadsCount }}</h3>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        {{-- Today's Follow-ups Section (Right: col-md-8) --}}
        <div class="col-lg-8 col-md-12">
            <div class="dashboard-card">
                {{-- Header uses the stylish gradient defined in CSS .dashboard-card-header --}}
                <div class="dashboard-card-header">
                    <h5>
                        <i class="bi bi-calendar-check"></i>
                        Today's Follow-ups
                    </h5>
                    <small class="text-muted">{{ now()->format('l, d M Y') }}</small>
                </div>
                <div class="dashboard-card-body" style="max-height: 250px;">
                    @if($todayFollowUps->count())
                        @foreach($todayFollowUps as $followUp)
                            @php
                                $item = $followUp->lead;
                            @endphp
                            @if($item)
                            <div class="item-list-item d-flex justify-content-between align-items-center"
                                style="cursor: pointer;"
                                data-bs-toggle="modal"
                                data-bs-target="#viewLeadModal{{ $item->id }}">
                                <div class="flex-grow-1 me-3">
                                    <div class="item-name">
                                        {{ $item->name ?? 'N/A' }}
                                        <span class="item-badge lead">Lead</span>
                                    </div>
                                    <div class="item-meta">
                                        <i class="bi bi-chat-dots me-1"></i>
                                        {{ $followUp->remarks ?: 'No remarks' }}
                                    </div>
                                </div>
                                <div class="text-end">
                                    <small class="d-block mb-1 text-muted">
                                        @if ($followUp->follow_up_date)
                                            {{ \Carbon\Carbon::parse($followUp->follow_up_date)->format('g:i A') }}
                                        @else
                                            N/A
                                        @endif
                                    </small>
                                    {!! renderStatusBadge($followUp->status ?? 'N/A') !!}
                                </div>
                            </div>
                            @endif
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-calendar-x"></i>
                            <p>No follow-ups scheduled for today!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
{{-- Report Download Section --}}
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <div>
                    <h5>
                        <i class="bi bi-file-earmark-bar-graph"></i>
                        Generate Lead Reports
                    </h5>
                    <small class="text-muted">Download leads analytics as CSV (Excel-compatible)</small>
                </div>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <a href="{{ route('dashboard.report.download', ['period' => 'daily']) }}"
                       class="report-download-btn" title="Today's leads">
                        <i class="bi bi-download me-1"></i> Daily
                    </a>
                    <a href="{{ route('dashboard.report.download', ['period' => 'weekly']) }}"
                       class="report-download-btn" title="This week's leads">
                        <i class="bi bi-download me-1"></i> Weekly
                    </a>
                    <a href="{{ route('dashboard.report.download', ['period' => 'monthly']) }}"
                       class="report-download-btn" title="This month's leads">
                        <i class="bi bi-download me-1"></i> Monthly
                    </a>
                </div>
            </div>
            {{-- Custom Date Range --}}
            <div class="p-3 border-top" style="background: var(--bg-main);">
                <form method="GET" action="{{ route('dashboard.report.download') }}"
                      class="d-flex flex-wrap align-items-end gap-3">
                    <div>
                        <label class="form-label mb-1 fw-semibold" style="font-size:13px;">
                            <i class="bi bi-calendar-range me-1 text-primary"></i>Custom Date Range
                        </label>
                        <div class="d-flex gap-2 flex-wrap align-items-center">
                            <div>
                                <label class="form-label mb-1" style="font-size:12px; color:var(--text-secondary);">From</label>
                                <input type="date" name="date_from" class="form-control form-control-sm"
                                       style="min-width:150px;" max="{{ now()->format('Y-m-d') }}"
                                       value="{{ request('date_from') }}">
                            </div>
                            <div>
                                <label class="form-label mb-1" style="font-size:12px; color:var(--text-secondary);">To</label>
                                <input type="date" name="date_to" class="form-control form-control-sm"
                                       style="min-width:150px;" max="{{ now()->format('Y-m-d') }}"
                                       value="{{ request('date_to') }}">
                            </div>
                            <div style="margin-top:20px;">
                                <button type="submit" class="btn btn-sm"
                                        style="background:var(--primary);color:#fff;border:none;padding:6px 18px;border-radius:8px;font-weight:600;">
                                    <i class="bi bi-download me-1"></i> Download
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Hot, Warm, Cold Categories (Full Width) with Collapsible Functionality --}}
<div class="row g-4 mb-4">
    {{-- Hot --}}
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-header collapse-header" onclick="toggleSection('hot')">
                <h5>
                    <i class="bi bi-fire" style="color: #ef4444;"></i>
                    Hot Leads
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="category-badge hot">{{ $hotItems->count() }}</span>
                    <i class="bi bi-chevron-down collapse-icon" id="hot-icon"></i>
                </div>
            </div>
            <div class="collapse-content" id="hot-content">
                <div class="dashboard-card-body" style="max-height: 400px;">
                    @if($hotItems->count())
                        @foreach($hotItems as $item)
                            <div class="item-list-item"
                                style="cursor: pointer;"
                                data-bs-toggle="modal" 
                                data-bs-target="#view{{ $item['type'] }}Modal{{ $item['id'] }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="item-name">
                                            {{ $item['name'] }}
                                            <span class="item-badge {{ strtolower($item['type']) }}">
                                                {{ $item['type'] }}
                                            </span>
                                        </div>
                                        <div class="item-meta mb-1">
                                            <i class="bi bi-envelope"></i>
                                            {{ $item['email'] ?: 'N/A' }}
                                        </div>
                                        <div class="item-meta">
                                            <i class="bi bi-telephone"></i>
                                            {{ $item['phone'] ?: 'N/A' }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <small class="d-block text-muted mb-2">
                                            {{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}
                                        </small>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Hot</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-fire"></i>
                            <p>No hot items found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Warm --}}
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-header collapse-header" onclick="toggleSection('warm')">
                <h5>
                     <i class="bi bi-sun" style="color: #fbbf24;"></i>
                    Warm Items
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="category-badge warm">{{ $warmItems->count() }}</span>
                    <i class="bi bi-chevron-down collapse-icon" id="warm-icon"></i>
                </div>
            </div>
            <div class="collapse-content" id="warm-content">
                <div class="dashboard-card-body" style="max-height: 400px;">
                    @if($warmItems->count())
                        @foreach($warmItems as $item)
                            <div class="item-list-item"
                                style="cursor: pointer;"
                                data-bs-toggle="modal" 
                                data-bs-target="#view{{ $item['type'] }}Modal{{ $item['id'] }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="item-name">
                                            {{ $item['name'] }}
                                            <span class="item-badge {{ strtolower($item['type']) }}">
                                                {{ $item['type'] }}
                                            </span>
                                        </div>
                                        <div class="item-meta mb-1">
                                            <i class="bi bi-envelope"></i>
                                            {{ $item['email'] ?: 'N/A' }}
                                        </div>
                                        <div class="item-meta">
                                            <i class="bi bi-telephone"></i>
                                            {{ $item['phone'] ?: 'N/A' }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <small class="d-block text-muted mb-2">
                                            {{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}
                                        </small>
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">Warm</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-sun"></i>
                            <p>No warm items found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Cold --}}
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-header collapse-header" onclick="toggleSection('cold')">
                <h5>
                    <i class="bi bi-snow" style="color: #3b82f6;"></i>
                    Cold Items
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="category-badge cold">{{ $coldItems->count() }}</span>
                    <i class="bi bi-chevron-down collapse-icon" id="cold-icon"></i>
                </div>
            </div>
            <div class="collapse-content" id="cold-content">
                <div class="dashboard-card-body" style="max-height: 400px;">
                    @if($coldItems->count())
                        @foreach($coldItems as $item)
                            <div class="item-list-item"
                                style="cursor: pointer;"
                                data-bs-toggle="modal" 
                                data-bs-target="#view{{ $item['type'] }}Modal{{ $item['id'] }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="item-name">
                                            {{ $item['name'] }}
                                            <span class="item-badge {{ strtolower($item['type']) }}">
                                                {{ $item['type'] }}
                                            </span>
                                        </div>
                                        <div class="item-meta mb-1">
                                            <i class="bi bi-envelope"></i>
                                            {{ $item['email'] ?: 'N/A' }}
                                        </div>
                                        <div class="item-meta">
                                            <i class="bi bi-telephone"></i>
                                            {{ $item['phone'] ?: 'N/A' }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <small class="d-block text-muted mb-2">
                                            {{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}
                                        </small>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">Cold</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-snow"></i>
                            <p>No cold items found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
   

    

{{-- Second Row: New, Attended, Call Later --}}
<div class="row g-4 mb-4">
    {{-- New Items --}}
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-header collapse-header" onclick="toggleSection('new')">
                <h5>
                    <i class="bi bi-star" style="color: #3b82f6;"></i>
                    New Items
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="category-badge new">{{ $newItems->count() }}</span>
                    <i class="bi bi-chevron-down collapse-icon" id="new-icon"></i>
                </div>
            </div>
            <div class="collapse-content" id="new-content">
                <div class="dashboard-card-body" style="max-height: 400px;">
                    @if($newItems->count())
                        @foreach($newItems as $item)
                            <div class="item-list-item"
                                style="cursor: pointer;"
                                data-bs-toggle="modal" 
                                data-bs-target="#view{{ $item['type'] }}Modal{{ $item['id'] }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="item-name">
                                            {{ $item['name'] }}
                                            <span class="item-badge {{ strtolower($item['type']) }}">{{ $item['type'] }}</span>
                                        </div>
                                        <div class="item-meta mb-1"><i class="bi bi-envelope"></i> {{ $item['email'] ?: 'N/A' }}</div>
                                        <div class="item-meta"><i class="bi bi-telephone"></i> {{ $item['phone'] ?: 'N/A' }}</div>
                                    </div>
                                    <div class="text-end">
                                        <small class="d-block text-muted mb-2">{{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}</small>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">New</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-star"></i>
                            <p>No new items found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Attended Items --}}
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-header collapse-header" onclick="toggleSection('attended')">
                <h5>
                    <i class="bi bi-check-circle" style="color: #22c55e;"></i>
                    Attended Items
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="category-badge attended">{{ $attendedItems->count() }}</span>
                    <i class="bi bi-chevron-down collapse-icon" id="attended-icon"></i>
                </div>
            </div>
            <div class="collapse-content" id="attended-content">
                <div class="dashboard-card-body" style="max-height: 400px;">
                    @if($attendedItems->count())
                        @foreach($attendedItems as $item)
                            <div class="item-list-item"
                                style="cursor: pointer;"
                                data-bs-toggle="modal" 
                                data-bs-target="#view{{ $item['type'] }}Modal{{ $item['id'] }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="item-name">
                                            {{ $item['name'] }}
                                            <span class="item-badge {{ strtolower($item['type']) }}">{{ $item['type'] }}</span>
                                        </div>
                                        <div class="item-meta mb-1"><i class="bi bi-envelope"></i> {{ $item['email'] ?: 'N/A' }}</div>
                                        <div class="item-meta"><i class="bi bi-telephone"></i> {{ $item['phone'] ?: 'N/A' }}</div>
                                    </div>
                                    <div class="text-end">
                                        <small class="d-block text-muted mb-2">{{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}</small>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Attended</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-check-circle"></i>
                            <p>No attended items found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Call Later Items --}}
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-header collapse-header" onclick="toggleSection('call-later')">
                <h5>
                    <i class="bi bi-clock" style="color: #f59e0b;"></i>
                    Call Later Items
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="category-badge call-later">{{ $callLaterItems->count() }}</span>
                    <i class="bi bi-chevron-down collapse-icon" id="call-later-icon"></i>
                </div>
            </div>
            <div class="collapse-content" id="call-later-content">
                <div class="dashboard-card-body" style="max-height: 400px;">
                    @if($callLaterItems->count())
                        @foreach($callLaterItems as $item)
                            <div class="item-list-item"
                                style="cursor: pointer;"
                                data-bs-toggle="modal" 
                                data-bs-target="#view{{ $item['type'] }}Modal{{ $item['id'] }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="item-name">
                                            {{ $item['name'] }}
                                            <span class="item-badge {{ strtolower($item['type']) }}">{{ $item['type'] }}</span>
                                        </div>
                                        <div class="item-meta mb-1"><i class="bi bi-envelope"></i> {{ $item['email'] ?: 'N/A' }}</div>
                                        <div class="item-meta"><i class="bi bi-telephone"></i> {{ $item['phone'] ?: 'N/A' }}</div>
                                    </div>
                                    <div class="text-end">
                                        <small class="d-block text-muted mb-2">{{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}</small>
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">Call Later</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-clock"></i>
                            <p>No call later items found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Third Row: Quotation Received, Registered, Quotation Sent --}}
<div class="row g-4 mb-4">
     {{-- Quotation Received Items --}}
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-header collapse-header" onclick="toggleSection('quotation-received')">
                <h5>
                    <i class="bi bi-check2-circle" style="color: #10b981;"></i>
                    Quotation Received Items
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="category-badge quotation-received">{{ $quotationReceivedItems->count() }}</span>
                    <i class="bi bi-chevron-down collapse-icon" id="quotation-received-icon"></i>
                </div>
            </div>
            <div class="collapse-content" id="quotation-received-content">
                <div class="dashboard-card-body" style="max-height: 400px;">
                    @if($quotationReceivedItems->count())
                        @foreach($quotationReceivedItems as $item)
                            <div class="item-list-item"
                                style="cursor: pointer;"
                                data-bs-toggle="modal" 
                                data-bs-target="#view{{ $item['type'] }}Modal{{ $item['id'] }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="item-name">
                                            {{ $item['name'] }}
                                            <span class="item-badge {{ strtolower($item['type']) }}">{{ $item['type'] }}</span>
                                        </div>
                                        <div class="item-meta mb-1"><i class="bi bi-envelope"></i> {{ $item['email'] ?: 'N/A' }}</div>
                                        <div class="item-meta"><i class="bi bi-telephone"></i> {{ $item['phone'] ?: 'N/A' }}</div>
                                    </div>
                                    <div class="text-end">
                                        <small class="d-block text-muted mb-2">{{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}</small>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Quotation Received</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-check2-circle"></i>
                            <p>No quotation received items found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Registered Items --}}
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-header collapse-header" onclick="toggleSection('registered')">
                <h5>
                    <i class="bi bi-person-check" style="color: #3b82f6;"></i>
                    Registered Items
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="category-badge registered">{{ $registeredItems->count() }}</span>
                    <i class="bi bi-chevron-down collapse-icon" id="registered-icon"></i>
                </div>
            </div>
            <div class="collapse-content" id="registered-content">
                <div class="dashboard-card-body" style="max-height: 400px;">
                    @if($registeredItems->count())
                        @foreach($registeredItems as $item)
                            <div class="item-list-item"
                                style="cursor: pointer;"
                                data-bs-toggle="modal" 
                                data-bs-target="#view{{ $item['type'] }}Modal{{ $item['id'] }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="item-name">
                                            {{ $item['name'] }}
                                            <span class="item-badge {{ strtolower($item['type']) }}">{{ $item['type'] }}</span>
                                        </div>
                                        <div class="item-meta mb-1"><i class="bi bi-envelope"></i> {{ $item['email'] ?: 'N/A' }}</div>
                                        <div class="item-meta"><i class="bi bi-telephone"></i> {{ $item['phone'] ?: 'N/A' }}</div>
                                    </div>
                                    <div class="text-end">
                                        <small class="d-block text-muted mb-2">{{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}</small>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">Registered</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-person-check"></i>
                            <p>No registered items found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Quotation Sent Items --}}
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-card-header collapse-header" onclick="toggleSection('quotation-sent')">
                <h5>
                    <i class="bi bi-send" style="color: #8b5cf6;"></i>
                    Quotation Sent Items
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span class="category-badge quotation-sent">{{ $quotationSentItems->count() }}</span>
                    <i class="bi bi-chevron-down collapse-icon" id="quotation-sent-icon"></i>
                </div>
            </div>
            <div class="collapse-content" id="quotation-sent-content">
                <div class="dashboard-card-body" style="max-height: 400px;">
                    @if($quotationSentItems->count())
                        @foreach($quotationSentItems as $item)
                            <div class="item-list-item"
                                style="cursor: pointer;"
                                data-bs-toggle="modal" 
                                data-bs-target="#view{{ $item['type'] }}Modal{{ $item['id'] }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="item-name">
                                            {{ $item['name'] }}
                                            <span class="item-badge {{ strtolower($item['type']) }}">{{ $item['type'] }}</span>
                                        </div>
                                        <div class="item-meta mb-1"><i class="bi bi-envelope"></i> {{ $item['email'] ?: 'N/A' }}</div>
                                        <div class="item-meta"><i class="bi bi-telephone"></i> {{ $item['phone'] ?: 'N/A' }}</div>
                                    </div>
                                    <div class="text-end">
                                        <small class="d-block text-muted mb-2">{{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}</small>
                                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">Quotation Sent</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-send"></i>
                            <p>No quotation sent items found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>



    {{-- Recently Added (Contacts and Leads) --}}
    <div class="row g-4 mb-4">
        {{-- Recent Contacts --}}
        <div class="col-md-6">
            <div class="dashboard-card">
                <div class="dashboard-card-header collapse-header" onclick="toggleSection('contacts')">
                    <h5>
                        <i class="bi bi-person-plus"></i>
                        Recently Added Contacts
                    </h5>
                    <i class="bi bi-chevron-down collapse-icon" id="contacts-icon"></i>
                </div>
                <div class="collapse-content" id="contacts-content">
                    <div class="dashboard-card-body" style="max-height: 500px;">
                        @if($recentContacts->count())
                            @foreach($recentContacts as $contact)
                                @if(!in_array('contact_' . $contact->id, $hiddenItems))
                                <div class="item-list-item" id="recent-contact-{{ $contact->id }}">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#viewContactModal{{ $contact->id }}">
                                            <div class="item-name">{{ $contact->name }}</div>
                                            <div class="item-meta mb-1">
                                                <i class="bi bi-envelope"></i>
                                                {{ $contact->email ?: 'N/A' }}
                                            </div>
                                            <div class="item-meta">
                                                <i class="bi bi-telephone"></i>
                                                {{ $contact->phone ?: 'N/A' }}
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="text-end me-2">
                                                <small class="d-block text-muted mb-2">
                                                    {{ $contact->created_at->diffForHumans() }}
                                                </small>
                                                {!! renderStatusBadge($contact->latestFollowUp->status ?? 'N/A') !!}
                                            </div>
                                            <div class="item-actions">
                                                @if($contact->phone)
                                                <a href="tel:{{ $contact->phone }}" 
                                                    class="action-btn call-btn" 
                                                    data-type="contact" 
                                                    data-id="{{ $contact->id }}"
                                                    title="Call">
                                                     <i class="bi bi-telephone"></i>
                                                </a>
                                                @endif
                                                <button class="action-btn"
                                                             data-bs-toggle="modal"
                                                             data-bs-target="#viewContactModal{{ $contact->id }}"
                                                             title="View Details"
                                                             style="border: 1px solid var(--border); background: var(--bg-main);">
                                                     <i class="bi bi-eye"></i>
                                                 </button>
                                                <a href="{{ route('contacts.edit', $contact->id) }}" 
                                                    class="action-btn" 
                                                    title="Edit">
                                                     <i class="bi bi-pencil"></i>
                                                 </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        @else
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>No recent contacts found</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Leads --}}
        <div class="col-md-6">
            <div class="dashboard-card">
                <div class="dashboard-card-header collapse-header" onclick="toggleSection('leads')">
                    <h5>
                        <i class="bi bi-bullseye"></i>
                        Recently Added Leads
                    </h5>
                    <i class="bi bi-chevron-down collapse-icon" id="leads-icon"></i>
                </div>
                <div class="collapse-content" id="leads-content">
                    <div class="dashboard-card-body" style="max-height: 500px;">
                        @if($recentLeads->count())
                            @foreach($recentLeads as $lead)
                                @if(!in_array('lead_' . $lead->id, $hiddenItems))
                                <div class="item-list-item" id="recent-lead-{{ $lead->id }}">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#viewLeadModal{{ $lead->id }}">
                                            <div class="item-name">{{ $lead->name }}</div>
                                            <div class="item-meta mb-1">
                                                <i class="bi bi-envelope"></i>
                                                {{ $lead->email ?: 'N/A' }}
                                            </div>
                                            <div class="item-meta">
                                                <i class="bi bi-telephone"></i>
                                                {{ $lead->phone ?: 'N/A' }}
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="text-end me-2">
                                                <small class="d-block text-muted mb-2">
                                                    {{ $lead->created_at->diffForHumans() }}
                                                </small>
                                                {!! renderStatusBadge($lead->latestFollowUp->status ?? 'N/A') !!}
                                            </div>
                                            <div class="item-actions">
                                                @if($lead->phone)
                                                <a href="tel:{{ $lead->phone }}" 
                                                    class="action-btn call-btn" 
                                                    data-type="lead" 
                                                    data-id="{{ $lead->id }}"
                                                    title="Call">
                                                     <i class="bi bi-telephone"></i>
                                                </a>
                                                @endif
                                                <button class="action-btn"
                                                             data-bs-toggle="modal"
                                                             data-bs-target="#viewLeadModal{{ $lead->id }}"
                                                             title="View Details"
                                                             style="border: 1px solid var(--border); background: var(--bg-main);">
                                                     <i class="bi bi-eye"></i>
                                                 </button>
                                                <a href="{{ route('leads.edit', $lead->id) }}" 
                                                    class="action-btn" 
                                                    title="Edit">
                                                     <i class="bi bi-pencil"></i>
                                                 </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        @else
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>No recent leads found</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    

    {{-- Recent Activity --}}
<div class="row g-4">
    <div class="col-12">
        <div class="dashboard-card">
            <div class="dashboard-card-header collapse-header" onclick="toggleSection('activity')">
                <h5>
                    <i class="bi bi-clock-history"></i>
                    Recent Activity
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('notifications.markAllAsRead') }}" 
                       class="btn btn-sm btn-outline-secondary"
                       onclick="event.stopPropagation();">
                        Mark all as read
                    </a>
                    <i class="bi bi-chevron-down collapse-icon" id="activity-icon"></i>
                </div>
            </div>
            <div class="collapse-content" id="activity-content">
                <div class="dashboard-card-body" style="max-height: 400px;">
                    @if($recentActivities->count())
                        @foreach($recentActivities as $notification)
                            <div class="item-list-item d-flex justify-content-between align-items-center">
                                <div>{{ $notification->data['message'] ?? 'Activity' }}</div>
                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="bi bi-bell-slash"></i>
                            <p>No recent activity</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ALL YOUR ORIGINAL MODALS START HERE (Unchanged logic) --}}

{{-- View Contact Modals (Recent Contacts) --}}
@foreach($recentContacts as $contact)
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
                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                @php
                                    $initials = strtoupper(substr($contact->name, 0, 1)) . (strpos($contact->name, ' ') !== false ? strtoupper(substr($contact->name, strpos($contact->name, ' ') + 1, 1)) : '');
                                    $colors = ['bg-warning','bg-success','bg-danger','bg-info','bg-primary','bg-secondary'];
                                    $bgColor = $colors[$loop->index % count($colors)];
                                @endphp
                                <div class="d-flex justify-content-center mb-3">
                                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center {{ $bgColor }}"
                                        style="width: 60px; height: 60px; font-size: 24px;">
                                        {{ $initials }}
                                    </div>
                                </div>
                                <h5 class="mb-3">{{ $contact->name }}</h5>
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
                                    <a href="tel:{{ $contact->phone }}" class="btn btn-primary mt-3 w-100">
                                        <i class="bi bi-telephone me-2"></i>Call {{ $contact->phone }}
                                    </a>
                                @endif
                                <a href="{{ route('contacts.edit', $contact->id) }}" class="btn mt-2 w-100" style="background-color: #6c757d; border-color: #6c757d; color: white;" onmouseover="this.style.backgroundColor='#5a6268'; this.style.borderColor='#545b62';" onmouseout="this.style.backgroundColor='#6c757d'; this.style.borderColor='#6c757d';">
                                    Edit Contact
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card shadow-sm p-3">
                            <h5 class="fw-bold">Activity Timeline</h5>
                            @if($contact->followUps->count())
                                @foreach($contact->followUps->sortByDesc('follow_up_date') as $followUp)
                                    <div class="alert bg-light d-flex align-items-start mb-3">
                                        <div class="me-3">
                                            <span class="btn btn-sm btn-outline-warning rounded-circle">
                                                <i class="bi bi-gear-fill"></i>
                                            </span>
                                        </div>
                                        <div>
                                            <div>
                                                <strong>Status:</strong>
                                                {!! renderStatusBadge($followUp->status ?? 'N/A') !!}
                                            </div>
                                            <small class="text-muted">
                                                {{ \Carbon\Carbon::parse($followUp->follow_up_date)->format('j M Y, g:i A') }}
                                                — By {{ $contact->name }}
                                            </small>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-muted">No follow-ups found.</div>
                            @endif

                            <form action="{{ route('contacts.follow-up.store', $contact->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="contact_id" value="{{ $contact->id }}">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label>Date</label>
                                        <input type="date" name="follow_up_date" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Time</label>
                                        <input type="time" name="follow_up_time" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Status</label>
                                        <select name="status" class="form-select" required>
                                            <option value="New">New</option>
                                            <option value="Attended">Attended</option>
                                            <option value="Call Later">Call Later</option>
                                            <option value="Not Interested">Not Interested</option>
                                            <option value="Wrong Number">Wrong Number</option>
                                            <option value="Quotation Sent">Quotation Sent</option>
                                            <option value="Quotation Received">Quotation Received</option>
                                            <option value="Customer">Customer</option>
                                            <option value="Ex Customer">Ex Customer</option>
                                            <option value="Cold">Cold</option>
                                            <option value="Warm">Warm</option>
                                            <option value="Hot">Hot</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Remarks</label>
                                        <input type="text" name="remarks" class="form-control">
                                    </div>
                                </div>
                                <div class="text-end mt-3">
                                    <button class="btn" style="background-color: #aec736; color: white;">Add Follow-Up</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn" data-bs-dismiss="modal" style="background-color: #dc3545; border-color: #dc3545; color: white;" onmouseover="this.style.backgroundColor='#c82333'; this.style.borderColor='#bd2130';" onmouseout="this.style.backgroundColor='#dc3545'; this.style.borderColor='#dc3545';">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- View Lead Modals (Recent Leads) --}}
@foreach($recentLeads as $lead)
<div class="modal fade" id="viewLeadModal{{ $lead->id }}" tabindex="-1" aria-labelledby="viewLeadModalLabel{{ $lead->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewLeadModalLabel{{ $lead->id }}">
                    <i class="bi bi-person me-2"></i>{{ $lead->name }} - Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6"><strong>Email:</strong> {{ $lead->email ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>Phone:</strong> {{ $lead->phone ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>City:</strong> {{ $lead->city ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>Creation Date:</strong> {{ $lead->creation_date ? \Carbon\Carbon::parse($lead->creation_date)->format('M d, Y') : 'N/A' }}</div>
                    <div class="col-md-6"><strong>Quotation Date:</strong> {{ $lead->quotation_date ? \Carbon\Carbon::parse($lead->quotation_date)->format('M d, Y') : 'N/A' }}</div>
                    <div class="col-md-6"><strong>Contact Person:</strong> {{ $lead->contact_person ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>Source:</strong> {{ $lead->source ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>Sales Agent:</strong> {{ $lead->sales_agent ?: 'N/A' }}</div>
                    <div class="col-md-12"><strong>Questions:</strong><div class="mt-1 p-2 bg-light rounded">{{ $lead->questions ?: 'N/A' }}</div></div>
                    <div class="col-md-12"><strong>Answers:</strong><div class="mt-1 p-2 bg-light rounded">{{ $lead->answers ?: 'N/A' }}</div></div>
                    @if($lead->extra_data)
                    <div class="col-md-12">
                        <hr class="my-3">
                        <h5 class="mb-3 fw-bold">Additional Details</h5>
                        <div class="row">
                            @foreach($lead->extra_data as $key => $value)
                                <div class="col-md-6">
                                    <p class="mb-2"><strong>{{ ucwords(str_replace(['_', '-'], ' ', $key)) }}:</strong> {{ $value ?? '--' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    <div class="col-md-12"><strong>Current Status:</strong> {!! renderStatusBadge($lead->latestFollowUp->status ?? 'N/A') !!}<br><small class="text-muted">{{ $lead->latestFollowUp->remarks ?? 'No remarks' }}</small></div>
                    @if($lead->followUps->count())
                    <div class="col-md-12">
                        <strong>Follow-Up History:</strong>
                        <div class="mt-2">
                            @foreach($lead->followUps as $fu)
                            <div class="mb-2 p-2 border rounded">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>{{ \Carbon\Carbon::parse($fu->follow_up_date)->format('M d, Y - g:i A') }}</strong>
                                    {!! renderStatusBadge($fu->status ?? 'N/A') !!}
                                </div>
                                <small class="text-muted">{{ $fu->remarks }}</small>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                @if($lead->phone)<a href="tel:{{ $lead->phone }}" class="btn btn-primary"><i class="bi bi-telephone me-2"></i>Call {{ $lead->phone }}</a>@endif
                <a href="{{ route('leads.edit', $lead->id) }}" class="btn" style="background-color: #6c757d; border-color: #6c757d; color: white;" onmouseover="this.style.backgroundColor='#5a6268'; this.style.borderColor='#545b62';" onmouseout="this.style.backgroundColor='#6c757d'; this.style.borderColor='#6c757d';">Edit Lead</a>
                <button type="button" class="btn" data-bs-dismiss="modal" style="background-color: #dc3545; border-color: #dc3545; color: white;" onmouseover="this.style.backgroundColor='#c82333'; this.style.borderColor='#bd2130';" onmouseout="this.style.backgroundColor='#dc3545'; this.style.borderColor='#dc3545';">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- Modals for Hot/Warm/Cold Category Items (Contacts) --}}
@php
    $allCategoryContacts = collect($hotItems ?? [])
        ->merge($warmItems ?? [])
        ->merge($coldItems ?? [])
        ->where('type', 'Contact')
        ->unique('id')
        ->pluck('id');
    
    $recentContactIds = $recentContacts->pluck('id');
    $additionalContactIds = $allCategoryContacts->diff($recentContactIds);
    $additionalContacts = \App\Models\Contact::whereIn('id', $additionalContactIds)->get();
@endphp

@foreach($additionalContacts as $contact)
<div class="modal fade" id="viewContactModal{{ $contact->id }}" tabindex="-1" aria-labelledby="viewContactModalLabel{{ $contact->id }}" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $contact->name }} - Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            <div class="card-body text-center">
                                @php
                                    $initials = strtoupper(substr($contact->name, 0, 1)) . (strpos($contact->name, ' ') !== false ? strtoupper(substr($contact->name, strpos($contact->name, ' ') + 1, 1)) : '');
                                    $bgColor = ['bg-warning','bg-success','bg-danger','bg-info','bg-primary','bg-secondary'][$contact->id % 6];
                                    $latestFollowUp = $contact->latestFollowUp;
                                    $creationDate = ($contact->creation_date ?? $contact->created_at) ? Carbon::parse($contact->creation_date ?? $contact->created_at)->format('j M Y') : '--';
                                    $quotationDate = $contact->quotation_date ? Carbon::parse($contact->quotation_date)->format('j M Y') : '--';
                                @endphp
                                <div class="d-flex justify-content-center mb-3">
                                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center {{ $bgColor }}"
                                        style="width: 60px; height: 60px; font-size: 24px;">{{ $initials }}</div>
                                </div>
                                <h5 class="mb-3">{{ $contact->name }}</h5>
                                <hr>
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
                                    <hr class="my-3">
                                    <p class="mb-2"><strong>Latest Status:</strong> {!! renderStatusBadge($latestFollowUp->status ?? 'N/A') !!}</p>
                                    <p class="mb-2"><strong>Latest Remarks:</strong> {{ $latestFollowUp->remarks ?? '--' }}</p>
                                    @if($latestFollowUp)
                                        <p class="text-muted"><i class="bi bi-clock-history"></i> {{ Carbon::parse($latestFollowUp->follow_up_date)->format('j M Y, g:i A') }}</p>
                                    @endif
                                </div>
                                @if($contact->phone)
                                    <a href="tel:{{ $contact->phone }}" class="btn btn-primary mt-3 w-100"><i class="bi bi-telephone me-2"></i>Call</a>
                                @endif
                                <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-secondary mt-2 w-100">Edit Contact</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card shadow-sm p-3">
                            <h5 class="fw-bold">Activity Timeline</h5>
                            @if($contact->followUps->count())
                                @foreach($contact->followUps->sortByDesc('follow_up_date') as $followUp)
                                    <div class="alert bg-light d-flex align-items-start mb-3">
                                        <div class="me-3"><span class="btn btn-sm btn-outline-warning rounded-circle"><i class="bi bi-gear-fill"></i></span></div>
                                        <div>
                                            <div><strong>Status:</strong> {!! renderStatusBadge($followUp->status ?? 'N/A') !!}</div>
                                            <small class="text-muted">{{ Carbon::parse($followUp->follow_up_date)->format('j M Y, g:i A') }} — By {{ $contact->name }}</small>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-muted">No follow-ups found.</div>
                            @endif
                            <form action="{{ route('contacts.follow-up.store', $contact->id) }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-3"><label>Date</label><input type="date" name="follow_up_date" class="form-control" required></div>
                                    <div class="col-md-3"><label>Time</label><input type="time" name="follow_up_time" class="form-control" required></div>
                                    <div class="col-md-3"><label>Status</label>
                                        <select name="status" class="form-select" required>
                                            <option value="New">New</option>
                                            <option value="Attended">Attended</option>
                                            <option value="Call Later">Call Later</option>
                                            <option value="Not Interested">Not Interested</option>
                                            <option value="Wrong Number">Wrong Number</option>
                                            <option value="Quotation Sent">Quotation Sent</option>
                                            <option value="Quotation Received">Quotation Received</option>
                                            <option value="Customer">Customer</option>
                                            <option value="Ex Customer">Ex Customer</option>
                                            <option value="Cold">Cold</option>
                                            <option value="Warm">Warm</option>
                                            <option value="Hot">Hot</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3"><label>Remarks</label><input type="text" name="remarks" class="form-control"></div>
                                </div>
                                <div class="text-end mt-3"><button class="btn" style="background-color: #aec736; color: white;">Add Follow-Up</button></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- Modals for Hot/Warm/Cold Category Items (Leads) --}}
@php
    $allCategoryLeads = collect($hotItems ?? [])
        ->merge($warmItems ?? [])
        ->merge($coldItems ?? [])
        ->where('type', 'Lead')
        ->unique('id')
        ->pluck('id');
    
    $recentLeadIds = $recentLeads->pluck('id');
    $additionalLeadIds = $allCategoryLeads->diff($recentLeadIds);
    $additionalLeads = \App\Models\Lead::whereIn('id', $additionalLeadIds)->get();
@endphp

@foreach($additionalLeads as $lead)
<div class="modal fade" id="viewLeadModal{{ $lead->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person me-2"></i>{{ $lead->name }} - Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6"><strong>Email:</strong> {{ $lead->email ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>Phone:</strong> {{ $lead->phone ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>City:</strong> {{ $lead->city ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>Creation Date:</strong> {{ $lead->creation_date ? \Carbon\Carbon::parse($lead->creation_date)->format('M d, Y') : 'N/A' }}</div>
                    <div class="col-md-6"><strong>Quotation Date:</strong> {{ $lead->quotation_date ? \Carbon\Carbon::parse($lead->quotation_date)->format('M d, Y') : 'N/A' }}</div>
                    <div class="col-md-6"><strong>Contact Person:</strong> {{ $lead->contact_person ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>Source:</strong> {{ $lead->source ?: 'N/A' }}</div>
                    <div class="col-md-6"><strong>Sales Agent:</strong> {{ $lead->sales_agent ?: 'N/A' }}</div>
                    <div class="col-md-12"><strong>Questions:</strong><div class="mt-1 p-2 bg-light rounded">{{ $lead->questions ?: 'N/A' }}</div></div>
                    <div class="col-md-12"><strong>Answers:</strong><div class="mt-1 p-2 bg-light rounded">{{ $lead->answers ?: 'N/A' }}</div></div>
                    @if($lead->extra_data)
                    <div class="col-md-12">
                        <hr class="my-3">
                        <h5 class="mb-3 fw-bold">Additional Details</h5>
                        <div class="row">
                            @foreach($lead->extra_data as $key => $value)
                                <div class="col-md-6">
                                    <p class="mb-2"><strong>{{ ucwords(str_replace(['_', '-'], ' ', $key)) }}:</strong> {{ $value ?? '--' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    <div class="col-md-12"><strong>Current Status:</strong> {!! renderStatusBadge($lead->latestFollowUp->status ?? 'N/A') !!}</div>
                </div>
            </div>
            <div class="modal-footer">
                @if($lead->phone)<a href="tel:{{ $lead->phone }}" class="btn btn-primary"><i class="bi bi-telephone me-2"></i>Call</a>@endif
                <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-secondary">Edit</a>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach


<script>
function toggleSection(section) {
    const content = document.getElementById(section + '-content');
    const icon = document.getElementById(section + '-icon');
    
    // Toggle the classes for visual effect
    content.classList.toggle('expanded');
    icon.classList.toggle('rotated');

    // Optional: Only expand or collapse the section
    if (content.classList.contains('expanded')) {
        // Set a high max-height for expansion transition to work
        content.style.maxHeight = content.scrollHeight + "px";
    } else {
        content.style.maxHeight = "0";
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Initial setup to ensure sections are closed if they don't have the 'expanded' class
    document.querySelectorAll('.collapse-content').forEach(content => {
        if (!content.classList.contains('expanded')) {
             content.style.maxHeight = "0";
        }
    });

    document.querySelectorAll('.call-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            const phoneNumber = this.getAttribute('href').replace('tel:', '');
            const contactType = this.getAttribute('data-type');
            const contactId = this.getAttribute('data-id');
            
            console.log(`Attempting to call ${contactType} ${contactId}: ${phoneNumber}`);
            
            // This still runs the backend logic to hide the recent item
            hideRecentItem(contactType, contactId);
            
            // This logic prevents the immediate dial on desktop/non-mobile browsers
            if (!/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) { 
                if (navigator.clipboard) { 
                    navigator.clipboard.writeText(phoneNumber).then(function() { 
                        showToast('Phone number copied to clipboard: ' + phoneNumber, 'primary'); 
                    }).catch(function() { 
                        showToast('Phone number: ' + phoneNumber, 'primary'); 
                    }); 
                } else { 
                    showToast('Phone number: ' + phoneNumber, 'primary'); 
                } 
                e.preventDefault(); 
                return false; 
            } 
        }); 
    }); 
});

// Replicating the toast function from the original script, with added color option
function showToast(message, color = 'primary') { 
    const toast = document.createElement('div'); 
    toast.className = `toast align-items-center text-white bg-${color} border-0`; 
    toast.setAttribute('role', 'alert'); 
    toast.setAttribute('aria-live', 'assertive'); 
    toast.setAttribute('aria-atomic', 'true'); 
     
    toast.innerHTML = ` 
        <div class="d-flex"> 
            <div class="toast-body"> 
                ${message} 
            </div> 
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button> 
        </div> 
    `; 
     
    let toastContainer = document.querySelector('.toast-container'); 
    if (!toastContainer) { 
        toastContainer = document.createElement('div'); 
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3'; 
        document.body.appendChild(toastContainer); 
    } 
     
    toastContainer.appendChild(toast); 
     
    // Note: Assuming Bootstrap's JavaScript is loaded for the Toast object
    if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
        const bsToast = new bootstrap.Toast(toast); 
        bsToast.show(); 
        
        toast.addEventListener('hidden.bs.toast', () => { 
            toast.remove(); 
        });
    } else {
        console.error('Bootstrap Toast component not found. Make sure Bootstrap JavaScript is loaded.');
        setTimeout(() => toast.remove(), 3000); // Simple fallback removal
    }
}

function hideRecentItem(type, id) {
    const itemId = `${type}_${id}`;
    
    fetch('/dashboard/hide-recent-item/' + type + '/' + id, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            // IMPORTANT: This relies on a meta tag <meta name="csrf-token" content="..."> being present in your layouts.app
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const itemElement = document.getElementById(`recent-${type}-${id}`);
            if (itemElement) {
                itemElement.style.transition = 'opacity 0.3s ease';
                itemElement.style.opacity = '0';
                
                setTimeout(() => {
                    itemElement.remove();
                    checkIfSectionEmpty(type);
                }, 300);
            }
        } else {
             // Optional: Show an error toast if the backend fails
             showToast('Error hiding item. Please try again.', 'danger');
        }
    })
    .catch(error => {
        console.error('Error hiding item:', error);
        showToast('A network error occurred while trying to hide the item.', 'danger');
    });
}

function checkIfSectionEmpty(type) {
    const contentId = type === 'contact' ? 'contacts-content' : 'leads-content';
    const content = document.getElementById(contentId);
    
    if (content) {
        const cardBody = content.querySelector('.dashboard-card-body');
        // Filter out the empty state div if it's already there
        const visibleItems = cardBody ? Array.from(cardBody.children).filter(child => !child.classList.contains('empty-state')) : [];
        
        if (visibleItems.length === 0) {
            cardBody.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>No recent ${type}s found</p>
                </div>
            `;
            // Collapse the section header when empty to clean up the UI
            content.style.maxHeight = "0";
            document.getElementById(type + '-icon').classList.remove('rotated');
            content.classList.remove('expanded');
        }
    }
}
</script>

@endsection