@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Assign Access: {{ $lead->name }}</h4>
        <a href="{{ route('leads.index') }}" class="btn btn-secondary btn-sm">← Back to Leads</a>
    </div>

    {{-- Success / Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Access Form --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="POST" action="{{ route('leads.assignAccess', $lead->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Select Users with Access</label>
                    <div class="row">
                        @foreach($users as $user)
                            <div class="col-md-4 col-sm-6">
                                <div class="form-check mb-2">
                                    <input 
                                        type="checkbox" 
                                        class="form-check-input" 
                                        name="users[]" 
                                        value="{{ $user->id }}"
                                        id="user_{{ $user->id }}"
                                        {{ $lead->allowedUsers->contains($user->id) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="user_{{ $user->id }}">
                                        {{ $user->name }} 
                                        <small class="text-muted">({{ $user->role == 1 ? 'Admin' : 'User' }})</small>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update Access</button>
            </form>
        </div>
    </div>
</div>
@endsection
