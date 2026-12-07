{{-- resources/views/dashboard/partials/hr_dashboard_content.blade.php --}}

{{--
    NOTE: The outer "hr-container" class is typically defined in the parent view.
    We are setting padding: 0 here so the main user.blade.php can control the outer padding.
--}}
<div class="hr-content-wrapper"> 
    
    <div class="page-header mb-4" style="padding: 0;">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="mb-0" style="font-weight: 600; color: var(--text-primary);">
                <i class="bi bi-briefcase-fill me-2" style="color: var(--primary);"></i>HR Overview
            </h3> 
            <a href="{{ route('hr.cvs.create') }}" class="btn btn-primary-custom" style="padding: 8px 16px;">
                <i class="bi bi-file-earmark-arrow-up me-2"></i>Upload CV
            </a>
        </div>
    </div>

    {{-- STATS CARDS (Using assumed standard stat-card styles) --}}
    <div class="row g-4 mb-4">
        
        {{-- Total CVs --}}
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(174, 199, 54, 0.1); color: var(--primary);">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="stat-value">{{ $totalCVs ?? 0 }}</div>
                <div class="stat-label">Total CVs</div>
            </div>
        </div>
        
        {{-- New Applications --}}
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                    <i class="bi bi-inbox"></i>
                </div>
                <div class="stat-value">{{ $newCVs ?? 0 }}</div>
                <div class="stat-label">New Applications</div>
            </div>
        </div>
        
        {{-- Shortlisted --}}
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(34, 197, 94, 0.1); color: #22c55e;">
                    <i class="bi bi-star"></i>
                </div>
                <div class="stat-value">{{ $shortlisted ?? 0 }}</div>
                <div class="stat-label">Shortlisted</div>
            </div>
        </div>
        
        {{-- Interviews Scheduled --}}
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(251, 146, 60, 0.1); color: #fb923c;">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-value">{{ $interviewed ?? 0 }}</div>
                <div class="stat-label">Interviews Scheduled</div>
            </div>
        </div>
    </div>

    {{-- RECENT CVS TABLE (Using stat-card for unified look) --}}
    <div class="stat-card">
        <div class="d-flex justify-content-between align-items-center mb-3" style="border-bottom: 1px solid var(--border); padding-bottom: 15px; margin-bottom: 15px !important;">
            <h5 class="mb-0" style="color: var(--text-primary); font-weight: 600;">
                <i class="bi bi-clock-history me-2" style="color: var(--text-secondary);"></i>Recent Applications
            </h5>
            <a href="{{ route('hr.cvs.index') }}" class="btn btn-sm" style="color: var(--primary); border: 1px solid var(--primary); font-weight: 500;">View All</a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background: var(--bg-main);">
                    <tr>
                        <th style="color: var(--text-secondary); font-size: 13px;">Candidate Name</th>
                        <th style="color: var(--text-secondary); font-size: 13px;">Position</th>
                        <th style="color: var(--text-secondary); font-size: 13px;">Application Date</th>
                        <th style="color: var(--text-secondary); font-size: 13px;">Status</th>
                        <th style="color: var(--text-secondary); font-size: 13px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentCVs ?? [] as $cv)
                    <tr style="cursor: pointer;">
                        <td style="font-weight: 600; color: var(--text-primary);">{{ $cv->candidate_name }}</td>
                        <td>{{ $cv->position_applied ?? 'N/A' }}</td>
                        <td>{{ $cv->application_date ? $cv->application_date->format('M d, Y') : 'N/A' }}</td>
                        <td>
                            {{-- Assumes getStatusColorAttribute is available on CVDocument model --}}
                            <span class="badge bg-{{ $cv->status_color }}">{{ $cv->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('hr.cvs.show', $cv) }}" class="action-btn" title="View Details" style="margin-right: 0;">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No recent CVs uploaded.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>