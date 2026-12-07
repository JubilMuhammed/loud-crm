@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h4 class="mb-3">Add Multiple Contacts</h4>

    <form action="{{ route('contacts.multiple.store') }}" method="POST">
        @csrf

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Phone Number</th>
                    <th>Location</th>
                    <th>Source</th>
                    <th>Sales Agent</th>
                </tr>
            </thead>
            <tbody id="contact-rows">
                @for ($i = 0; $i < 5; $i++)
                    <tr>
                        <td><input type="text" name="contacts[{{ $i }}][name]" class="form-control"></td>
                        <td><input type="email" name="contacts[{{ $i }}][email]" class="form-control"></td>
                        <td><input type="text" name="contacts[{{ $i }}][phone]" class="form-control"></td>
                        <td><input type="text" name="contacts[{{ $i }}][location]" class="form-control"></td>
                        <td><input type="text" name="contacts[{{ $i }}][source]" class="form-control"></td>
                        <td><input type="text" name="contacts[{{ $i }}][sales_agent]" class="form-control"></td>
                    </tr>
                @endfor
            </tbody>
        </table>

        <button type="button" id="addRow" class="btn btn-secondary mb-3">➕ Add Row</button>
        <br>
        <button type="submit" class="btn btn-primary">Save Contacts</button>
    </form>
</div>

<script>
document.getElementById('addRow').addEventListener('click', function () {
    const tableBody = document.getElementById('contact-rows');
    const rowCount = tableBody.rows.length;
    const newRow = `
        <tr>
            <td><input type="text" name="contacts[${rowCount}][name]" class="form-control"></td>
            <td><input type="email" name="contacts[${rowCount}][email]" class="form-control"></td>
            <td><input type="text" name="contacts[${rowCount}][phone]" class="form-control"></td>
            <td><input type="text" name="contacts[${rowCount}][location]" class="form-control"></td>
            <td><input type="text" name="contacts[${rowCount}][source]" class="form-control"></td>
            <td><input type="text" name="contacts[${rowCount}][sales_agent]" class="form-control"></td>
        </tr>
    `;
    tableBody.insertAdjacentHTML('beforeend', newRow);
});
</script>
@endsection
