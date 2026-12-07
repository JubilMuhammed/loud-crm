<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FollowUp;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Notifications\FollowUpAdded;
use Illuminate\Support\Facades\Notification; // Ensure this is imported

class FollowUpController extends Controller
{
    /**
     * Store a new follow-up for a contact.
     */
   public function store(Request $request)
{
   $request->validate([
       // Removed 'lead_id' validation as this is ContactFollowUpController, 
       // but keeping it if it was intended to handle both, though typically split.
       // Replaced with 'contact_id' check if the hidden input exists.
       'contact_id' => 'required|exists:contacts,id', // Assuming contact_id is passed in the form

       'follow_up_date' => 'required|date',
       // ⭐ FIXED TYPO: Changed 'Quotation Send' to 'Quotation Sent' ⭐
       'status' => 'required|in:New,Attended,Call Later,Not Interested,Wrong Number,Customer,Ex Customer,Cold,Warm,Hot',
       'follow_up_remarks' => 'nullable|string', // Retaining original validation checks
       'remarks' => 'nullable|string',
   ]);

    $followUp = FollowUp::create([
        'contact_id' => $request->contact_id,
        'user_id' => Auth::id(),
        'follow_up_date' => $request->follow_up_date,
        // Using 'status' and 'remarks' from the request body
        'status' => $request->status,
        'remarks' => $request->remarks, 
    ]);

    // Notify all admins and superadmins
    $recipients = User::whereIn('role', [1, 2])
                     ->orWhere('id', Auth::id())
                     ->get();

    Notification::send($recipients, new FollowUpAdded($followUp));

    return redirect()->back()->with('success', 'Follow-up added successfully.');
}


    /**
     * Optional: Delete a follow-up (only if superadmin needs it)
     */
    public function destroy($id)
    {
        $followUp = FollowUp::findOrFail($id);
        $followUp->delete();

        return redirect()->back()->with('success', 'Follow-up deleted successfully!');
    }
    
 
}
