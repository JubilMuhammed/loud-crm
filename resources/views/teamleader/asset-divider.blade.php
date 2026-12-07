@extends('layouts.app')

@section('content')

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
    }

    body.dark-mode {
        --bg-main: #0f172a;
        --bg-card: #1e293b;
        --text-primary: #f1f5f9;
        --text-secondary: #94a3b8;
        --border: #334155;
    }

    .divide-container {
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

    .page-header p {
        color: var(--text-secondary);
        margin-top: 8px;
        margin-bottom: 0;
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

    .alert {
        border-radius: var(--radius);
        border: 1px solid;
        padding: 16px 20px;
        margin-bottom: 24px;
    }

    .alert-success {
        background: rgba(34, 197, 94, 0.1);
        border-color: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    .divide-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 32px;
        border: 1px solid var(--border);
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
    }

    .card-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .card-title i {
        color: var(--primary);
        font-size: 20px;
    }

    .assets-list-card {
        background: var(--bg-main);
        border-radius: 10px;
        padding: 20px;
        border: 1px solid var(--border);
        height: 400px;
        overflow-y: auto;
    }

    .assets-list-card::-webkit-scrollbar {
        width: 6px;
    }

    .assets-list-card::-webkit-scrollbar-track {
        background: transparent;
    }

    .assets-list-card::-webkit-scrollbar-thumb {
        background: var(--border);
        border-radius: 3px;
    }

    .assets-list-card::-webkit-scrollbar-thumb:hover {
        background: var(--text-secondary);
    }

    .assets-list-card h6 {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 16px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .asset-count {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .form-check {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 8px;
        transition: var(--transition);
        border: 1px solid transparent;
    }

    .form-check:hover {
        background: var(--bg-card);
        border-color: var(--border);
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        border: 2px solid var(--border);
        cursor: pointer;
        transition: var(--transition);
    }

    .form-check-input:checked {
        background-color: var(--primary);
        border-color: var(--primary);
    }

    .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        border-color: var(--primary);
    }

    .form-check-label {
        color: var(--text-primary);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        margin-left: 8px;
    }

    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
        display: block;
    }

    .form-select {
        height: 48px;
        border-radius: 10px;
        border: 1.5px solid var(--border);
        font-size: 14px;
        background: var(--bg-card);
        color: var(--text-primary);
        transition: var(--transition);
        padding: 12px 16px;
    }

    .form-select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border: none;
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
    }

    .btn-primary-custom:hover:not(:disabled) {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }

    .btn-primary-custom:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .text-danger {
        color: #ef4444 !important;
        font-size: 13px;
        margin-top: 6px;
    }

    .text-muted {
        color: var(--text-secondary) !important;
        font-style: italic;
        padding: 20px;
        text-align: center;
    }

    .empty-state {
        padding: 40px 20px;
        text-align: center;
    }

    .empty-state i {
        font-size: 48px;
        opacity: 0.3;
        color: var(--text-secondary);
        margin-bottom: 12px;
        display: block;
    }

    .selection-info {
        background: linear-gradient(90deg, rgba(174, 199, 54, 0.05), rgba(255, 255, 255, 0));
        border-left: 4px solid var(--primary);
        padding: 16px 20px;
        border-radius: 8px;
        margin-top: 16px;
        display: none;
    }

    .selection-info.active {
        display: block;
    }

    .selection-info p {
        margin: 0;
        font-size: 14px;
        color: var(--text-primary);
        font-weight: 500;
    }

    .selection-info .badge {
        background: var(--primary);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 8px;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .divide-container {
            padding: 20px 16px;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h2 {
            font-size: 24px;
        }

        .divide-card {
            padding: 20px;
        }

        .assets-list-card {
            height: 300px;
            padding: 16px;
        }

        .card-title {
            font-size: 16px;
        }

        .btn-primary-custom {
            width: 100%;
            margin-top: 12px;
        }
    }
</style>

<div class="divide-container">
    {{-- Page Header --}}
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('teamleader.members.index') }}">Team Management</a></li>
                <li class="breadcrumb-item active">Divide Assets</li>
            </ol>
        </nav>
        <h2><i class="bi bi-arrow-down-up me-2"></i>Divide & Assign Assets</h2>
        <p>Assign your own leads and contacts to members of your team.</p>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        </div>
    @endif
    
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>Please check the form below for errors.
        </div>
    @endif

    <form action="{{ route('teamleader.assets.assign') }}" method="POST">
        @csrf
        
        {{-- Assets Selection Card --}}
        <div class="divide-card">
            <h5 class="card-title">
                <i class="bi bi-check-square"></i>
                Step 1: Select Assets to Assign
            </h5>

            <div class="row g-3">
                {{-- Contacts List --}}
                <div class="col-lg-6">
                    <div class="assets-list-card">
                        <h6>
                            <div class="form-check" style="background: var(--bg-card); border: 1px solid var(--border); margin-bottom: 12px;">
    <input class="form-check-input" 
           type="checkbox" 
           id="selectAllContacts"
           style="width: 18px; height: 18px;">
    <label class="form-check-label" for="selectAllContacts" style="font-weight: 600; color: var(--primary);">
        <i class="bi bi-check-all me-1"></i>Select All Contacts
    </label>
</div>
                            <span><i class="bi bi-person-lines-fill me-2"></i>Your Contacts</span>
                            <span class="asset-count">{{ $leaderContacts->count() }}</span>
                        </h6>
                        @forelse($leaderContacts as $contact)
                            <div class="form-check">
                                <input class="form-check-input asset-checkbox" 
                                       type="checkbox" 
                                       name="asset_ids[]" 
                                       value="{{ $contact->id }}" 
                                       data-type="contact" 
                                       id="contact-{{ $contact->id }}">
                                <label class="form-check-label" for="contact-{{ $contact->id }}">
                                    {{ $contact->name }} 
                                    @if($contact->email)
                                        <span style="color: var(--text-secondary); font-size: 13px;">({{ $contact->email }})</span>
                                    @endif
                                </label>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="bi bi-person-x"></i>
                                <p class="text-muted">No contacts currently assigned to you.</p>
                            </div>
                        @endforelse
                    </div>
                    @error('asset_ids') 
                        <div class="text-danger">You must select at least one asset.</div> 
                    @enderror
                </div>

                {{-- Leads List --}}
                <div class="col-lg-6">
                    <div class="assets-list-card">
                        <h6>
                            <div class="form-check" style="background: var(--bg-card); border: 1px solid var(--border); margin-bottom: 12px;">
    <input class="form-check-input" 
           type="checkbox" 
           id="selectAllLeads"
           style="width: 18px; height: 18px;">
    <label class="form-check-label" for="selectAllLeads" style="font-weight: 600; color: var(--primary);">
        <i class="bi bi-check-all me-1"></i>Select All Leads
    </label>
</div>
                            <span><i class="bi bi-people me-2"></i>Your Leads</span>
                            <span class="asset-count">{{ $leaderLeads->count() }}</span>
                        </h6>
                        @forelse($leaderLeads as $lead)
                            <div class="form-check">
                                <input class="form-check-input asset-checkbox" 
                                       type="checkbox" 
                                       name="asset_ids[]" 
                                       value="{{ $lead->id }}" 
                                       data-type="lead" 
                                       id="lead-{{ $lead->id }}">
                                <label class="form-check-label" for="lead-{{ $lead->id }}">
                                    {{ $lead->name }}
                                    @if($lead->phone)
                                        <span style="color: var(--text-secondary); font-size: 13px;">({{ $lead->phone }})</span>
                                    @endif
                                </label>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="bi bi-person-x"></i>
                                <p class="text-muted">No leads currently assigned to you.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Selection Info --}}
            <div class="selection-info" id="selectionInfo">
                <p>
                    <i class="bi bi-info-circle me-2"></i>
                    <span id="selectionText">No assets selected</span>
                    <span class="badge" id="selectionBadge">0</span>
                </p>
            </div>
        </div>

        {{-- Assignment Card --}}
        <div class="divide-card">
            <h5 class="card-title">
                <i class="bi bi-person-check"></i>
                Step 2: Assign to Team Member
            </h5>

            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label for="new_user_id" class="form-label">
                        Select Team Member <span class="text-danger">*</span>
                    </label>
                    <select name="new_user_id" id="new_user_id" class="form-select" required>
                        <option value="">-- Choose a team member --</option>
                        @foreach($teamMembers as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                    @error('new_user_id') 
                        <div class="text-danger">{{ $message }}</div> 
                    @enderror
                </div>
                
                <div class="col-md-4">
                    <button type="submit" class="btn-primary-custom w-100" id="assignButton" disabled>
                        <i class="bi bi-arrow-right-circle"></i>
                        Assign (<span id="selectedCount">0</span>) Assets
                    </button>
                </div>
            </div>

            <input type="hidden" name="asset_type" id="assetTypeHidden" required>
            @error('asset_type') 
                <div class="text-danger">{{ $message }}</div> 
            @enderror
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.asset-checkbox');
        const assignButton = document.getElementById('assignButton');
        const selectedCountSpan = document.getElementById('selectedCount');
        const assetTypeHidden = document.getElementById('assetTypeHidden');
        const selectionInfo = document.getElementById('selectionInfo');
        const selectionText = document.getElementById('selectionText');
        const selectionBadge = document.getElementById('selectionBadge');
        let selectedType = null;

        function updateAssignmentForm() {
            let selectedCount = 0;
            let currentSelectedType = null;
            let contactCount = 0;
            let leadCount = 0;

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    selectedCount++;
                    if (!currentSelectedType) {
                        currentSelectedType = cb.dataset.type;
                    }
                    if (cb.dataset.type === 'contact') {
                        contactCount++;
                    } else {
                        leadCount++;
                    }
                }
            });

            // Update the UI count
            selectedCountSpan.textContent = selectedCount;
            selectionBadge.textContent = selectedCount;
            
            // Update selection info text
            if (selectedCount === 0) {
                selectionInfo.classList.remove('active');
                selectionText.textContent = 'No assets selected';
            } else {
                selectionInfo.classList.add('active');
                if (contactCount > 0 && leadCount > 0) {
                    selectionText.textContent = `Mixed selection: ${contactCount} contact(s) and ${leadCount} lead(s)`;
                } else if (contactCount > 0) {
                    selectionText.textContent = `${contactCount} contact(s) selected`;
                } else {
                    selectionText.textContent = `${leadCount} lead(s) selected`;
                }
            }
            
            // Logic for disabling/enforcing single type selection
            if (selectedCount > 0) {
                // Check if all selected items are of the same type
                const allSameType = Array.from(checkboxes)
                    .filter(cb => cb.checked)
                    .every(cb => cb.dataset.type === currentSelectedType);

                if (allSameType) {
                    assignButton.disabled = false;
                    assetTypeHidden.value = currentSelectedType;
                } else {
                    assignButton.disabled = true;
                    assetTypeHidden.value = '';
                    
                    // Show alert only when trying to mix types
                    if (contactCount > 0 && leadCount > 0) {
                        showMixedTypeAlert();
                    }
                }
            } else {
                assignButton.disabled = true;
                assetTypeHidden.value = '';
            }

            // Update disabled state for checkboxes of the non-selected type
            checkboxes.forEach(cb => {
                if (selectedCount > 0 && cb.dataset.type !== currentSelectedType && !cb.checked) {
                    cb.disabled = true;
                    cb.closest('.form-check').style.opacity = '0.5';
                } else {
                    cb.disabled = false;
                    cb.closest('.form-check').style.opacity = '1';
                }
            });
        }

        let alertShown = false;
        function showMixedTypeAlert() {
            if (!alertShown) {
                alertShown = true;
                setTimeout(() => {
                    alert('You can only assign Leads OR Contacts at once. Please select only one type.');
                    alertShown = false;
                }, 100);
            }
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateAssignmentForm);
        });

        // Run once on load
        updateAssignmentForm();
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.asset-checkbox');
        const assignButton = document.getElementById('assignButton');
        const selectedCountSpan = document.getElementById('selectedCount');
        const assetTypeHidden = document.getElementById('assetTypeHidden');
        const selectionInfo = document.getElementById('selectionInfo');
        const selectionText = document.getElementById('selectionText');
        const selectionBadge = document.getElementById('selectionBadge');
        const selectAllContacts = document.getElementById('selectAllContacts');
        const selectAllLeads = document.getElementById('selectAllLeads');
        let selectedType = null;

        function updateAssignmentForm() {
            let selectedCount = 0;
            let currentSelectedType = null;
            let contactCount = 0;
            let leadCount = 0;

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    selectedCount++;
                    if (!currentSelectedType) {
                        currentSelectedType = cb.dataset.type;
                    }
                    if (cb.dataset.type === 'contact') {
                        contactCount++;
                    } else {
                        leadCount++;
                    }
                }
            });

            // Update the UI count
            selectedCountSpan.textContent = selectedCount;
            selectionBadge.textContent = selectedCount;
            
            // Update selection info text
            if (selectedCount === 0) {
                selectionInfo.classList.remove('active');
                selectionText.textContent = 'No assets selected';
            } else {
                selectionInfo.classList.add('active');
                if (contactCount > 0 && leadCount > 0) {
                    selectionText.textContent = `Mixed selection: ${contactCount} contact(s) and ${leadCount} lead(s)`;
                } else if (contactCount > 0) {
                    selectionText.textContent = `${contactCount} contact(s) selected`;
                } else {
                    selectionText.textContent = `${leadCount} lead(s) selected`;
                }
            }
            
            // Logic for disabling/enforcing single type selection
            if (selectedCount > 0) {
                // Check if all selected items are of the same type
                const allSameType = Array.from(checkboxes)
                    .filter(cb => cb.checked)
                    .every(cb => cb.dataset.type === currentSelectedType);

                if (allSameType) {
                    assignButton.disabled = false;
                    assetTypeHidden.value = currentSelectedType;
                } else {
                    assignButton.disabled = true;
                    assetTypeHidden.value = '';
                    
                    // Show alert only when trying to mix types
                    if (contactCount > 0 && leadCount > 0) {
                        showMixedTypeAlert();
                    }
                }
            } else {
                assignButton.disabled = true;
                assetTypeHidden.value = '';
            }

            // Update disabled state for checkboxes of the non-selected type
            checkboxes.forEach(cb => {
                if (selectedCount > 0 && cb.dataset.type !== currentSelectedType && !cb.checked) {
                    cb.disabled = true;
                    cb.closest('.form-check').style.opacity = '0.5';
                } else {
                    cb.disabled = false;
                    cb.closest('.form-check').style.opacity = '1';
                }
            });

            // Update select-all checkbox states
            updateSelectAllCheckboxes();
        }

        function updateSelectAllCheckboxes() {
            // Update "Select All Contacts" checkbox
            if (selectAllContacts) {
                const contactCheckboxes = Array.from(checkboxes).filter(cb => cb.dataset.type === 'contact' && !cb.disabled);
                const checkedContacts = contactCheckboxes.filter(cb => cb.checked);
                
                if (contactCheckboxes.length === 0) {
                    selectAllContacts.checked = false;
                    selectAllContacts.indeterminate = false;
                } else if (checkedContacts.length === 0) {
                    selectAllContacts.checked = false;
                    selectAllContacts.indeterminate = false;
                } else if (checkedContacts.length === contactCheckboxes.length) {
                    selectAllContacts.checked = true;
                    selectAllContacts.indeterminate = false;
                } else {
                    selectAllContacts.checked = false;
                    selectAllContacts.indeterminate = true;
                }
            }

            // Update "Select All Leads" checkbox
            if (selectAllLeads) {
                const leadCheckboxes = Array.from(checkboxes).filter(cb => cb.dataset.type === 'lead' && !cb.disabled);
                const checkedLeads = leadCheckboxes.filter(cb => cb.checked);
                
                if (leadCheckboxes.length === 0) {
                    selectAllLeads.checked = false;
                    selectAllLeads.indeterminate = false;
                } else if (checkedLeads.length === 0) {
                    selectAllLeads.checked = false;
                    selectAllLeads.indeterminate = false;
                } else if (checkedLeads.length === leadCheckboxes.length) {
                    selectAllLeads.checked = true;
                    selectAllLeads.indeterminate = false;
                } else {
                    selectAllLeads.checked = false;
                    selectAllLeads.indeterminate = true;
                }
            }
        }

        let alertShown = false;
        function showMixedTypeAlert() {
            if (!alertShown) {
                alertShown = true;
                setTimeout(() => {
                    alert('You can only assign Leads OR Contacts at once. Please select only one type.');
                    alertShown = false;
                }, 100);
            }
        }

        // Add change event listener to all asset checkboxes
        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateAssignmentForm);
        });

        // Select All Contacts functionality
        if (selectAllContacts) {
            selectAllContacts.addEventListener('change', function() {
                const contactCheckboxes = Array.from(checkboxes).filter(cb => cb.dataset.type === 'contact');
                contactCheckboxes.forEach(cb => {
                    if (!cb.disabled) {
                        cb.checked = this.checked;
                    }
                });
                updateAssignmentForm();
            });
        }

        // Select All Leads functionality
        if (selectAllLeads) {
            selectAllLeads.addEventListener('change', function() {
                const leadCheckboxes = Array.from(checkboxes).filter(cb => cb.dataset.type === 'lead');
                leadCheckboxes.forEach(cb => {
                    if (!cb.disabled) {
                        cb.checked = this.checked;
                    }
                });
                updateAssignmentForm();
            });
        }

        // Run once on load
        updateAssignmentForm();
    });
</script>

@endsection