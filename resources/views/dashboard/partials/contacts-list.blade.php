<a href="{{ route('contacts.create') }}" class="btn btn-primary mb-3">+ Add Contact</a>

@foreach ($contacts as $contact)
    <div class="card mb-3">
        <div class="card-body">
            <h5><a href="{{ route('contacts.show', $contact) }}">{{ $contact->name }}</a></h5>
            <p>Email: {{ $contact->email ?? 'N/A' }} | Phone: {{ $contact->phone ?? 'N/A' }}</p>
            <p><strong>Status:</strong> {{ $contact->status ?? 'N/A' }}</p>
            <p><strong>Notes:</strong> {{ $contact->notes ?? 'N/A' }}</p>

            <form method="POST" action="{{ route('contacts.followup', $contact) }}">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label>Follow-Up Date</label>
                        <input type="date" name="follow_up_date" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label>Remarks</label>
                        <input type="text" name="remarks" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Pending">Pending</option>
                            <option value="Call Attended">Call Attended</option>
                            <option value="Not Attended">Not Attended</option>
                            <option value="Rescheduled">Rescheduled</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-sm btn-outline-success mt-4">Add</button>
                    </div>
                </div>
            </form>

            <ul class="mt-3">
                @foreach ($contact->followUps as $f)
                    <li>
                        <strong>{{ $f->follow_up_date }}</strong> - 
                        {{ $f->remarks ?? 'No Remarks' }} 
                        @if($f->status)
                            <em class="text-muted">(Status: {{ $f->status }})</em>
                        @endif
                    </li>
                @endforeach
            </ul>

            <div class="mt-3">
                @if(auth()->id() === $contact->user_id || auth()->user()->role === 2)
                    <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-sm btn-secondary">Edit</a>
                @endif
                @if(auth()->user()->role === 2)
                    <form method="POST" action="{{ route('contacts.destroy', $contact) }}" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endforeach
