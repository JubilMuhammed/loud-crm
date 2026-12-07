<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function showCategory(Request $request)
{
    $userId = auth()->id();

    // Detect category from route
    $routeName = $request->route()->getName();
    $category = match($routeName) {
        'dashboard.hot'  => 'Hot',
        'dashboard.warm' => 'Warm',
        'dashboard.cold' => 'Cold',
        default          => null,
    };

    if (!$category) {
        abort(404);
    }

    // Fetch categorized Contacts
    $contacts = Contact::where('user_id', $userId)
        ->whereHas('latestFollowUp', function ($q) use ($category) {
            $q->where('status', $category);
        })
        ->with('latestFollowUp')
        ->latest()
        ->paginate(10);

    // Fetch categorized Leads
    $leads = Lead::whereHas('latestFollowUp', function ($q) use ($category) {
            $q->where('status', $category);
        })
        ->with('latestFollowUp')
        ->latest()
        ->paginate(10);

    return view('dashboard.category', compact('category', 'contacts', 'leads'));
}
}
