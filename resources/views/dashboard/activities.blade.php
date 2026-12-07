@extends('layouts.app')

@section('content')

{{-- Injecting custom styles to match the Contacts/Leads pages --}}
<style>
    :root {
        --primary: #aec736;
        --primary-dark: #8fa82b;
        --secondary: #1e293b;
        --bg-main: #f8fafc;
        --bg-card: #ffffff;
        --text-primary: #0f172a;
        --text-secondary: #64748b;
        --border: #e2e8f0;
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --radius: 12px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Main Container */
    .contacts-container {
        padding: 32px;
        background: var(--bg-main);
        min-height: 100vh;
    }
    
    /* Header Styles */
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

    /* Custom Primary Button */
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
        box-shadow: var(--shadow-md);
    }
    
    /* Activity Card */
    .activity-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }
    
    /* List Item Styling */
    .list-group-item {
        border-left: none;
        border-right: none;
        padding: 16px 24px;
        background: var(--bg-card);
        transition: background-color 0.2s ease;
        
        /* Apply background to unread items */
        border-left: 5px solid transparent;
    }
    
    .list-group-item:first-child {
        border-top: none;
    }
    
    .list-group-item:last-child {
        border-bottom: none;
    }

    .list-group-item.unread {
        background: rgba(174, 199, 54, 0.05); /* Light primary background for unread */
        border-left-color: var(--primary);
        font-weight: 500;
    }
    
    .list-group-item.unread:hover {
        background: rgba(174, 199, 54, 0.1);
    }
    
    .list-group-item:hover {
        background: var(--bg-main);
    }

    .activity-message {
        color: var(--text-primary);
        font-weight: 500;
        line-height: 1.5;
    }

    .activity-time {
        color: var(--text-secondary);
        font-size: 13px;
    }
    
    .mark-read-btn {
        color: var(--primary) !important;
        text-decoration: none !important;
        font-weight: 600;
        transition: color 0.2s ease;
    }
    
    .mark-read-btn:hover {
        color: var(--primary-dark) !important;
    }

    /* Empty State */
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
    
    /* Pagination Styling */
    .pagination-controls {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 24px;
    }

    .pagination-btn {
        font-size: 14px;
        padding: 6px 14px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        color: var(--text-secondary);
        text-decoration: none;
        transition: var(--transition);
    }

    .pagination-btn:hover:not(.active):not(.disabled) {
        background: var(--bg-main);
        border-color: var(--primary);
    }

    .pagination-btn.active {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        font-weight: 600;
    }

    .pagination-btn.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }


    /* Mobile Responsive */
    @media (max-width: 768px) {
        .contacts-container {
            padding: 20px 16px;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 16px;
        }

        .page-header .btn {
            width: 100%;
            justify-content: center;
        }
        
        .activity-card {
            box-shadow: none;
            border: none;
        }
        
        .list-group-item {
            padding: 12px 0;
            margin: 0 16px;
            border-bottom: 1px solid var(--border);
        }
    }
</style>

<div class="contacts-container">
    {{-- Page Header --}}
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Activities</li>
                </ol>
            </nav>
            <h2>Recent Activities</h2>
        </div>
        <a href="{{ route('notifications.markAllAsRead') }}" class="btn btn-primary-custom">
            <i class="bi bi-check-circle-fill"></i> Mark All as Read
        </a>
    </div>

    {{-- Activity Card --}}
    <div class="activity-card">
        <div class="card-body p-0">
            @if($notifications->count())
                <ul class="list-group list-group-flush">
                    @foreach($notifications as $notification)
                        {{-- Determine if unread based on Laravel's built-in read_at field --}}
                        <li class="list-group-item d-flex justify-content-between align-items-start {{ $notification->read_at ? '' : 'unread' }}">
                            <div>
                                <div class="activity-message">
                                    {{ $notification->data['message'] ?? 'New Activity Notification' }}
                                </div>
                                <small class="activity-time">
                                    <i class="bi bi-clock me-1"></i> {{ $notification->created_at->diffForHumans() }}
                                </small>
                            </div>
                            
                            {{-- Action Button (Only show if unread) --}}
                            @if(!$notification->read_at)
                                <form method="POST" action="{{ route('notifications.markSingle', $notification->id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link mark-read-btn" title="Mark as Read">
                                        Mark as Read
                                    </button>
                                </form>
                            @else
                                <span class="badge text-success-emphasis bg-success-subtle" style="font-size: 11px;">Read</span>
                            @endif
                        </li>
                    @endforeach
                </ul>

                {{-- Custom Pagination --}}
                @if ($notifications->hasPages())
                    <div class="pagination-controls p-4">
                        <nav aria-label="Pagination">
                            {{-- Previous --}}
                            <a href="{{ $notifications->previousPageUrl() ?? '#' }}" 
                               class="pagination-btn {{ $notifications->onFirstPage() ? 'disabled' : '' }}">
                                <i class="bi bi-chevron-left"></i>
                            </a>

                            {{-- Page Numbers --}}
                            @foreach ($notifications->getUrlRange(1, $notifications->lastPage()) as $page => $url)
                                <a href="{{ $url }}" 
                                   class="pagination-btn {{ $page == $notifications->currentPage() ? 'active' : '' }}">
                                    {{ $page }}
                                </a>
                            @endforeach

                            {{-- Next --}}
                            <a href="{{ $notifications->nextPageUrl() ?? '#' }}" 
                               class="pagination-btn {{ $notifications->hasMorePages() ? '' : 'disabled' }}">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </nav>
                    </div>
                @endif


            @else
                <div class="empty-state">
                    <i class="bi bi-bell-slash"></i>
                    <h5>No recent activity</h5>
                    <p>It's quiet here. Everything is up to date!</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
