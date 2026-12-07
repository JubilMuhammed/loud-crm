@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4>Chat Room</h4>

    <div class="card mb-3">
        <div class="card-body" style="max-height: 400px; overflow-y: auto;">
            @foreach($messages as $msg)
                <div class="mb-2">
                    <strong>{{ $msg->sender->name }}:</strong>
                    {{ $msg->message }}
                    <small class="text-muted d-block">{{ $msg->created_at->diffForHumans() }}</small>
                </div>
            @endforeach
        </div>
    </div>

    <form method="POST" action="{{ route('chat.send') }}">
        @csrf
        <div class="d-flex gap-2">
            <select name="receiver_id" class="form-select w-auto">
                <option value="">All</option>
                @foreach($users as $user)
                    @if($user->id !== auth()->id())
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endif
                @endforeach
            </select>
            <input type="text" name="message" class="form-control" placeholder="Type your message..." required>
            <button class="btn btn-primary">Send</button>
        </div>
    </form>
</div>
@endsection
