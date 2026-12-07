<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadToContactController extends Controller
{
    public function convert(Request $request, Lead $lead)
    {
        DB::beginTransaction();

        try {
            // Create a new Contact from the Lead data
            $contact = Contact::create([
                'user_id' => $lead->created_by,
                'name' => $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
                'organization_name' => $lead->organization_name,
                'creation_date' => $lead->creation_date,
                'location' => $lead->city,
                'contact_person' => $lead->contact_person,
                'quotation_date' => $lead->quotation_date,
                'source' => $lead->source,
                'sales_agent' => $lead->sales_agent,
                'notes' => $lead->notes,
                'extra_data' => $lead->extra_data,
            ]);

            // Move the follow-up history from the lead to the new contact
            $lead->followUps()->update(['contact_id' => $contact->id, 'lead_id' => null]);
            
            // Delete the original lead
            $lead->delete();

            DB::commit();

            return redirect()->route('contacts.page')->with('success', 'Lead converted to contact successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to convert lead: ' . $e->getMessage());
        }
    }
}