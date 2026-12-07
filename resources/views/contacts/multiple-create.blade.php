@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Multiple Contacts</h2>
    <form method="POST" action="{{ route('contacts.multiple.store') }}">
        @csrf
        <div id="contacts-wrapper">
            <div class="contact-row mb-3 border p-3 rounded">
                <input type="text" name="contacts[0][name]" placeholder="Name" required class="form-control mb-2">
                <input type="email" name="contacts[0][email]" placeholder="Email" class="form-control mb-2">
                <input type="text" name="contacts[0][phone]" placeholder="Phone" class="form-control mb-2">
                <input type="text" name="contacts[0][organization_name]" placeholder="Organization" class="form-control mb-2">
                <input type="date" name="contacts[0][creation_date]" class="form-control mb-2">
                <input type="text" name="contacts[0][location]" placeholder="Location" class="form-control mb-2">
                <input type="text" name="contacts[0][contact_person]" placeholder="Contact Person" class="form-control mb-2">
                <input type="date" name="contacts[0][quotation_date]" class="form-control mb-2">
                <input type="text" name="contacts[0][source]" placeholder="Source" class="form-control mb-2">
                <input type="text" name="contacts[0][sales_agent]" placeholder="Sales Agent" class="form-control mb-2">
                <textarea name="contacts[0][notes]" placeholder="Notes" class="form-control"></textarea>
            </div>
        </div>

        <button type="button" id="addRow" class="btn btn-secondary mb-3">+ Add Another Contact</button>
        <button type="submit" class="btn btn-primary">Save All</button>
    </form>
</div>

<script>
    let index = 1;
    document.getElementById('addRow').addEventListener('click', () => {
        const wrapper = document.getElementById('contacts-wrapper');
        const newRow = wrapper.firstElementChild.cloneNode(true);

        newRow.querySelectorAll('input, textarea').forEach(el => {
            el.name = el.name.replace(/\d+/, index);
            el.value = '';
        });

        wrapper.appendChild(newRow);
        index++;
    });
</script>
@endsection

    