<x-app-layout>
    <div class="container py-4">
        <h2>Add New Contact</h2>
        <form method="POST" action="{{ route('contacts.store') }}">
            @csrf
            <div class="mb-3">
                <label>Name</label>
                <input name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input name="email" class="form-control">
            </div>
            <div class="mb-3">
                <label>Phone</label>
                <input name="phone" class="form-control"inputmode="numeric"  pattern="[0-9]*" maxlength="15">
            </div>
            <div class="mb-3">
                <label>Notes</label>
                <textarea name="notes" class="form-control"></textarea>
            </div>
            <button class="btn btn-primary">Save Contact</button>
        </form>
    </div>
</x-app-layout>
