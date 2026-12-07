<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\FollowUp;
use App\Models\LeadFollowUp;
use Illuminate\Http\Request;

class LeadViewController extends Controller
{
   public function index(Request $request)
{
    $query = Lead::with('latestFollowUp');

    // Apply search filter
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('city', 'like', "%{$search}%");
        });
    }

    $perPage = $request->get('per_page', 10);
    $leads = $query->latest()->paginate($perPage);

    // Get today's follow-ups for contacts
    $todayContactFollowUps = FollowUp::whereDate('follow_up_date', today())
        ->with('contact')
        ->latest()
        ->get();

    // Get today's follow-ups for leads
    $todayLeadFollowUps = LeadFollowUp::whereDate('follow_up_date', today())
        ->with('lead')
        ->latest()
        ->get();

    // Combine both follow-ups
    $todayFollowUps = $todayContactFollowUps->merge($todayLeadFollowUps);

    return view('leads.index', compact('leads', 'todayFollowUps'));
}
}