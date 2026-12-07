<x-app-layout>
    <div class="container py-4">
        <div class="d-flex justify-content-between mb-3">
            <h2>All Contacts</h2>
            <a href="{{ route('contacts.create') }}" class="btn btn-primary">+ Add Contact</a>
        </div>
<form method="GET" class="mb-4">
    <div class="row">
        <div class="col-md-10">
            <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone" value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-primary w-100">Search</button>
        </div>
    </div>
</form>

        @foreach ($contacts as $contact)
        <th>Latest Follow-Up</th>
<td>
    @if($contact->latestFollowUp)
        <strong>{{ $contact->latestFollowUp->status }}</strong><br>
        <small>{{ $contact->latestFollowUp->follow_up_date }}</small>
    @else
        <span class="text-muted">No Follow-Up</span>
    @endif
</td>

            <div class="card mb-3">
                <div class="card-body">
                    <h5>{{ $contact->name }}</h5>
                    <p>Email: {{ $contact->email ?? 'N/A' }} | Phone: {{ $contact->phone ?? 'N/A' }}</p>
                    <p>Notes: {{ $contact->notes }}</p>

                    @if(auth()->user()->role === 2)
                        <form method="POST" action="{{ route('contacts.destroy', $contact) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('contacts.followup', $contact) }}" class="mt-3">
                        @csrf
                        <div class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label>Follow-Up Date</label>
                                <input type="date" name="follow_up_date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label>Remarks</label>
                                <input type="text" name="remarks" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-sm btn-outline-success">Add Follow-Up</button>
                            </div>
                        </div>
                    </form>

                    <ul class="mt-3">
                        
                        @foreach ($contact->followUps as $f)
                            <li>{{ $f->follow_up_date }} - {{ $f->remarks }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
    @if(auth()->id() === $contact->user_id || auth()->user()->role === 2)
    <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-sm btn-secondary">Edit</a>
@endif
@if(auth()->user()->role === 2)
    <form method="POST" action="{{ route('contacts.destroy', $contact) }}" class="d-inline">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-danger">Delete</button>
    </form>
@endif

</x-app-layout>
