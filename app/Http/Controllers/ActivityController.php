<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        // Only show unread notifications - when marked as read, they disappear
        $notifications = auth()->user()->unreadNotifications()->latest()->paginate(10);

        return view('dashboard.activities', compact('notifications'));
    }
}
