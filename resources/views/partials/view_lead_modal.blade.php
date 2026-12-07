{{-- resources/views/partials/view_lead_modal.blade.php --}}
@php
    $item = $lead ?? $item;
    $latestFollowUp = $item->latestFollowUp ?? null;
@endphp
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">{{ $item->name }} - Lead Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="row g-3">
                <div class="col-md-6"><strong>Email:</strong> {{ $item->email ?: 'N/A' }}</div>
                <div class="col-md-6"><strong>Phone:</strong> {{ $item->phone ?: 'N/A' }}</div>
                <div class="col-md-12"><strong>City:</strong> {{ $item->city ?: 'N/A' }}</div>
                <div class="col-md-12"><strong>Questions:</strong> <div class="mt-1 p-2 bg-light rounded">{{ $item->questions ?: 'N/A' }}</div></div>
                <hr>
                <div class="col-md-12">
                    <strong>Current Status:</strong>
                    {!! renderStatusBadge($latestFollowUp->status ?? $item->status ?? 'N/A') !!}
                </div>
                {{-- Add Follow-Up History here using $item->followUps --}}
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div>