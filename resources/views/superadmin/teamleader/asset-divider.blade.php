@extends('layouts.app')

@section('content')
<div class="content-header mb-4">
    <h2 class="fw-bold"><i class="bi bi-arrow-down-up me-2"></i>Divide & Assign Leads/Contacts</h2>
    <p class="text-secondary">Assign your own leads and contacts to members of your team.</p>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">Please check the form below for errors.</div>
@endif

<form action="{{ route('teamleader.assets.assign') }}" method="POST">
    @csrf
    <div class="card p-4 shadow-sm mb-4">
        <h5 class="card-title mb-4">1. Select Assets to Assign (Your Own)</h5>

        <div class="row">
            {{-- Contacts List --}}
            <div class="col-md-6">
                <div class="card card-body" style="height: 400px; overflow-y: auto;">
                    <h6 class="fw-bold mb-3">Your Contacts ({{ $leaderContacts->count() }})</h6>
                    @forelse($leaderContacts as $contact)
                        <div class="form-check">
                            <input class="form-check-input asset-checkbox" type="checkbox" name="asset_ids[]" value="{{ $contact->id }}" data-type="contact" id="contact-{{ $contact->id }}">
                            <label class="form-check-label" for="contact-{{ $contact->id }}">
                                {{ $contact->name }} ({{ $contact->email }})
                            </label>
                        </div>
                    @empty
                        <p class="text-muted">No contacts currently assigned to you.</p>
                    @endforelse
                </div>
            </div>

            {{-- Leads List --}}
            <div class="col-md-6">
                <div class="card card-body" style="height: 400px; overflow-y: auto;">
                    <h6 class="fw-bold mb-3">Your Leads ({{ $leaderLeads->count() }})</h6>
                    @forelse($leaderLeads as $lead)
                        <div class="form-check">
                            <input class="form-check-input asset-checkbox" type="checkbox" name="asset_ids[]" value="{{ $lead->id }}" data-type="lead" id="lead-{{ $lead->id }}">
                            <label class="form-check-label" for="lead-{{ $lead->id }}">
                                {{ $lead->name }} ({{ $lead->phone }})
                            </label>
                        </div>
                    @empty
                        <p class="text-muted">No leads currently assigned to you.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card p-4 shadow-sm mb-4">
        <h5 class="card-title mb-4">2. Assign to Team Member</h5>
        <div class="row g-3">
            <div class="col-md-8">
                <label for="new_user_id" class="form-label">Select Team Member</label>
                <select name="new_user_id" id="new_user_id" class="form-select" required>
                    <option value="">-- Choose Member --</option>
                    @foreach($teamMembers as $member)
                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                    @endforeach
                </select>
                @error('new_user_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary-custom w-100" id="assignButton" disabled>
                    Assign (<span id="selectedCount">0</span>) Assets
                </button>
            </div>
        </div>
        <input type="hidden" name="asset_type" id="assetTypeHidden" required>
        @error('asset_type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        @error('asset_ids') <div class="text-danger small mt-1">You must select at least one asset.</div> @enderror
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.asset-checkbox');
        const assignButton = document.getElementById('assignButton');
        const selectedCountSpan = document.getElementById('selectedCount');
        const assetTypeHidden = document.getElementById('assetTypeHidden');
        let selectedType = null;

        function updateAssignmentForm() {
            let selectedCount = 0;
            let currentSelectedType = null;

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    selectedCount++;
                    if (!currentSelectedType) {
                        currentSelectedType = cb.dataset.type;
                    }
                }
            });

            // Update the UI count
            selectedCountSpan.textContent = selectedCount;
            
            // Logic for disabling/enforcing single type selection
            if (selectedCount > 0) {
                // Check if all selected items are of the same type
                const allSameType = Array.from(checkboxes).filter(cb => cb.checked).every(cb => cb.dataset.type === currentSelectedType);

                if (allSameType) {
                    assignButton.disabled = false;
                    assetTypeHidden.value = currentSelectedType;
                } else {
                    assignButton.disabled = true;
                    assetTypeHidden.value = '';
                    alert('You can only assign Leads OR Contacts at once. Please de-select one type.');
                }
            } else {
                assignButton.disabled = true;
                assetTypeHidden.value = '';
            }

            // Update disabled state for checkboxes of the non-selected type
            checkboxes.forEach(cb => {
                if (selectedCount > 0 && cb.dataset.type !== currentSelectedType && cb.checked) {
                    // This checkbox is the reason for the mixed selection alert
                } else if (selectedCount > 0 && cb.dataset.type !== currentSelectedType) {
                    cb.disabled = true;
                } else {
                    cb.disabled = false;
                }
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateAssignmentForm);
        });

        // Run once on load
        updateAssignmentForm();
    });
</script>
@endsection