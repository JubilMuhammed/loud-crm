@extends('layouts.app')

@section('content')

@php
    // Helper function to determine badge/button style (ensure this is globally available or defined here)
    $getStatusClasses = function ($status) {
        return match($status) {
            'All' => ['bg-secondary', 'text-white'],
            'Attended' => ['bg-success', 'text-white'],
            'Not Attended' => ['bg-danger', 'text-white'],
            'Rescheduled' => ['bg-warning', 'text-dark'],
            'Not Interested' => ['bg-dark-subtle', 'text-dark'],
            'Warm' => ['bg-info', 'text-dark'],
            'Hot' => ['bg-danger', 'text-white'],
            'Cold' => ['bg-primary', 'text-white'],
            default => ['bg-light', 'text-dark'],
        };
    };
@endphp

<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2">
            <li class="breadcrumb-item"><a href="{{ route('contacts.page') }}" class="text-decoration-none" style="color: #aec736;">Contacts</a></li>
            <li class="breadcrumb-item">Export by Status</li>
        </ol>
    </nav>
    <h2 class="mb-4 fw-bold" style="color: #0000009f;">Export Contacts by Status</h2>
    <p class="text-muted">Select a category below to download an Excel file containing only those contacts.</p>

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <div class="row g-3">
                @foreach($statuses as $status)
                    @php
                        [$bgColor, $textColor] = $getStatusClasses($status);
                        $routeParams = ['status' => $status];
                    @endphp
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <a href="{{ route('contacts.export.status', $routeParams) }}" class="text-decoration-none">
                            <div class="card h-100 hover-card border-{{ str_replace(['bg-', 'text-white'], ['', ''], $bgColor) }}" style="transition: transform 0.2s;">
                                <div class="card-body text-center p-3">
                                    <div class="mb-2">
                                        <span class="badge {{ $bgColor }} {{ $textColor }} fs-6 px-3 py-2 rounded-pill">
                                            {{ $status }}
                                        </span>
                                    </div>
                                    <p class="fw-bold mb-0 text-dark">
                                        Export
                                    </p>
                                    <i class="bi bi-download mt-1 d-block text-secondary small"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection