<form action="{{ route('followups.store') }}" method="POST">
    @csrf

    <input type="hidden" name="contact_id" value="{{ $contact->id }}">

    <div class="mb-3">
        <label for="follow_up_date">Follow-Up Date</label>
        <input type="date" name="follow_up_date" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="status">Status</label>
        <select name="status" class="form-control" required>
            <option value="Attended">Attended</option>
            <option value="Not Attended">Not Attended</option>
            <option value="Rescheduled">Rescheduled</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="remarks">Remarks</label>
        <textarea name="remarks" class="form-control" rows="3"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Add Follow-Up</button>
</form>
