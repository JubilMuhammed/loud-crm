@extends('layouts.app')

@section('content')

@php
    use Carbon\Carbon;
    $hiddenItems = session('hidden_recent_items', []);

    // --- START: PHP LOGIC FOR MODAL DATA (RETAINED) ---
    // Merge logic for generating modals for category items not already in the 'recent' lists
    $allCategoryContacts = collect($hotItems ?? [])
        ->merge($warmItems ?? [])
        ->merge($coldItems ?? [])
        ->where('type', 'Contact')
        ->unique('id')
        ->pluck('id');
    
    // Assuming $recentContacts is an Eloquent Collection or similar
    $recentContactIds = isset($recentContacts) ? $recentContacts->pluck('id') : collect([]);
    $additionalContactIds = $allCategoryContacts->diff($recentContactIds);
    // NOTE: This line requires access to your Contact model; adjust if models are namespaced differently.
    $additionalContacts = \App\Models\Contact::whereIn('id', $additionalContactIds)->get(); 

    $allCategoryLeads = collect($hotItems ?? [])
        ->merge($warmItems ?? [])
        ->merge($coldItems ?? [])
        ->where('type', 'Lead')
        ->unique('id')
        ->pluck('id');
    
    // Assuming $recentLeads is an Eloquent Collection or similar
    $recentLeadIds = isset($recentLeads) ? $recentLeads->pluck('id') : collect([]);
    $additionalLeadIds = $allCategoryLeads->diff($recentLeadIds);
    // NOTE: This line requires access to your Lead model; adjust if models are namespaced differently.
    $additionalLeads = \App\Models\Lead::whereIn('id', $additionalLeadIds)->get();
    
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
    // --- END: PHP LOGIC FOR MODAL DATA ---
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
        --header-color: #aec736; /* Target color */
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

    /* Stylish Header with solid primary color (as requested) */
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

    .stat-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 24px;
        border: 1px solid var(--border);
        transition: var(--transition);
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary);
    }

    .stat-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
    }

    .stat-card-icon.primary {
        background: linear-gradient(135deg, rgba(174, 199, 54, 0.15), rgba(174, 199, 54, 0.05));
        color: var(--primary);
    }

    .stat-card-icon.success {
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(34, 197, 94, 0.05));
        color: #22c55e;
    }

    .stat-card h6 {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-secondary);
        margin: 0 0 8px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-card h3 {
        font-size: 32px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .dashboard-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-md);
    }
    
    .dashboard-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
        background: var(--bg-main); /* Solid, non-gradient background */
        color: var(--text-primary);
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }
    
    body.dark-mode .dashboard-card-header {
        background: var(--border);
        box-shadow: none;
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
        color: var(--primary-dark);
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
        padding: 16px 24px;
        border-bottom: 1px solid var(--border);
        transition: all 0.2s ease-in-out;
        cursor: pointer;
    }

    .item-list-item:hover {
        background: var(--bg-main);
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
        padding: 48px 24px;
        text-align: center;
        color: var(--text-secondary);
    }

    .empty-state i {
        font-size: 48px;
        opacity: 0.3;
        margin-bottom: 16px;
        display: block;
    }

    /* Collapsible Styles */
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
        max-height: 2000px; /* Use a large number for smooth scrolling effect */
    }
    
    .category-badge {
        font-size: 13px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
    }
    /* Category badge colors (retaining the visual distinction) */
    .category-badge.hot {
        background: #dbdbdbff;
        color: #000000ff;
        border: 1px solid #dbdbdbff;
    }
    .category-badge.warm {
        background: #dbdbdbff;
        color: #000000ff;
        border: 1px solid #dbdbdbff;
    }
    .category-badge.cold {
        background: #dbdbdbff;
        color: #000000ff;
        border: 1px solid #dbdbdbff;
    }
    
    /* Small stat item adjustments for top rows */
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


    @media (max-width: 991px) {
        .stat-item {
            width: 100%;
        }
        .stat-list {
            flex-direction: row;
            flex-wrap: wrap;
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
                <li class="breadcrumb-item"><a href="#">SuperAdmin Dashboard</a></li>
            </ol>
        </nav>
        <h2>Dashboard 👋</h2>
    </div>

    {{-- Stats Row (Top Left) - Replicated from User Dashboard's layout --}}
    <div class="row g-4 mb-4">
        {{-- Counts Section (Left: col-md-4) - Using the summary card style from the user dashboard's top row --}}
        <div class="col-lg-4 col-md-12">
            <div class="summary-card dashboard-card p-4">
                <h5 class="fw- mb-4" style="color: #000000;">Total Count Summary</h5>
                <div class="stat-list">
                    <a href="{{ route('contacts.page') }}" class="stat-item">
                        <div class="stat-icon-small contact">
                            <i class="bi bi-person-lines-fill"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Total Contacts</h6>
                            <h3tyle="color: #000000ff;">{{ $contactsCount ?? 0 }}</h3>
                        </div>
                    </a>
                    <a href="{{ route('leads.index') }}" class="stat-item">
                        <div class="stat-icon-small lead">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Total Leads</h6>
                            <h3 style="color: #000000ff;">{{ $leadsCount ?? 0 }}</h3>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        {{-- Today's Follow-ups Section (Right: col-md-8) --}}
        <div class="col-lg-8 col-md-12">
            <div class="dashboard-card">
                <div class="dashboard-card-header collapse-header" onclick="toggleSection('followups')">
                    <h5>
                        <i class="bi bi-calendar-check"></i>
                        Today's Follow-ups
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <small class="text-muted">{{ now()->format('l, d M Y') }}</small>
                        <i class="bi bi-chevron-down collapse-icon" id="followups-icon"></i>
                    </div>
                </div>
                <div class="collapse-content expanded" id="followups-content">
                    <div class="dashboard-card-body" style="max-height: 250px;">
                        @if(isset($todayFollowUps) && $todayFollowUps->count())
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
    </div>
    {{-- Report Section for Admins --}}
{{-- Report Download Section --}}
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <div>
                    <h5>
                        <i class="bi bi-file-earmark-excel"></i>
                        Generate Lead Reports
                    </h5>
                    <small class="text-muted">Download global lead summaries as CSV</small>
                </div>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <a href="{{ route('dashboard.report.download', ['period' => 'daily']) }}"
                       class="btn btn-sm" style="background:var(--primary);color:#fff;border:none;padding:6px 16px;border-radius:8px;font-weight:600;"
                       title="Today's leads">
                        <i class="bi bi-download me-1"></i> Daily
                    </a>
                    <a href="{{ route('dashboard.report.download', ['period' => 'weekly']) }}"
                       class="btn btn-sm" style="background:var(--primary);color:#fff;border:none;padding:6px 16px;border-radius:8px;font-weight:600;"
                       title="This week's leads">
                        <i class="bi bi-download me-1"></i> Weekly
                    </a>
                    <a href="{{ route('dashboard.report.download', ['period' => 'monthly']) }}"
                       class="btn btn-sm" style="background:var(--primary);color:#fff;border:none;padding:6px 16px;border-radius:8px;font-weight:600;"
                       title="This month's leads">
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
                                       style="min-width:150px;" max="{{ now()->format('Y-m-d') }}">
                            </div>
                            <div>
                                <label class="form-label mb-1" style="font-size:12px; color:var(--text-secondary);">To</label>
                                <input type="date" name="date_to" class="form-control form-control-sm"
                                       style="min-width:150px;" max="{{ now()->format('Y-m-d') }}">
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

{{-- Performance Charts Section --}}
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="dashboard-card p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Status Distribution</h5>
            <div style="height: 300px;">
                <canvas id="statusPieChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="dashboard-card p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-bar-chart-line-fill me-2 text-success"></i>Agent Performance</h5>
            <div style="height: 300px;">
                <canvas id="userBarChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pie Chart
    new Chart(document.getElementById('statusPieChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($pieLabels) !!},
            datasets: [{
                data: {!! json_encode($pieData) !!},
                backgroundColor: ['#ef4444', '#fbbf24', '#3b82f6', '#22c55e', '#aec736'],
            }]
        }
    });

    // Bar Chart
    new Chart(document.getElementById('userBarChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($userLabels) !!},
            datasets: [{
                label: 'Total Assets',
                data: {!! json_encode($userData) !!},
                backgroundColor: '#aec736',
                borderRadius: 5
            }]
        }
    });
});
</script>

    {{-- Hot, Warm, Cold Categories (Full Width) with Collapsible Functionality --}}
    <div class="row g-4 mb-4">
        {{-- Hot --}}
        <div class="col-md-4">
            <div class="dashboard-card">
                <div class="dashboard-card-header collapse-header" onclick="toggleSection('hot-cat')">
                    <h5>
                        <i class="bi bi-fire" style="color: #ef4444;"></i>
                        Hot Leads
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <span class="category-badge hot">{{ $hotItems->count() }}</span>
                        <i class="bi bi-chevron-down collapse-icon" id="hot-cat-icon"></i>
                    </div>
                </div>
                <div class="collapse-content" id="hot-cat-content">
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
                                                <span class="item-badge {{ strtolower($item['type']) }}">{{ $item['type'] }}</span>
                                            </div>
                                            <div class="item-meta mb-1"><i class="bi bi-envelope"></i> {{ $item['email'] ?: 'N/A' }}</div>
                                            <div class="item-meta"><i class="bi bi-telephone"></i> {{ $item['phone'] ?: 'N/A' }}</div>
                                        </div>
                                        <div class="text-end">
                                            <small class="d-block text-muted mb-2">{{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}</small>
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
                <div class="dashboard-card-header collapse-header" onclick="toggleSection('warm-cat')">
                    <h5>
                        <i class="bi bi-sun" style="color: #fbbf24;"></i>
                        Warm Leads
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <span class="category-badge warm">{{ $warmItems->count() }}</span>
                        <i class="bi bi-chevron-down collapse-icon" id="warm-cat-icon"></i>
                    </div>
                </div>
                <div class="collapse-content" id="warm-cat-content">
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
                                                <span class="item-badge {{ strtolower($item['type']) }}">{{ $item['type'] }}</span>
                                            </div>
                                            <div class="item-meta mb-1"><i class="bi bi-envelope"></i> {{ $item['email'] ?: 'N/A' }}</div>
                                            <div class="item-meta"><i class="bi bi-telephone"></i> {{ $item['phone'] ?: 'N/A' }}</div>
                                        </div>
                                        <div class="text-end">
                                            <small class="d-block text-muted mb-2">{{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}</small>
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
                <div class="dashboard-card-header collapse-header" onclick="toggleSection('cold-cat')">
                    <h5>
                        <i class="bi bi-snow" style="color: #3b82f6;"></i>
                        Cold Leads
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <span class="category-badge cold">{{ $coldItems->count() }}</span>
                        <i class="bi bi-chevron-down collapse-icon" id="cold-cat-icon"></i>
                    </div>
                </div>
                <div class="collapse-content" id="cold-cat-content">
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
                                                <span class="item-badge {{ strtolower($item['type']) }}">{{ $item['type'] }}</span>
                                            </div>
                                            <div class="item-meta mb-1"><i class="bi bi-envelope"></i> {{ $item['email'] ?: 'N/A' }}</div>
                                            <div class="item-meta"><i class="bi bi-telephone"></i> {{ $item['phone'] ?: 'N/A' }}</div>
                                        </div>
                                        <div class="text-end">
                                            <small class="d-block text-muted mb-2">{{ \Carbon\Carbon::parse($item['created_at'])->diffForHumans() }}</small>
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

{{-- Third Row: Not Interested, Wrong Number, Quotation Sent --}}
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
        {{-- Recent Contacts (Retaining original collapsible structure) --}}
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

        {{-- Recent Leads (Retaining original collapsible structure) --}}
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
    <div class="row g-4 mb-4">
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
    
    <!-- {{-- Admin-Specific: Lead Access Management Section --}}
    <div class="row g-4">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="dashboard-card-header collapse-header" onclick="toggleSection('access')">
                    <h5>
                        <i class="bi bi-key"></i>
                        Manage Lead Access
                    </h5>
                    <i class="bi bi-chevron-down collapse-icon" id="access-icon"></i>
                </div>
                <div class="collapse-content" id="access-content">
                    <div class="dashboard-card-body" style="max-height: 400px;">
                        @if(isset($recentLeads) && $recentLeads->count())
                            @php
                                // Filter leads that are marked as 'fetched' and need explicit access management by superadmin
                                $leadsForAccess = $recentLeads->filter(function($lead) {
                                    return isset($lead->is_fetched) && $lead->is_fetched;
                                });
                            @endphp

                            @if($leadsForAccess->count() > 0)
                                @foreach($leadsForAccess as $lead)
                                <div class="item-list-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="item-name">
                                            {{ $lead->name }}
                                            <span class="item-badge lead">Lead</span>
                                        </div>
                                        <div class="item-meta">
                                            {{ $lead->email ?: 'N/A' }} | {{ $lead->phone ?: 'N/A' }}
                                        </div>
                                    </div>
                                    {{-- Assuming a route 'leads.access' exists for a dedicated access management page --}}
                                    <a href="{{ route('leads.accessPage', $lead->id) }}" class="action-btn" title="Manage Access">
                                        <i class="bi bi-key"></i>
                                    </a>
                                </div>
                                @endforeach
                            @else
                                <div class="empty-state">
                                    <i class="bi bi-person-lock"></i>
                                    <p>No fetched leads available for access management.</p>
                                </div>
                            @endif
                        @else
                            <div class="empty-state">
                                <i class="bi bi-person-lock"></i>
                                <p>No leads available for access management.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->

{{-- Footer --}}
<footer class="text-center py-3" style="background: var(--bg-main); border-top: 1px solid var(--border); margin-top: 32px;">
    <p class="text-muted small mb-0">
        &copy; {{ date('Y') }} All rights reserved. | Design & Developed by 
        <a href="https://loudimc.com" target="_blank" style="color: var(--primary); text-decoration: none; font-weight: 600;">loudimc.com</a>
    </p>
</footer>

{{-- ALL MODALS (RETAINED/MERGED) --}}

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
                            <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Email Address<span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email address">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Phone Number<span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="Enter phone number">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Creation Date</label>
                            <input type="date" name="creation_date" class="form-control" value="{{ old('creation_date', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Quotation Date</label>
                            <input type="date" name="quotation_date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="Enter location">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Contact Person</label>
                            <input type="text" name="contact_person" class="form-control" placeholder="Enter contact person">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Source</label>
                            <input type="text" name="source" class="form-control" placeholder="Enter source">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Sales Agent</label>
                            <input type="text" name="sales_agent" class="form-control" placeholder="Enter sales agent">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button
                        type="submit"
                        class="btn"
                        style="background-color: #aec736; color: white; transition: background-color 0.3s ease;"
                        onmouseover="this.style.backgroundColor='#92a830'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 8px rgba(0, 0, 0, 0.1)';"
                        onmouseout="this.style.backgroundColor='#aec736'; this.style.transform='translateY(0)'; this.style.boxShadow='none';"
                    >
                        <i class="bi bi-check-circle me-1"></i>Add Contact
                    </button>
                </div>
            </form>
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
                    <p class="mb-3">Upload a file (<strong>.csv, .xlsx, .xls</strong>) with the correct headers.</p>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Choose File</label>
                        <input type="file" name="file" accept=".csv,.xlsx,.xls" required class="form-control">
                        @error('file')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload"></i> Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View Contact Modals (Recent & Categories) --}}
@php
    // Merge all contacts needed for modals to avoid duplication and missing modals
    $allContacts = collect($recentContacts ?? [])->merge($additionalContacts ?? [])->unique('id');
@endphp
@foreach($allContacts as $contact)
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
                                    // Use a stable index for contacts
                                    $bgColor = $colors[$loop->iteration % count($colors)];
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

                                    @if(isset($contact->extra_data) && is_array($contact->extra_data))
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
                                    <div class="col-md-4">
                                        <label>Date</label>
                                        <input type="date" name="follow_up_date" class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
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
                                    <div class="col-md-4">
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

{{-- View Lead Modals (Recent & Categories) --}}
@php
    // Merge all leads needed for modals
    $allLeads = collect($recentLeads ?? [])->merge($additionalLeads ?? [])->unique('id');
@endphp
@foreach($allLeads as $lead)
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
                    @if(isset($lead->extra_data) && is_array($lead->extra_data))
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
                    
                    {{-- SuperAdmin Access Management Section --}}
                    @if(isset($users))
                    <div class="col-md-12">
                        <hr class="my-3">
                        <h5 class="mb-3 fw-bold text-primary">Access Management</h5>
                        <form action="{{ route('leads.assignAccess', $lead->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-medium">Select users who can view this lead:</label>
                                <select name="user_ids[]" multiple class="form-control" size="4">
                                    {{-- NOTE: $users variable must be passed from the controller for this to work --}}
                                    @foreach($users as $user) 
                                        <option value="{{ $user->id }}"
                                            {{ (isset($lead->allowedUsers) && $lead->allowedUsers->contains($user->id)) ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Hold Ctrl (Cmd on Mac) to select multiple users</small>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-key me-1"></i>Update Access
                            </button>
                        </form>
                    </div>
                    @endif

                    @if($lead->followUps->count())
                    <div class="col-md-12">
                        <strong>Follow-Up History:</strong>
                        <div class="mt-2">
                            @foreach($lead->followUps->sortByDesc('follow_up_date') as $fu)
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
                <a href="{{ route('leads.accessPage', $lead->id) }}" class="btn btn-info">
                    <i class="bi bi-key me-1"></i>Manage Access
                </a>
                <button type="button" class="btn" data-bs-dismiss="modal" style="background-color: #dc3545; border-color: #dc3545; color: white;" onmouseover="this.style.backgroundColor='#c82333'; this.style.borderColor='#bd2130';" onmouseout="this.style.backgroundColor='#dc3545'; this.style.borderColor='#dc3545';">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- Import Leads Modal --}}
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
                    <p class="mb-3">Upload a file (<strong>.csv, .xlsx, .xls</strong>) with the correct headers.</p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Choose File</label>
                        <input type="file" name="file" accept=".csv,.xlsx,.xls" required class="form-control">
                        @error('file')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload"></i> Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleSection(section) {
    const content = document.getElementById(section + '-content');
    const icon = document.getElementById(section + '-icon');
    
    // Fallback if the element isn't present in this specific view
    if (!content || !icon) return; 

    content.classList.toggle('expanded');
    icon.classList.toggle('rotated');

    if (content.classList.contains('expanded')) {
        // Set height dynamically for smooth expansion, adding buffer
        content.style.maxHeight = content.scrollHeight + 50 + "px";
    } else {
        content.style.maxHeight = "0";
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Initial setup: Collapse all sections that are not explicitly marked as 'expanded'
    document.querySelectorAll('.collapse-content').forEach(content => {
        // Only set maxHeight to 0 if it doesn't have the 'expanded' class
        if (!content.classList.contains('expanded')) {
             content.style.maxHeight = "0";
        } else {
            // Ensure expanded content height is calculated correctly on load
            content.style.maxHeight = content.scrollHeight + 50 + "px";
        }
    });

    // Event listener for the "Call" buttons (retained)
    document.querySelectorAll('.call-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            const phoneNumber = this.getAttribute('href').replace('tel:', '');
            const contactType = this.getAttribute('data-type');
            const contactId = this.getAttribute('data-id');
            
            // Call the function to hide the item after calling
            // This is for the "Recently Added" sections only
            if (contactType === 'contact' || contactType === 'lead') {
                hideRecentItem(contactType, contactId);
            }
            
            // Handle non-mobile devices (desktop) - prevent default call behavior and show toast/copy
            if (!/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) { 
                e.preventDefault(); 
                if (navigator.clipboard) { 
                    navigator.clipboard.writeText(phoneNumber).then(function() { 
                        showToast('Phone number copied to clipboard: ' + phoneNumber, 'primary'); 
                    }).catch(function() { 
                        showToast('Phone number: ' + phoneNumber, 'primary'); 
                    }); 
                } else { 
                    showToast('Phone number: ' + phoneNumber, 'primary'); 
                } 
                return false; 
            } 
        }); 
    });
});

function hideRecentItem(type, id) {
    // API call to backend to save the hidden status in session
    fetch('/dashboard/hide-recent-item/' + type + '/' + id, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            // IMPORTANT: CSRF Token must be available in your layout file's head section
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const itemElement = document.getElementById(`recent-${type}-${id}`);
            if (itemElement) {
                // Smoothly fade out and remove the item from the list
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
    // This function checks the Recently Added sections, which use IDs 'contacts' and 'leads'
    const contentId = type + '-content';
    const content = document.getElementById(contentId);
    
    if (content) {
        const cardBody = content.querySelector('.dashboard-card-body');
        // Check for any remaining visible items
        const visibleItems = cardBody ? cardBody.querySelectorAll('.item-list-item') : [];
        
        if (visibleItems.length === 0) {
            // Display the empty state if no items are left
            cardBody.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>No recent ${type}s found</p>
                </div>
            `;
            // Collapse the section header when empty
            content.style.maxHeight = "0";
            const iconElement = document.getElementById(type + '-icon');
            if(iconElement) {
                 iconElement.classList.remove('rotated');
            }
            content.classList.remove('expanded');
        }
    }
}

function showToast(message, color = 'primary') { 
    // This requires Bootstrap 5's Toast component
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
    
    // Initialize and show the toast using Bootstrap's JavaScript
    if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
    } else {
        toast.style.opacity = 1;
        setTimeout(() => {
            toast.style.opacity = 0;
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    toast.addEventListener('hidden.bs.toast', () => { 
        toast.remove(); 
    }); 
}
</script>

@endsection


