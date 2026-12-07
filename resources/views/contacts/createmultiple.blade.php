@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Import Contacts (CSV/Excel)</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ implode(', ', $errors->all()) }}</div>
    @endif

    <form action="{{ route('contacts.multiple.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Upload CSV/Excel File</label>
            <input type="file" name="file" class="form-control" required>
            <small class="text-muted">Accepted formats: .csv, .xlsx</small>
        </div>
        <button type="submit" class="btn btn-primary">Import Contacts</button>
    </form>

    <hr>

    <p><strong>Sample CSV header:</strong></p>
    <pre>name,email,phone,organization_name,notes,creation_date,location,contact_person,quotation_date,source,sales_agent</pre>
</div>
@endsection
