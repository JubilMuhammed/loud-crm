<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with('sender')->latest()->get();
        $users = User::all();
        return view('chat.index', compact('messages', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'receiver_id' => 'nullable|exists:users,id'
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message
        ]);

        return redirect()->back();
    }
  public function markAllAsRead()
{
    Message::where('receiver_id', auth()->id())
           ->whereNull('read_at')
           ->update(['read_at' => now()]);

    return response()->json(['success' => true]);
}


}
