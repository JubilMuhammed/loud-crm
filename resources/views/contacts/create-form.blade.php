{{-- contacts/create-form.blade.php --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white fw-semibold">
        Add New Contact
    </div>
    <div class="card-body">
        <form action="{{ route('contacts.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="john@example.com">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" inputmode="numeric"   onkeydown="return isNumberKey(event)" class="form-control" placeholder="9876543210">
                </div>
            </div>
            <div class="mt-4 text-end">
                <button type="submit" class="btn btn-success px-4">➕ Add Contact</button>
            </div>
        </form>
    </div>
</div>
