{{-- resources/views/partials/view_contact_modal.blade.php --}}
@php
    // Ensure $contact is passed and is a valid model object or array
    $item = $contact ?? $item; 
    $initials = strtoupper(substr($item->name, 0, 1)) . (strpos($item->name, ' ') !== false ? strtoupper(substr($item->name, strpos($item->name, ' ') + 1, 1)) : '');
    $colors = ['bg-warning','bg-success','bg-danger','bg-info','bg-primary','bg-secondary'];
    $bgColor = $colors[$item->id % count($colors)];
    $latestFollowUp = $item->latestFollowUp ?? null;
@endphp

<div class="modal-dialog modal-xl">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">{{ $item->name }} - Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center {{ $bgColor }}"
                        style="width: 60px; height: 60px; font-size: 24px; margin: 0 auto 15px;">
                        {{ $initials }}
                    </div>
                    <h5 class="mb-3">{{ $item->name }}</h5>
                    <hr>
                    <div class="text-start small">
                        <p class="mb-2"><strong>Email:</strong> {{ $item->email ?? '--' }}</p>
                        <p class="mb-2"><strong>Phone:</strong> {{ $item->phone ?? '--' }}</p>
                        {{-- Add other contact details fields here using $item->field_name --}}
                        <hr class="my-3">
                        <p class="mb-2"><strong>Latest Status:</strong> {!! renderStatusBadge($latestFollowUp->status ?? 'N/A') !!}</p>
                    </div>
                </div>
                <div class="col-md-8">
                    <h5 class="fw-bold">Activity Timeline</h5>
                    {{-- Activity timeline content here --}}
                </div>
            </div>
        </div>
        <div class="modal-footer">
             <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div>