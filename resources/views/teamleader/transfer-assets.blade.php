@extends('layouts.app')

@section('content')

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

    .transfer-container {
        padding: 32px;
        background: var(--bg-main);
        min-height: 100vh;
    }

    .page-header h2 {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }

    .page-description {
        color: var(--text-secondary);
        font-size: 14px;
    }

    .transfer-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        padding: 24px;
        border: 1px solid var(--border);
        margin-bottom: 24px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .asset-item {
        background: var(--bg-main);
        border: 2px solid var(--border);
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: var(--transition);
        cursor: pointer;
    }

    .asset-item:hover {
        border-color: var(--primary);
        background: rgba(174, 199, 54, 0.05);
    }

    .asset-item.selected {
        border-color: var(--primary);
        background: rgba(174, 199, 54, 0.1);
    }

    .asset-checkbox {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .asset-info {
        flex: 1;
    }

    .asset-name {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 4px;
    }

    .asset-details {
        font-size: 13px;
        color: var(--text-secondary);
    }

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
        color: white;
    }

    .btn-secondary-custom {
        background: var(--secondary);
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

    .empty-state {
        text-align: center;
        padding: 40px;
        color: var(--text-secondary);
    }

    .selection-counter {
        background: var(--primary);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .user-select-box {
        background: var(--bg-card);
        border: 2px solid var(--border);
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 16px;
    }

    .form-select {
        height: 48px;
        border-radius: 10px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        color: var(--text-primary);
    }

    .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        outline: none;
    }

    @media (max-width: 768px) {
        .transfer-container {
            padding: 16px;
        }

        .page-header h2 {
            font-size: 22px;
        }

        .transfer-card {
            padding: 16px;
        }
    }
</style>

<div class="transfer-container">
    {{-- Page Header --}}
    <div class="page-header mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" style="color: var(--primary);">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Transfer Assets</li>
            </ol>
        </nav>
        <h2>Transfer Contacts & Leads</h2>
        <p class="page-description">Select contacts and/or leads to transfer to another user</p>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('assets.transfer.execute') }}" method="POST" id="transferForm">
        @csrf

        {{-- User Selection --}}
        <div class="transfer-card">
            <div class="section-title">
                <i class="bi bi-people"></i>
                Source & Destination Users
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium">From User (Source)</label>
                    <select name="source_user_id" id="sourceUser" class="form-select" required>
                        <option value="">Select source user...</option>
                        @foreach($availableUsers as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium">To User (Destination) <span class="text-danger">*</span></label>
                    <select name="destination_user_id" id="destinationUser" class="form-select" required>
                        <option value="">Select destination user...</option>
                        @foreach($availableUsers as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Contacts Section --}}
        <div class="transfer-card" id="contactsSection" style="display: none;">
            <div class="section-title">
                <i class="bi bi-person-lines-fill"></i>
                Contacts
                <span class="selection-counter ms-auto" id="contactCounter">0 selected</span>
            </div>

            <div class="mb-3">
                <input type="text" class="form-control" id="contactSearch" placeholder="Search contacts...">
            </div>

            <div class="mb-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAllContacts">
                    <i class="bi bi-check-square"></i> Select All
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllContacts">
                    <i class="bi bi-square"></i> Deselect All
                </button>
            </div>

            <div id="contactsList" style="max-height: 400px; overflow-y: auto;">
                <div class="empty-state">
                    <i class="bi bi-inbox" style="font-size: 48px; opacity: 0.3;"></i>
                    <p>Select a source user to load contacts</p>
                </div>
            </div>
        </div>

        {{-- Leads Section --}}
        <div class="transfer-card" id="leadsSection" style="display: none;">
            <div class="section-title">
                <i class="bi bi-lightning-charge"></i>
                Leads
                <span class="selection-counter ms-auto" id="leadCounter">0 selected</span>
            </div>

            <div class="mb-3">
                <input type="text" class="form-control" id="leadSearch" placeholder="Search leads...">
            </div>

            <div class="mb-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="selectAllLeads">
                    <i class="bi bi-check-square"></i> Select All
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllLeads">
                    <i class="bi bi-square"></i> Deselect All
                </button>
            </div>

            <div id="leadsList" style="max-height: 400px; overflow-y: auto;">
                <div class="empty-state">
                    <i class="bi bi-inbox" style="font-size: 48px; opacity: 0.3;"></i>
                    <p>Select a source user to load leads</p>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="d-flex gap-3 justify-content-end">
            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary-custom">
                <i class="bi bi-x-circle"></i> Cancel
            </a>
            <button type="submit" class="btn btn-primary-custom" id="transferBtn" disabled>
                <i class="bi bi-arrow-left-right"></i> Transfer Selected Assets
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sourceUserSelect = document.getElementById('sourceUser');
    const destinationUserSelect = document.getElementById('destinationUser');
    const contactsSection = document.getElementById('contactsSection');
    const leadsSection = document.getElementById('leadsSection');
    const contactsList = document.getElementById('contactsList');
    const leadsList = document.getElementById('leadsList');
    const transferBtn = document.getElementById('transferBtn');
    const contactCounter = document.getElementById('contactCounter');
    const leadCounter = document.getElementById('leadCounter');
    const contactSearch = document.getElementById('contactSearch');
    const leadSearch = document.getElementById('leadSearch');

    let allContacts = [];
    let allLeads = [];

    // Load assets when source user changes
    sourceUserSelect.addEventListener('change', function() {
        const userId = this.value;
        
        if (!userId) {
            contactsSection.style.display = 'none';
            leadsSection.style.display = 'none';
            return;
        }

        loadUserAssets(userId);
    });

    // Function to load user assets
    function loadUserAssets(userId) {
        fetch(`/api/user/${userId}/assets`)
            .then(response => response.json())
            .then(data => {
                allContacts = data.contacts || [];
                allLeads = data.leads || [];
                
                renderContacts(allContacts);
                renderLeads(allLeads);
                
                contactsSection.style.display = 'block';
                leadsSection.style.display = 'block';
            })
            .catch(error => {
                console.error('Error loading assets:', error);
                alert('Failed to load assets. Please try again.');
            });
    }

    // Check for pre-selected source user from URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const preSelectedSource = urlParams.get('source');
    
    if (preSelectedSource) {
        sourceUserSelect.value = preSelectedSource;
        loadUserAssets(preSelectedSource);
    }

    // Render contacts
    function renderContacts(contacts) {
        if (contacts.length === 0) {
            contactsList.innerHTML = '<div class="empty-state"><p>No contacts found</p></div>';
            return;
        }

        contactsList.innerHTML = contacts.map(contact => `
            <div class="asset-item" data-id="${contact.id}">
                <input type="checkbox" class="form-check-input asset-checkbox contact-checkbox" 
                       name="contact_ids[]" value="${contact.id}">
                <div class="asset-info">
                    <div class="asset-name">${contact.name}</div>
                    <div class="asset-details">
                        <i class="bi bi-envelope"></i> ${contact.email || 'N/A'} • 
                        <i class="bi bi-telephone"></i> ${contact.phone || 'N/A'}
                    </div>
                </div>
            </div>
        `).join('');

        attachContactListeners();
    }

    // Render leads
    function renderLeads(leads) {
        if (leads.length === 0) {
            leadsList.innerHTML = '<div class="empty-state"><p>No leads found</p></div>';
            return;
        }

        leadsList.innerHTML = leads.map(lead => `
            <div class="asset-item" data-id="${lead.id}">
                <input type="checkbox" class="form-check-input asset-checkbox lead-checkbox" 
                       name="lead_ids[]" value="${lead.id}">
                <div class="asset-info">
                    <div class="asset-name">${lead.name}</div>
                    <div class="asset-details">
                        <i class="bi bi-envelope"></i> ${lead.email || 'N/A'} • 
                        <i class="bi bi-telephone"></i> ${lead.phone || 'N/A'} • 
                        <i class="bi bi-geo-alt"></i> ${lead.city || 'N/A'}
                    </div>
                </div>
            </div>
        `).join('');

        attachLeadListeners();
    }

    // Attach contact event listeners
    function attachContactListeners() {
        document.querySelectorAll('.contact-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateCounters);
        });

        document.querySelectorAll('#contactsList .asset-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (e.target.classList.contains('asset-checkbox')) return;
                const checkbox = this.querySelector('.asset-checkbox');
                checkbox.checked = !checkbox.checked;
                updateCounters();
                this.classList.toggle('selected', checkbox.checked);
            });
        });
    }

    // Attach lead event listeners
    function attachLeadListeners() {
        document.querySelectorAll('.lead-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateCounters);
        });

        document.querySelectorAll('#leadsList .asset-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (e.target.classList.contains('asset-checkbox')) return;
                const checkbox = this.querySelector('.asset-checkbox');
                checkbox.checked = !checkbox.checked;
                updateCounters();
                this.classList.toggle('selected', checkbox.checked);
            });
        });
    }

    // Update counters and enable/disable transfer button
    function updateCounters() {
        const contactCount = document.querySelectorAll('.contact-checkbox:checked').length;
        const leadCount = document.querySelectorAll('.lead-checkbox:checked').length;
        
        contactCounter.textContent = `${contactCount} selected`;
        leadCounter.textContent = `${leadCount} selected`;
        
        const destinationSelected = destinationUserSelect.value !== '';
        const assetsSelected = contactCount > 0 || leadCount > 0;
        
        transferBtn.disabled = !(destinationSelected && assetsSelected);
        
        // Update visual selection
        document.querySelectorAll('#contactsList .asset-item').forEach(item => {
            const checkbox = item.querySelector('.contact-checkbox');
            item.classList.toggle('selected', checkbox.checked);
        });
        
        document.querySelectorAll('#leadsList .asset-item').forEach(item => {
            const checkbox = item.querySelector('.lead-checkbox');
            item.classList.toggle('selected', checkbox.checked);
        });
    }

    // Select/Deselect all buttons
    document.getElementById('selectAllContacts').addEventListener('click', function() {
        document.querySelectorAll('.contact-checkbox').forEach(cb => cb.checked = true);
        updateCounters();
    });

    document.getElementById('deselectAllContacts').addEventListener('click', function() {
        document.querySelectorAll('.contact-checkbox').forEach(cb => cb.checked = false);
        updateCounters();
    });

    document.getElementById('selectAllLeads').addEventListener('click', function() {
        document.querySelectorAll('.lead-checkbox').forEach(cb => cb.checked = true);
        updateCounters();
    });

    document.getElementById('deselectAllLeads').addEventListener('click', function() {
        document.querySelectorAll('.lead-checkbox').forEach(cb => cb.checked = false);
        updateCounters();
    });

    // Search functionality
    contactSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const filtered = allContacts.filter(contact => 
            contact.name.toLowerCase().includes(searchTerm) ||
            (contact.email && contact.email.toLowerCase().includes(searchTerm)) ||
            (contact.phone && contact.phone.includes(searchTerm))
        );
        renderContacts(filtered);
    });

    leadSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const filtered = allLeads.filter(lead => 
            lead.name.toLowerCase().includes(searchTerm) ||
            (lead.email && lead.email.toLowerCase().includes(searchTerm)) ||
            (lead.phone && lead.phone.includes(searchTerm)) ||
            (lead.city && lead.city.toLowerCase().includes(searchTerm))
        );
        renderLeads(filtered);
    });

    // Monitor destination user selection
    destinationUserSelect.addEventListener('change', updateCounters);

    // Form submission validation
    document.getElementById('transferForm').addEventListener('submit', function(e) {
        const contactCount = document.querySelectorAll('.contact-checkbox:checked').length;
        const leadCount = document.querySelectorAll('.lead-checkbox:checked').length;
        
        if (contactCount === 0 && leadCount === 0) {
            e.preventDefault();
            alert('Please select at least one contact or lead to transfer.');
            return false;
        }

        if (!destinationUserSelect.value) {
            e.preventDefault();
            alert('Please select a destination user.');
            return false;
        }

        if (sourceUserSelect.value === destinationUserSelect.value) {
            e.preventDefault();
            alert('Source and destination users cannot be the same.');
            return false;
        }

        return confirm(`Are you sure you want to transfer ${contactCount} contact(s) and ${leadCount} lead(s)?`);
    });
});
</script>

@endsection