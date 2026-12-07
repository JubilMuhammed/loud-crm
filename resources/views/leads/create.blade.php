@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow p-4" style="border-radius: 16px; max-width: 600px; margin: auto;">
        <h4 class="mb-3">➕ Add New Lead</h4>
        <form method="POST" action="{{ route('leads.store') }}">
            @csrf

            {{-- Required Fields --}}
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" onkeydown="return isNumberKey(event)" class="form-control">
            </div>
{{-- ⭐ NEW: Alternative Phone ⭐ --}}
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
            {{-- ⭐ END NEW ⭐ --}}

            <div class="mb-3">
                <label>City</label>
                <input type="text" name="city" class="form-control">
            </div>

            <div class="mb-3">
                <label>Questions</label>
                <textarea name="questions" class="form-control" rows="2"></textarea>
            </div>

            <div class="mb-3">
                <label>Answers</label>
                <textarea name="answers" class="form-control" rows="2"></textarea>
            </div>

            {{-- Optional Fields --}}
            <hr>
            <h6 class="text-muted">Optional Information</h6>

            <div class="mb-3">
                <label>Creation Date</label>
                <input type="date" name="creation_date" class="form-control" value="{{ old('creation_date', date('Y-m-d')) }}">
            </div>

            <div class="mb-3">
                <label>Quotation Date</label>
                <input type="date" name="quotation_date" class="form-control">
            </div>

            <div class="mb-3">
                <label>Contact Person</label>
                <input type="text" name="contact_person" class="form-control">
            </div>

            <div class="mb-3">
                <label>Source</label>
                <input type="text" name="source" class="form-control">
            </div>

            <div class="mb-3">
                <label>Sales Agent</label>
                <input type="text" name="sales_agent" class="form-control">
            </div>

            <button type="submit" class="btn btn-success w-100">Save Lead</button>
        </form>
    </div>
</div>
@endsection
