<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadFollowUp;
use App\Models\Contact;
use App\Models\User; 
use App\Models\FollowUp; // Make sure to import the Contact's FollowUp model
use App\Imports\LeadsImport;
use App\Exports\LeadsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Notifications\LeadImported;
use App\Notifications\LeadExported;
use App\Notifications\LeadCreated;
use App\Notifications\LeadUpdated;
use App\Notifications\LeadDeleted;
use App\Notifications\StatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Carbon\Carbon;


class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::with('latestFollowUp')->latest();
        $user = auth()->user();
  // ⭐ FIX: Determine if the view should be self-scoped ⭐
    $scopeSelf = $request->get('scope') === 'self';

    if ($user->role === 0 || $user->role === 4 || ($user->role === 3 && $scopeSelf)) { 
        // 1. Standard User (0, 4) AND Team Leader (3) when scope=self: Only see their own
        $query->where('created_by', $user->id);
        } elseif ($user->role === 3) {
             // Team Leader: Sees their own leads + leads of their team members
            $teamMemberIds = $user->teamMembers->pluck('id')->toArray();
            $teamMemberIds[] = $user->id; // Include the leader's own ID
            $query->whereIn('created_by', $teamMemberIds);
        }
        // Admin (1) and SuperAdmin (2) see all by default (no WHERE clause)
          // ⭐ NEW: SuperAdmin User Filter Implementation ⭐
        if ($user->role === 2 && $request->filled('user_filter') && $request->user_filter !== 'all') {
            $query->where('created_by', $request->user_filter);
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('email', 'like', "%{$searchTerm}%")
                    ->orWhere('phone', 'like', "%{$searchTerm}%")
                    ->orWhere('city', 'like', "%{$searchTerm}%");
            });
        }
        // ⭐ NEW: DATE RANGE FILTERS ⭐
        // Filter by creation date range
        if ($request->filled('creation_date_from')) {
            $fromDate = Carbon::createFromFormat('Y-m-d', $request->creation_date_from)->startOfDay();
            $query->where('creation_date', '>=', $fromDate);
        }

        if ($request->filled('creation_date_to')) {
            $toDate = Carbon::createFromFormat('Y-m-d', $request->creation_date_to)->endOfDay();
            $query->where('creation_date', '<=', $toDate);
        }
        // Filter by follow-up date range
        if ($request->filled('followup_date_from') || $request->filled('followup_date_to')) {
            $query->whereHas('latestFollowUp', function ($q) use ($request) {
                if ($request->filled('followup_date_from')) {
                    $fromDate = Carbon::createFromFormat('Y-m-d', $request->followup_date_from)->startOfDay();
                    $q->where('follow_up_date', '>=', $fromDate);
                }
                if ($request->filled('followup_date_to')) {
                    $toDate = Carbon::createFromFormat('Y-m-d', $request->followup_date_to)->endOfDay();
                    $q->where('follow_up_date', '<=', $toDate);
                }
            });
        }

    // Status filter (New, Attended, Call Later, Not Interested, Wrong Number, Quotation Sent, Quotation Received, Registered, Cold, Warm, Hot)
        if ($request->filled('status_filter') && $request->status_filter !== 'All') {
            $query->whereHas('latestFollowUp', function ($q) use ($request) {
                $q->where('status', $request->status_filter);
            });
        }

        // Temperature filter (Warm, Hot, Cold)
        if ($request->filled('temperature_filter') && $request->temperature_filter !== 'All') {
            $query->whereHas('latestFollowUp', function ($q) use ($request) {
                $q->where('status', $request->temperature_filter);
            });
        }
        $perPage = $request->get('per_page', 10);
        $leads = $query->paginate($perPage)->withQueryString();
// ⭐ NEW: Fetch all users for SuperAdmin filter dropdown ⭐
        $allUsers = collect();
        if ($user->role === 2) {
            $allUsers = User::orderBy('name')->get(['id', 'name', 'role']);
        }
        $canDeleteLead = $user->canDeleteLead();

        // ⭐ UPDATED: Pass $allUsers to the view ⭐
        return view('leads.index', compact('leads', 'allUsers','canDeleteLead'));
    }

    public function create()
    {
        return view('leads.create');
    }

public function store(Request $request)
{
    // ⭐ NEW ENFORCEMENT CHECK: Add Lead ⭐
    if (!Auth::user()->isSuperAdmin() && !Auth::user()->canAddLead()) {
        abort(403, 'Permission denied: Cannot add new leads.');
    }
    
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'alt_phone' => 'nullable|string|max:20',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'city' => 'nullable|in:Kozhikode,Alappuzha,Ernakulam,Idukki,Kannur,Kasaragod,Kollam,Kottayam,Malappuram,Palakkad,Pathanamthitta,Thiruvananthapuram,Thrissur,Wayanad',
        'questions' => 'nullable|string',
        'answers' => 'nullable|string',
        'status' => 'nullable|in:New,Attended,Call Later,Not Interested,Wrong Number,Quotation Sent,Quotation Received,Registered,Cold,Warm,Hot',
        'quotation_date' => 'nullable|date',
        'contact_person' => 'nullable|string|max:255',
        'source' => 'nullable|string|max:255',
        'sales_agent' => 'nullable|string|max:255',
        'follow_up_date' => 'nullable|date',
        'follow_up_status' => 'nullable|in:New,Attended,Call Later,Not Interested,Wrong Number,Quotation Sent,Quotation Received,Registered,Cold,Warm,Hot',
        'follow_up_remarks' => 'nullable|string',
    ]);
    
    // ⭐ SET DEFAULT TO NEW IF EMPTY ⭐
    $validatedData['status'] = $validatedData['status'] ?? 'New';
    
    // ⭐ DUPLICATE CHECK ⭐ 
    $duplicateQuery = Lead::where(function($query) use ($validatedData) {
        if (!empty($validatedData['phone'])) {
            $query->where('phone', $validatedData['phone'])
                  ->orWhere('alt_phone', $validatedData['phone']);
        }
        
        if (!empty($validatedData['email'])) {
            $query->orWhere('email', $validatedData['email']);
        }
        
        if (!empty($validatedData['alt_phone'])) {
            $query->orWhere('phone', $validatedData['alt_phone'])
                  ->orWhere('alt_phone', $validatedData['alt_phone']);
        }
    });
    
    $user = auth()->user();
    if ($user->role === 3) {
        $teamMemberIds = $user->teamMembers->pluck('id')->toArray();
        $teamMemberIds[] = $user->id;
        $duplicateQuery->whereIn('created_by', $teamMemberIds);
    } elseif ($user->role === 0 || $user->role === 4) {
        $duplicateQuery->where('created_by', $user->id);
    }
    
    $duplicateLead = $duplicateQuery->first();
    
    if ($duplicateLead) {
        $duplicateReason = '';
        if (!empty($validatedData['phone']) && ($duplicateLead->phone === $validatedData['phone'] || $duplicateLead->alt_phone === $validatedData['phone'])) {
            $duplicateReason = "phone number ({$validatedData['phone']})";
        } elseif (!empty($validatedData['alt_phone']) && ($duplicateLead->phone === $validatedData['alt_phone'] || $duplicateLead->alt_phone === $validatedData['alt_phone'])) {
            $duplicateReason = "alternative phone number ({$validatedData['alt_phone']})";
        } elseif (!empty($validatedData['email']) && $duplicateLead->email === $validatedData['email']) {
            $duplicateReason = "email address ({$validatedData['email']})";
        }
        
        return back()->withErrors([
            'duplicate' => "1 duplicate lead found. A lead with this {$duplicateReason} already exists: {$duplicateLead->name}"
        ])->withInput();
    }
    
    // ⭐ HANDLE IMAGE UPLOAD ⭐
    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('leads', 'public');
    }
    $validatedData['image'] = $imagePath;
    
    // Set creation date
    $validatedData['creation_date'] = now();
    
    // ⭐ Determine the initial status to use ⭐
    $initialStatus = $request->filled('follow_up_status') ? $request->follow_up_status : 'New';
    $followUpDateTime = $request->filled('follow_up_date') ? $request->follow_up_date . ' ' . now()->format('H:i:s') : now();
    $followUpRemarks = $request->filled('follow_up_remarks') ? $request->follow_up_remarks : 'Initial lead creation';
    
    // 1. Create the lead record
    $lead = Lead::create(array_merge($validatedData, ['created_by' => Auth::id()]));
    
    // 2. Create ONE follow-up for the lead with the correct status
    $leadFollowUp = $lead->followUps()->create([
        'follow_up_date' => $followUpDateTime,
        'status' => $initialStatus, // ← Use the determined status
        'remarks' => $followUpRemarks,
        'user_id' => auth()->id(),
    ]);
    
    // 3. Create the contact linked to the lead
    $contact = Contact::create([
        'user_id' => Auth::id(),
        'lead_id' => $lead->id,
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'phone' => $validatedData['phone'],
        'alt_phone' => $validatedData['alt_phone'] ?? null,
        'image' => $imagePath,
        'notes' => ($validatedData['questions'] ?? '') . ' ' . ($validatedData['answers'] ?? ''),
        'organization_name' => null, 
        'creation_date' => now(),
        'location' => $validatedData['city'],
        'contact_person' => $validatedData['contact_person'],
        'quotation_date' => $validatedData['quotation_date'],
        'source' => $validatedData['source'],
        'sales_agent' => $validatedData['sales_agent'],
        'extra_data' => null,
    ]);
    
    // 4. Create ONE follow-up for the contact with THE SAME status
    $contactFollowUp = $contact->followUps()->create([
        'follow_up_date' => $followUpDateTime,
        'status' => $initialStatus, // ← SAME status as lead
        'remarks' => $followUpRemarks,
        'user_id' => auth()->id(),
    ]);
    
    // ⭐ DEBUG LOGGING (Optional - remove after confirming it works) ⭐
    \Log::info('Lead and Contact Created', [
        'lead_id' => $lead->id,
        'contact_id' => $contact->id,
        'requested_status' => $request->follow_up_status,
        'used_status' => $initialStatus,
        'lead_followup_id' => $leadFollowUp->id,
        'lead_followup_status' => $leadFollowUp->status,
        'contact_followup_id' => $contactFollowUp->id,
        'contact_followup_status' => $contactFollowUp->status,
    ]);

    // 🔔 Send notification to current user + all admins and superadmins
    $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
    Notification::send($recipients, new LeadCreated($lead->name, Auth::user()->name));

    return redirect()->route('leads.index')->with('success', 'Lead and corresponding contact added successfully.');
}
    
   public function destroy(Lead $lead)
{
    $user = auth()->user();
    
    // ⭐ NEW: Check delete permission first
    if (!$user->canDeleteLead()) {
        abort(403, 'Permission denied: You do not have permission to delete leads.');
    }
    
    $isLeadOwner = $lead->created_by === $user->id;
    
    // Check if the lead belongs to a team member of the current Team Leader
    $isTeamMemberLead = ($user->role === 3) && $user->teamMembers->contains('id', $lead->created_by);

    // Authorization Logic
    // 1. SuperAdmin (2) can delete any lead
    // 2. The owner can delete their own lead
    // 3. A Team Leader (3) can delete their own lead OR a team member's lead
    if ($user->role !== 2 && !$isLeadOwner && !$isTeamMemberLead) {
        abort(403, 'Permission denied: Cannot delete this lead.');
    }

    $leadName = $lead->name;
    $lead->delete();
    
    // 🔔 Send notification to current user + all admins and superadmins
    $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
    Notification::send($recipients, new LeadDeleted($leadName, Auth::user()->name));
    
    return back()->with('success', 'Lead deleted successfully.');
}

    public function edit(Lead $lead)
    {
        $user = auth()->user();
        $isTeamMemberLead = $user->role === 3 && $user->teamMembers->contains('id', $lead->created_by);
        
        // ⭐ UPDATED AUTHORIZATION LOGIC for Edit ⭐
        if ($user->role !== 2 && $user->role !== 1 && !$isTeamMemberLead) {
            abort(403, 'Unauthorized action.');
        }
        return view('leads.edit', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
{
    $user = auth()->user();
    $isTeamMemberLead = $user->role === 3 && $user->teamMembers->contains('id', $lead->created_by);
    
    // ⭐ Authorization Check ⭐
    if ($user->role !== 2 && $user->role !== 1 && !$isTeamMemberLead) {
        abort(403, 'Unauthorized action.');
    }

    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'alt_phone' => 'nullable|string|max:20',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'city' => 'nullable|in:Kozhikode,Alappuzha,Ernakulam,Idukki,Kannur,Kasaragod,Kollam,Kottayam,Malappuram,Palakkad,Pathanamthitta,Thiruvananthapuram,Thrissur,Wayanad',
        'questions' => 'nullable|string',
        'answers' => 'nullable|string',
        'status' => 'nullable|in:New,Attended,Call Later,Not Interested,Wrong Number,Quotation Sent,Quotation Received,Registered,Cold,Warm,Hot',
        'creation_date' => 'nullable|date',
        'quotation_date' => 'nullable|date',
        'contact_person' => 'nullable|string|max:255',
        'source' => 'nullable|string|max:255',
        'sales_agent' => 'nullable|string|max:255',
        'extra_data' => 'nullable|array',
        
    ]);
    
    // ⭐ HANDLE IMAGE UPLOAD ⭐
    if ($request->hasFile('image')) {
        if ($lead->image) {
            \Storage::disk('public')->delete($lead->image);
        }
        $validatedData['image'] = $request->file('image')->store('leads', 'public');
    }
    
    // ⭐ CHECK IF STATUS HAS CHANGED AND CREATE FOLLOW-UP ⭐
    if (!empty($validatedData['status'])) {
        // Normalize incoming status for lead edits
        $validatedData['status'] = normalizeStatus($validatedData['status'], 'lead');
        $currentStatus = $lead->latestFollowUp ? $lead->latestFollowUp->status : 'New';

        if ($validatedData['status'] !== $currentStatus) {
            // Create a new follow-up entry for the LEAD
            $lead->followUps()->create([
                'follow_up_date' => now(),
                'status' => $validatedData['status'],
                'remarks' => 'Status updated via edit from "' . $currentStatus . '" to "' . $validatedData['status'] . '"',
                'user_id' => auth()->id(),
            ]);

            // ⭐ SYNC WITH LINKED CONTACT ⭐
            $contact = Contact::where('lead_id', $lead->id)->first();
            if ($contact) {
                $contact->followUps()->create([
                    'follow_up_date' => now(),
                    'status' => $validatedData['status'],
                    'remarks' => 'Status updated via lead edit from "' . $currentStatus . '" to "' . $validatedData['status'] . '"',
                    'user_id' => auth()->id(),
                ]);
            }
            
            // 🔔 Send status change notification
            $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
            Notification::send($recipients, new StatusChanged('Lead', $lead->name, $currentStatus, $validatedData['status'], Auth::user()->name));
        }
    }

    $updatedExtraData = $lead->extra_data ?? [];
    if (isset($validatedData['extra_data'])) {
        $updatedExtraData = array_merge($updatedExtraData, $validatedData['extra_data']);
    }
    
    $lead->update(array_merge($validatedData, ['extra_data' => $updatedExtraData]));
    
    // ⭐ UPDATE LINKED CONTACT ⭐
    $contact = Contact::where('lead_id', $lead->id)->first();
    if ($contact) {
        $contact->update([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'alt_phone' => $validatedData['alt_phone'],
            'notes' => ($validatedData['questions'] ?? '') . ' ' . ($validatedData['answers'] ?? ''),
            'location' => $validatedData['city'],
            'contact_person' => $validatedData['contact_person'],
            'source' => $validatedData['source'],
            'sales_agent' => $validatedData['sales_agent'],
        ]);
    }
    
    // 🔔 Send notification to current user + all admins and superadmins
    $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
    Notification::send($recipients, new LeadUpdated($lead->name, Auth::user()->name));

    return redirect()->route('leads.index')->with('success', 'Lead updated successfully.');
}

    public function show(Lead $lead)
    {
        return view('leads.show', compact('lead'));
    }

public function import(Request $request)
{
    // ⭐ NEW ENFORCEMENT CHECK: Import Lead ⭐
    if (!Auth::user()->isSuperAdmin() && !Auth::user()->canImportLead()) {
        abort(403, 'Permission denied: Cannot import leads.');
    }
    
    $request->validate(['file' => 'required|mimes:xlsx,csv,txt']);
    Excel::import(new LeadsImport, $request->file('file'));
    
    // ⭐ NEW: Get import results from session ⭐
    $results = session('import_results', [
        'imported' => 0,
        'skipped' => 0,
        'duplicates' => []
    ]);
    
    // ⭐ NEW: Build success message with duplicate info ⭐
    $successMessage = 'No leads were imported. Please check if the file is empty or headers match requirements.';
    if ($results['imported'] > 0 || $results['skipped'] > 0) {
        $successMessage = "{$results['imported']} lead(s) imported successfully.";
        
        if ($results['skipped'] > 0) {
            $successMessage .= " {$results['skipped']} lead(s) skipped (duplicates).";
        }
    }
    
    // ⭐ NEW: Store detailed duplicate information for display ⭐
    if (!empty($results['duplicates'])) {
        session()->flash('import_duplicates', $results['duplicates']);
    }
    
    // 🔔 Send notification to current user + all admins and superadmins
    $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
    Notification::send($recipients, new LeadImported($results['imported'], Auth::user()->name));
    
    // ⭐ FIX: Redirect based on user role with proper scope ⭐
    $user = Auth::user();
    
    // Team Leaders should be redirected to their self-scoped view
    if ($user->role === 3) {
        return redirect()->route('leads.index', ['scope' => 'self'])
            ->with('success', 'Leads imported successfully!');
    }
    
    // For other roles (Admin, SuperAdmin, Standard User), redirect normally
    return redirect()->route('leads.index')
        ->with('success', $successMessage);
}
    
    // ⭐ CORRECTED METHOD TO SYNCHRONIZE STATUSES ⭐
// In app/Http/Controllers/LeadController.php

/**
 * Store a new follow-up for a lead AND synchronize it to the corresponding contact.
 */
public function storeFollowUp(Request $request, Lead $lead)
{
    $validatedData = $request->validate([
        'follow_up_date' => 'required|date',
        'follow_up_time' => 'required',
        'status' => 'nullable|in:New,Attended,Call Later,Not Interested,Wrong Number,Quotation Sent,Quotation Received,Registered,Cold,Warm,Hot,Customer,Ex Customer',
        'remarks' => 'nullable|string'
    ]);
    // Status is already properly formatted from the dropdown, no need to normalize
    
    // Debug: Log the follow-up creation
    \Log::info('Creating Lead Follow-Up', [
        'lead_id' => $lead->id,
        'lead_name' => $lead->name,
        'status' => $validatedData['status'],
        'follow_up_date' => $validatedData['follow_up_date'],
        'user_id' => auth()->id()
    ]);
    
    // Combine user-selected date with user-selected time
    $followUpDateTime = $validatedData['follow_up_date'] . ' ' . $validatedData['follow_up_time'];
    
    // 1. Create follow-up for the lead and capture it
    $leadFollowUp = $lead->followUps()->create([
        'lead_id' => $lead->id,
        'follow_up_date' => $followUpDateTime,
        'status' => $validatedData['status'],
        'remarks' => $validatedData['remarks'],
        'user_id' => auth()->id(),
    ]);

    // 2. Find the corresponding contact and sync
    $contact = \App\Models\Contact::where('lead_id', $lead->id)->first();
    if ($contact) {
        $contact->followUps()->create([
            'contact_id' => $contact->id,
            'follow_up_date' => $followUpDateTime,
            'status' => $validatedData['status'],
            'remarks' => $validatedData['remarks'],
            'user_id' => auth()->id(),
        ]);
    }
    
    // 3. Update the lead's status to match the latest follow-up status
    $lead->status = $validatedData['status'];
    $lead->save();
    
    // 4. Send notification about the new follow-up
    $recipients = \App\Models\User::whereIn('role', [1, 2])->orWhere('id', auth()->id())->get()->unique('id');
    \Notification::send($recipients, new \App\Notifications\FollowUpAdded($leadFollowUp));
    
    // Refresh the latestFollowUp relationship to ensure it's up-to-date
    $lead->load('latestFollowUp');
    
    // Debug: Log the flash message being set
    $successMessage = 'Follow-up added successfully!';
    \Log::info('Setting Flash Message for Lead Follow-Up', [
        'message' => $successMessage,
        'lead_id' => $lead->id,
        'new_status' => $validatedData['status']
    ]);
    
    return back()->with('success', $successMessage);
}
// In app/Http/Controllers/LeadController.php

public function export($status = 'All')
{
    // ⭐ ENFORCEMENT FIX: CHECK FOR EXPORT PERMISSION ⭐
    if (!Auth::user()->isSuperAdmin() && !Auth::user()->canExportLead()) {
        abort(403, 'Permission denied: You do not have permission to export leads.');
    }
    
    // The LeadsExport class handles the data retrieval and filtering based on $status.
    $fileName = 'leads_list_' . $status . '_' . now()->format('Ymd_His') . '.xlsx';
    
    // Pass the status to the LeadsExport constructor
    
    // 🔔 Send notification to current user + all admins and superadmins
    $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
    Notification::send($recipients, new LeadExported($status, Auth::user()->name));
    
    return Excel::download(new LeadsExport($status), $fileName);
}
// Add these methods to LeadController (app/Http/Controllers/LeadController.php)

/**
 * Import leads for a specific team member (Team Leader use)
 */
public function importForMember(Request $request, User $member)
{
    $user = Auth::user();
    
    // Verify the user is a Team Leader and this is their team member
    if ($user->role !== 3 || $member->team_leader_id !== $user->id) {
        abort(403, 'Unauthorized: You can only import for your own team members.');
    }
    
    // Check permission
    if (!$user->canImportLead()) {
        abort(403, 'Permission denied: Cannot import leads.');
    }
    
    $request->validate(['file' => 'required|mimes:xlsx,csv,txt']);
    
    // Store member ID in session temporarily for import process
    session(['import_for_user_id' => $member->id]);
    
    Excel::import(new LeadsImport, $request->file('file'));
    
    // Clear session
    session()->forget('import_for_user_id');
    
    return redirect()->route('teamleader.member.leads', $member->id)
        ->with('success', "Leads imported successfully for {$member->name}!");
}

/**
 * Store lead for a specific team member (Team Leader use)
 */
public function storeForMember(Request $request, User $member)
{
    $user = Auth::user();
    
    // Verify the user is a Team Leader and this is their team member
    if ($user->role !== 3 || $member->team_leader_id !== $user->id) {
        abort(403, 'Unauthorized: You can only add leads for your own team members.');
    }
    
    // Check permission
    if (!$user->canAddLead()) {
        abort(403, 'Permission denied: Cannot add new leads.');
    }
    
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'alt_phone' => 'nullable|string|max:20',
        'city' => 'nullable|in:Kozhikode,Alappuzha,Ernakulam,Idukki,Kannur,Kasaragod,Kollam,Kottayam,Malappuram,Palakkad,Pathanamthitta,Thiruvananthapuram,Thrissur,Wayanad', // ⭐ UPDATED
        'questions' => 'nullable|string',
        'answers' => 'nullable|string',
        'status' => 'nullable|in:New,Attended,Call Later,Not Interested,Wrong Number,Quotation Sent,Quotation Received,Registered,Cold,Warm,Hot',

        'creation_date' => 'nullable|date',
        'quotation_date' => 'nullable|date',
        'contact_person' => 'nullable|string|max:255',
        'source' => 'nullable|string|max:255',
        'sales_agent' => 'nullable|string|max:255',
    ]);
    
    $validatedData['status'] = $validatedData['status'] ?? 'New';
    $validatedData['status'] = normalizeStatus($validatedData['status'], 'lead');
    $validatedData['created_by'] = $member->id; // ⭐ Assign to team member
    
    // Create lead
    $lead = Lead::create($validatedData);

    // Create corresponding contact
    $contact = Contact::create([
        'user_id' => $member->id, // ⭐ Assign to team member
        'lead_id' => $lead->id,
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'phone' => $validatedData['phone'],
        'alt_phone' => $validatedData['alt_phone'] ?? null,
        'notes' => ($validatedData['questions'] ?? '') . ' ' . ($validatedData['answers'] ?? ''),
        'organization_name' => null,
        'creation_date' => $validatedData['creation_date'] ?? now(),
        'location' => $validatedData['city'],
        'contact_person' => $validatedData['contact_person'],
        'quotation_date' => $validatedData['quotation_date'],
        'source' => $validatedData['source'],
        'sales_agent' => $validatedData['sales_agent'],
        'extra_data' => null,
    ]);

    return redirect()->route('teamleader.member.leads', $member->id)
        ->with('success', "Lead added successfully for {$member->name}.");
}
public function bulkDelete(Request $request)
{
    $user = Auth::user();
    
    // Only SuperAdmin can bulk delete
    if ($user->role !== 2) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized: Only SuperAdmin can perform bulk delete.'
        ], 403);
    }
    
    $validated = $request->validate([
        'lead_ids' => 'required|array',
        'lead_ids.*' => 'integer|exists:leads,id'
    ]);
    
    try {
        $deletedCount = Lead::whereIn('id', $validated['lead_ids'])->delete();
        
        return response()->json([
            'success' => true,
            'message' => "{$deletedCount} lead(s) deleted successfully."
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while deleting leads: ' . $e->getMessage()
        ], 500);
    }
}
}   