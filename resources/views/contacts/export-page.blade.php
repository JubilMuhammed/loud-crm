@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0">Export Contacts</h2>
            <p class="text-muted mt-2">Download your contacts by status category</p>
        </div>
    </div>

    <div class="row g-4">
        @foreach($statuses as $status)
            @php
                $icon = match($status) {
                    'All' => 'bi-collection',
                    'Attended' => 'bi-check-circle',
                    'Not Attended' => 'bi-x-circle',
                    'Rescheduled' => 'bi-calendar-event',
                    'Not Interested' => 'bi-hand-thumbs-down',
                    'Warm' => 'bi-thermometer-half',
                    'Hot' => 'bi-fire',
                    'Cold' => 'bi-snow',
                    default => 'bi-file-earmark'
                };
                
                $bgColor = match($status) {
                    'All' => 'linear-gradient(135deg, #6366f1, #4f46e5)',
                    'Attended' => 'linear-gradient(135deg, #10b981, #059669)',
                    'Not Attended' => 'linear-gradient(135deg, #ef4444, #dc2626)',
                    'Rescheduled' => 'linear-gradient(135deg, #f59e0b, #d97706)',
                    'Not Interested' => 'linear-gradient(135deg, #6b7280, #4b5563)',
                    'Warm' => 'linear-gradient(135deg, #f97316, #ea580c)',
                    'Hot' => 'linear-gradient(135deg, #dc2626, #b91c1c)',
                    'Cold' => 'linear-gradient(135deg, #06b6d4, #0891b2)',
                    default => 'linear-gradient(135deg, #8b5cf6, #7c3aed)'
                };
            @endphp

            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 border-0 shadow-sm" style="overflow: hidden;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-3 p-3 d-flex align-items-center justify-content-center" 
                                 style="background: {{ $bgColor }}; width: 56px; height: 56px;">
                                <i class="{{ $icon }} text-white" style="font-size: 24px;"></i>
                            </div>
                        </div>
                        
                        <h5 class="card-title mb-2">{{ $status }}</h5>
                        <p class="text-muted small mb-3">
                            Export all contacts with <strong>{{ $status }}</strong> status
                        </p>
                        
                        <a href="{{ route('contacts.export.status', ['status' => $status]) }}" 
                           class="btn w-100 text-white" 
                           style="background: {{ $bgColor }}; border: none;">
                            <i class="bi bi-download me-2"></i>
                            Download Excel
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start">
                        <div class="rounded-3 p-3 me-3" style="background: rgba(174, 199, 54, 0.1);">
                            <i class="bi bi-info-circle" style="font-size: 24px; color: var(--primary);"></i>
                        </div>
                        <div>
                            <h6 class="mb-2">Export Information</h6>
                            <p class="text-muted mb-2 small">
                                Your export will include the following fields: ID, Name, Email, Phone, Location, 
                                Contact Person, Source, Sales Agent, Latest Status, and Created At.
                            </p>
                            <p class="text-muted mb-0 small">
                                <strong>Note:</strong> The export will respect your user permissions. 
                                @if(auth()->user()->role !== 2)
                                    You will only export contacts that you have created.
                                @else
                                    As a Super Admin, you can export all contacts in the system.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15) !important;
    }
    
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
</style>
@endsection