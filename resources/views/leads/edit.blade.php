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
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('leads.index') }}">Leads</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
        <h2><i class="bi bi-pencil me-2"></i>Edit Lead: {{ $lead->name }}</h2>
    </div>

    <form method="POST" action="{{ route('leads.update', $lead) }}" class="form-card" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row g-3">
            {{-- Name (Full Width) --}}
            <div class="col-md-12">
                <div class="mb-3">
                    <label>Company Name <span class="text-danger">*</span></label>
                    <input name="name" class="form-control" value="{{ old('name', $lead->name) }}" required>
                </div>
            </div>
            
            {{-- Contact Info Section --}}
            <div class="col-md-12">
                <hr class="my-3">
                <h4 class="mb-3 fw-bold">Contact Information</h4>
            </div>

            {{-- Email --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Email</label>
                    <input name="email" class="form-control" value="{{ old('email', $lead->email) }}">
                </div>
            </div>

            {{-- Phone --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Phone</label>
                    <input name="phone" class="form-control" onkeydown="return isNumberKey(event)" inputmode="numeric" value="{{ old('phone', $lead->phone) }}">
                </div>
            </div>

            {{-- Alternative Phone --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Alternative Phone</label>
                    <input name="alt_phone" 
                           class="form-control" 
                           value="{{ old('alt_phone', $lead->alt_phone) }}"
                           placeholder="Optional alternative number"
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
                    
                    @if($lead->image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $lead->image) }}" 
                                 alt="Current image" 
                                 class="rounded"
                                 style="max-width: 150px; max-height: 150px; object-fit: cover;">
                            <p class="text-muted small mt-1">Current image</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- City --}}
            <div class="col-md-12">
                <div class="mb-3">
                    <label>City</label>
                    <select name="city" class="form-select">
                        <option value="">Select District</option>
                        <option value="Kozhikode" {{ old('city', $lead->city) == 'Kozhikode' ? 'selected' : '' }}>Kozhikode</option>
                        <option value="Alappuzha" {{ old('city', $lead->city) == 'Alappuzha' ? 'selected' : '' }}>Alappuzha</option>
                        <option value="Ernakulam" {{ old('city', $lead->city) == 'Ernakulam' ? 'selected' : '' }}>Ernakulam</option>
                        <option value="Idukki" {{ old('city', $lead->city) == 'Idukki' ? 'selected' : '' }}>Idukki</option>
                        <option value="Kannur" {{ old('city', $lead->city) == 'Kannur' ? 'selected' : '' }}>Kannur</option>
                        <option value="Kasaragod" {{ old('city', $lead->city) == 'Kasaragod' ? 'selected' : '' }}>Kasaragod</option>
                        <option value="Kollam" {{ old('city', $lead->city) == 'Kollam' ? 'selected' : '' }}>Kollam</option>
                        <option value="Kottayam" {{ old('city', $lead->city) == 'Kottayam' ? 'selected' : '' }}>Kottayam</option>
                        <option value="Malappuram" {{ old('city', $lead->city) == 'Malappuram' ? 'selected' : '' }}>Malappuram</option>
                        <option value="Palakkad" {{ old('city', $lead->city) == 'Palakkad' ? 'selected' : '' }}>Palakkad</option>
                        <option value="Pathanamthitta" {{ old('city', $lead->city) == 'Pathanamthitta' ? 'selected' : '' }}>Pathanamthitta</option>
                        <option value="Thiruvananthapuram" {{ old('city', $lead->city) == 'Thiruvananthapuram' ? 'selected' : '' }}>Thiruvananthapuram</option>
                        <option value="Thrissur" {{ old('city', $lead->city) == 'Thrissur' ? 'selected' : '' }}>Thrissur</option>
                        <option value="Wayanad" {{ old('city', $lead->city) == 'Wayanad' ? 'selected' : '' }}>Wayanad</option>
                    </select>
                </div>
            </div>
            
            {{-- Status & Metadata Section --}}
            <div class="col-md-12">
                <hr class="my-3">
                <h4 class="mb-3 fw-bold">Status & Metadata</h4>
            </div>

            {{-- Current Status Display & Update --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Update Status</label>
                    <select name="status" class="form-select" required>
                        @php
                            $currentStatus = $lead->latestFollowUp ? $lead->latestFollowUp->status : 'New';
                        @endphp
                        <option value="">-- Keep Current ({{ $currentStatus }}) --</option>
                        <option value="New" {{ old('status', $currentStatus) == 'New' ? 'selected' : '' }}>New</option>
                        <option value="Attended" {{ old('status', $currentStatus) == 'Attended' ? 'selected' : '' }}>Attended</option>
                        <option value="Call Later" {{ old('status', $currentStatus) == 'Call Later' ? 'selected' : '' }}>Call Later</option>
                        <option value="Not Interested" {{ old('status', $currentStatus) == 'Not Interested' ? 'selected' : '' }}>Not Interested</option>
                        <option value="Wrong Number" {{ old('status', $currentStatus) == 'Wrong Number' ? 'selected' : '' }}>Wrong Number</option>
                        <option value="Customer" {{ old('status', $currentStatus) == 'Customer' ? 'selected' : '' }}>Customer</option>
                        <option value="Ex Customer" {{ old('status', $currentStatus) == 'Ex Customer' ? 'selected' : '' }}>Ex Customer</option>
                        <option value="Cold" {{ old('status', $currentStatus) == 'Cold' ? 'selected' : '' }}>Cold</option>
                        <option value="Warm" {{ old('status', $currentStatus) == 'Warm' ? 'selected' : '' }}>Warm</option>
                        <option value="Hot" {{ old('status', $currentStatus) == 'Hot' ? 'selected' : '' }}>Hot</option>
                    </select>
                    <small class="text-muted">Leave as "Keep Current" to not change status</small>
                </div>
            </div>

            {{-- Creation Date --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Creation Date</label>
                    <input type="date" name="creation_date" class="form-control" value="{{ old('creation_date', $lead->creation_date ? $lead->creation_date->format('Y-m-d') : date('Y-m-d')) }}">
                </div>
            </div>

            {{-- Quotation Date --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Quotation Date</label>
                    <input type="date" name="quotation_date" class="form-control" value="{{ old('quotation_date', $lead->quotation_date) }}">
                </div>
            </div>

            {{-- Agent Info Section --}}
            <div class="col-md-12">
                <hr class="my-3">
                <h4 class="mb-3 fw-bold">Agent Info</h4>
            </div>

            {{-- Contact Person --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Contact Person</label>
                    <input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $lead->contact_person) }}">
                </div>
            </div>

            {{-- Source --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Source</label>
                    <input type="text" name="source" class="form-control" value="{{ old('source', $lead->source) }}">
                </div>
            </div>

            {{-- Sales Agent --}}
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Sales Agent</label>
                    <input type="text" name="sales_agent" class="form-control" value="{{ old('sales_agent', $lead->sales_agent) }}" readonly style="background-color: var(--bg-main); cursor: not-allowed;">
                </div>
            </div>

            {{-- Additional Information Section --}}
            <div class="col-md-12">
                <hr class="my-3">
                <h4 class="mb-3 fw-bold">Additional Information</h4>
            </div>
        </div>

        {{-- Questions (Full Width) --}}
        <div class="mb-3">
            <label>Questions / Notes</label>
            <textarea name="questions" class="form-control">{{ old('questions', $lead->questions) }}</textarea>
        </div>
        
        {{-- Answers (Full Width) --}}
        <div class="mb-3">
            <label>Answers / Remarks</label>
            <textarea name="answers" class="form-control">{{ old('answers', $lead->answers) }}</textarea>
        </div>
        
        {{-- Dynamically created fields for extra data --}}
        @if($lead->extra_data)
        <hr class="my-4">
        <h4 class="mb-3 fw-bold">Dynamic Additional Data</h4>
            <div class="row g-3">
                @foreach($lead->extra_data as $key => $value)
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label>{{ ucwords(str_replace(['_', '-'], ' ', $key)) }}</label>
                            <input type="text" name="extra_data[{{ $key }}]" class="form-control" value="{{ old('extra_data.' . $key, $value) }}">
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Action Buttons --}}
        <div class="text-end pt-3">
            <a href="{{ route('leads.index') }}" class="btn btn-secondary-custom me-2">
                <i class="bi bi-x-circle me-1"></i> Cancel
            </a>
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-save me-1"></i> Update Lead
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

