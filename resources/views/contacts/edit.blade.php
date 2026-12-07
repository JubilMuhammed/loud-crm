@extends('layouts.app')

@section('content')

{{-- Custom Styles --}}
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

    /* Dark Mode Styles */
    body.dark-mode {
        --bg-main: #0f172a;
        --bg-card: #1e293b;
        --text-primary: #f1f5f9;
        --text-secondary: #94a3b8;
        --border: #334155;
    }

    .contacts-container {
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
    
    .form-card {
        background: var(--bg-card);
        border-radius: var(--radius);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        padding: 32px;
    }

    .form-control, .form-select {
        height: 48px;
        border-radius: 8px;
        border: 1px solid var(--border);
        color: var(--text-primary);
        padding: 12px;
        transition: var(--transition);
        background: var(--bg-card);
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.1);
        outline: none;
    }

    textarea.form-control {
        height: auto;
        min-height: 100px;
        padding: 12px;
    }
    
    label {
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 4px;
        display: block;
        font-size: 14px;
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
        background: var(--bg-main);
        border: 1px solid var(--border);
        color: var(--text-primary);
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-secondary-custom:hover {
        background: var(--border);
        transform: translateY(-2px);
    }

    h4 {
        color: var(--text-primary);
    }

    @media (max-width: 768px) {
        .contacts-container {
            padding: 20px 16px;
        }

        .form-card {
            padding: 16px;
            box-shadow: none;
        }
        
        .page-header {
            margin-bottom: 24px;
        }

        .text-end .btn {
            width: 100%;
            margin-bottom: 8px;
        }
    }
</style>

<div class="contacts-container">
    {{-- Page Header --}}
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('contacts.page') }}">Contacts</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
        <h2><i class="bi bi-pencil me-2"></i>Edit Contact: {{ $contact->name }}</h2>
    </div>

    <form method="POST" action="{{ route('contacts.update', $contact) }}" class="form-card" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row g-3">
            {{-- Basic Information --}}
            <div class="col-md-12">
                <div class="mb-3">
                    <label>Company Name <span class="text-danger">*</span></label>
                    <input name="name" class="form-control" value="{{ old('name', $contact->name) }}" required>
                </div>
            </div>
            
            {{-- Contact Info Section --}}
            <hr class="my-3">
            <h4 class="mb-3 fw-bold">Contact Information</h4>
            
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $contact->email) }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Phone</label>
                    <input name="phone" inputmode="numeric" onkeydown="return isNumberKey(event)" class="form-control" value="{{ old('phone', $contact->phone) }}">
                </div>
            </div>
            
            {{-- Alternative Phone --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Alternative Phone</label>
                    <input name="alt_phone" 
                           class="form-control" 
                           value="{{ old('alt_phone', $contact->alt_phone) }}"
                           placeholder="Enter alternative phone number"
                           onkeydown="return isNumberKey(event)"
                           inputmode="numeric">
                </div>
            </div>

            {{-- Image Upload --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Upload New Image</label>
                    <input type="file" 
                           name="image" 
                           class="form-control" 
                           accept="image/*">
                    <small class="text-muted">Max size: 2MB (JPEG, PNG, JPG, GIF)</small>
                    
                    @if($contact->image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $contact->image) }}" 
                                 alt="Current image" 
                                 class="rounded"
                                 style="max-width: 150px; max-height: 150px; object-fit: cover; border: 3px solid var(--border);">
                            <p class="text-muted small mt-1">Current image</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Location & Business Details --}}
            <hr class="my-3">
            <h4 class="mb-3 fw-bold">Location & Business Details</h4>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Location (District)</label>
                    <select name="location" class="form-select">
                        <option value="">Select District</option>
                        <option value="Kozhikode" {{ old('location', $contact->location) == 'Kozhikode' ? 'selected' : '' }}>Kozhikode</option>
                        <option value="Alappuzha" {{ old('location', $contact->location) == 'Alappuzha' ? 'selected' : '' }}>Alappuzha</option>
                        <option value="Ernakulam" {{ old('location', $contact->location) == 'Ernakulam' ? 'selected' : '' }}>Ernakulam</option>
                        <option value="Idukki" {{ old('location', $contact->location) == 'Idukki' ? 'selected' : '' }}>Idukki</option>
                        <option value="Kannur" {{ old('location', $contact->location) == 'Kannur' ? 'selected' : '' }}>Kannur</option>
                        <option value="Kasaragod" {{ old('location', $contact->location) == 'Kasaragod' ? 'selected' : '' }}>Kasaragod</option>
                        <option value="Kollam" {{ old('location', $contact->location) == 'Kollam' ? 'selected' : '' }}>Kollam</option>
                        <option value="Kottayam" {{ old('location', $contact->location) == 'Kottayam' ? 'selected' : '' }}>Kottayam</option>
                        <option value="Malappuram" {{ old('location', $contact->location) == 'Malappuram' ? 'selected' : '' }}>Malappuram</option>
                        <option value="Palakkad" {{ old('location', $contact->location) == 'Palakkad' ? 'selected' : '' }}>Palakkad</option>
                        <option value="Pathanamthitta" {{ old('location', $contact->location) == 'Pathanamthitta' ? 'selected' : '' }}>Pathanamthitta</option>
                        <option value="Thiruvananthapuram" {{ old('location', $contact->location) == 'Thiruvananthapuram' ? 'selected' : '' }}>Thiruvananthapuram</option>
                        <option value="Thrissur" {{ old('location', $contact->location) == 'Thrissur' ? 'selected' : '' }}>Thrissur</option>
                        <option value="Wayanad" {{ old('location', $contact->location) == 'Wayanad' ? 'selected' : '' }}>Wayanad</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Organization Name</label>
                    <input type="text" name="organization_name" class="form-control" value="{{ old('organization_name', $contact->organization_name) }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Contact Person</label>
                    <input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $contact->contact_person) }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Source</label>
                    <input type="text" name="source" class="form-control" value="{{ old('source', $contact->source) }}">
                </div>
            </div>

            {{-- Dates Section --}}
            <hr class="my-3">
            <h4 class="mb-3 fw-bold">Important Dates</h4>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Creation Date</label>
                    <input type="date" name="creation_date" class="form-control" value="{{ old('creation_date', $contact->creation_date ? \Carbon\Carbon::parse($contact->creation_date)->format('Y-m-d') : '') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Quotation Date</label>
                    <input type="date" name="quotation_date" class="form-control" value="{{ old('quotation_date', $contact->quotation_date ? \Carbon\Carbon::parse($contact->quotation_date)->format('Y-m-d') : '') }}">
                </div>
            </div>

            {{-- Status Update Section --}}
            <hr class="my-3">
            <h4 class="mb-3 fw-bold">Status Management</h4>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Update Status</label>
                    <select name="status" class="form-select">
                        @php
                            $currentStatus = $contact->latestFollowUp ? $contact->latestFollowUp->status : 'New';
                        @endphp
                        <option value="">-- Keep Current ({{ $currentStatus }}) --</option>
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
                    <small class="text-muted">Leave as "Keep Current" to not change status. Changing this will create a new follow-up entry automatically.</small>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Sales Agent</label>
                    <input type="text" name="sales_agent" class="form-control" value="{{ old('sales_agent', $contact->sales_agent) }}" readonly style="background-color: var(--bg-main); cursor: not-allowed;">
                    <small class="text-muted">Sales agent cannot be changed</small>
                </div>
            </div>

            {{-- Notes Section --}}
            <hr class="my-3">
            <h4 class="mb-3 fw-bold">Additional Notes</h4>

            <div class="col-md-12">
                <div class="mb-3">
                    <label>Notes / Remarks</label>
                    <textarea name="notes" class="form-control">{{ old('notes', $contact->notes) }}</textarea>
                </div>
            </div>
            
            {{-- Dynamic Extra Data Fields --}}
            @if($contact->extra_data)
            <hr class="my-4">
            <h4 class="mb-3 fw-bold">Additional Details</h4>
            @foreach($contact->extra_data as $key => $value)
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>{{ ucwords(str_replace(['_', '-'], ' ', $key)) }}</label>
                        <input type="text" name="extra_data[{{ $key }}]" class="form-control" value="{{ old('extra_data.' . $key, $value) }}">
                    </div>
                </div>
            @endforeach
            @endif

        </div>

        {{-- Action Buttons --}}
        <div class="text-end pt-3">
            <a href="{{ route('contacts.page') }}" class="btn btn-secondary-custom me-2">
                <i class="bi bi-x-circle me-1"></i> Cancel
            </a>
            <button class="btn btn-primary-custom" type="submit">
                <i class="bi bi-save me-1"></i> Update Contact
            </button>
        </div>
    </form>
</div>

<script>
// Number key validation helper
function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    // Allow: backspace, delete, tab, escape, enter, arrows, home, end
    if (charCode == 8 || charCode == 46 || charCode == 9 || charCode == 27 || charCode == 13 ||
        (charCode >= 35 && charCode <= 40)) {
        return true;
    }
    // Allow: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
    if ((evt.ctrlKey || evt.metaKey) && (charCode == 65 || charCode == 67 || charCode == 86 || charCode == 88)) {
        return true;
    }
    // Ensure that it is a number and stop the keypress
    if ((charCode < 48 || charCode > 57) && (charCode < 96 || charCode > 105)) {
        evt.preventDefault();
        return false;
    }
    return true;
}
</script>

@endsection


