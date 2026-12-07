@extends('dashboard.admin') {{-- your admin layout --}}

@section('content')
<div class="container">
    <h2 class="mb-4">Manage Lead Access</h2>

    @foreach($fetchedLeads as $lead)
        <div class="card mb-3">
            <div class="card-header">
                <strong>{{ $lead->name }}</strong> ({{ $lead->email ?? 'No Email' }})
            </div>
            <div class="card-body">
                <form action="{{ route('admin.leads.updateAccess', $lead->id) }}" method="POST">
                    @csrf
                    <label>Allow these users to view this lead:</label>
                    <select name="user_ids[]" class="form-select" multiple>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                @if(in_array($user->id, $lead->allowed_users ?? [])) selected @endif>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-success mt-2">Update Access</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
