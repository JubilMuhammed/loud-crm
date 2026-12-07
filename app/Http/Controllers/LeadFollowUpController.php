<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadFollowUp;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Notifications\FollowUpAdded;
use Illuminate\Support\Facades\Notification;

class LeadFollowUpController extends Controller
{
  public function store(Request $request, Lead $lead)
{
    $validatedData = $request->validate([
        'follow_up_date' => 'required|date',
        'status' => 'required|in:New,Attended,Call Later,Not Interested,Wrong Number,Customer,Ex Customer,Cold,Warm,Hot',
        'remarks' => 'nullable|string'
    ]);

    // 1. Normalize and create follow-up for the lead
    $fuStatus = normalizeStatus($validatedData['status'], 'followup');
    $lead->followUps()->create([
        'follow_up_date' => $validatedData['follow_up_date'],
        'status' => $fuStatus,
        'remarks' => $validatedData['remarks'],
        'user_id' => auth()->id(),
    ]);

    // 2. Find the corresponding contact and sync
    $contact = Contact::where('lead_id', $lead->id)->first();
    if ($contact) {
        $contact->followUps()->create([
            'follow_up_date' => $validatedData['follow_up_date'],
            'status' => $fuStatus,
            'remarks' => $validatedData['remarks'],
            'user_id' => auth()->id(),
        ]);
    }
    
    return back()->with('success', 'Follow-up added successfully!');
}
}
