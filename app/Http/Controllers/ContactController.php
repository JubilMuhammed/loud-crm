<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\FollowUp;
use App\Models\Lead; 
use App\Models\Message;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ContactsImport;
use App\Exports\ContactsExport; 
use App\Models\LeadFollowUp;
use App\Notifications\FollowUpAdded;
use App\Notifications\ContactImported;
use App\Notifications\ContactExported;
use App\Notifications\ContactCreated;
use App\Notifications\ContactUpdated;
use App\Notifications\ContactDeleted;
use App\Notifications\StatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Exports\DashboardReportExport;
use Carbon\Carbon;


class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::with('latestFollowUp')->latest();
        $user = auth()->user();

        // ⭐ NEW/FIXED CONTACT VISIBILITY LOGIC (Team Leader, Admin, User) ⭐
        if ($user->role === 0) { 
            // Standard User: Only sees their own contacts
            $query->where('user_id', $user->id);
        } elseif ($user->role === 3) {
            // Team Leader: Sees their own contacts + contacts of their team members
            // Assumes teamMembers is a collection of user IDs
            $teamMemberIds = $user->teamMembers->pluck('id')->toArray();
            $teamMemberIds[] = $user->id; // Include the leader's own ID
            $query->whereIn('user_id', $teamMemberIds);
        }
        // Admin (1) and SuperAdmin (2) see all by default (no WHERE clause)

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%")
                    ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }
        

        $perPage = $request->get('perPage', 10);

        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

  public function store(Request $request)
{
    // ⭐ NEW ENFORCEMENT CHECK: Add Contact ⭐
    if (!Auth::user()->isSuperAdmin() && !Auth::user()->canAddContact()) {
        abort(403, 'Permission denied: Cannot add new contacts.');
    }
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'alt_phone' => 'nullable|string|max:20',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'notes' => 'nullable|string',
        'organization_name' => 'nullable|string|max:255',
        'location' => 'nullable|in:Kozhikode,Alappuzha,Ernakulam,Idukki,Kannur,Kasaragod,Kollam,Kottayam,Malappuram,Palakkad,Pathanamthitta,Thiruvananthapuram,Thrissur,Wayanad',
        'contact_person' => 'nullable|string|max:255',
        'quotation_date' => 'nullable|date',
        'source' => 'nullable|string|max:255',
        'sales_agent' => 'nullable|string|max:255',
        'follow_up_date' => 'nullable|date',
        'follow_up_status' => 'nullable|in:New,Attended,Call Later,Not Interested,Wrong Number,Quotation Sent,Quotation Received,Customer,Ex Customer,Cold,Warm,Hot',
        'follow_up_remarks' => 'nullable|string',
    ]);

    // ⭐ DUPLICATE CHECK ⭐
    $duplicateQuery = Contact::where(function($query) use ($request) {
        if ($request->phone) {
            $query->where('phone', $request->phone)
                  ->orWhere('alt_phone', $request->phone);
        }
        
        if ($request->email) {
            $query->orWhere('email', $request->email);
        }
    });
    
    $user = auth()->user();
    if ($user->role === 3) {
        $teamMemberIds = $user->teamMembers->pluck('id')->toArray();
        $teamMemberIds[] = $user->id;
        $duplicateQuery->whereIn('user_id', $teamMemberIds);
    } elseif ($user->role === 0 || $user->role === 4) {
        $duplicateQuery->where('user_id', $user->id);
    }
    
    $duplicateContact = $duplicateQuery->first();
    
    if ($duplicateContact) {
        $duplicateReason = '';
        if ($request->phone && ($duplicateContact->phone === $request->phone || $duplicateContact->alt_phone === $request->phone)) {
            $duplicateReason = "phone number ({$request->phone})";
        } elseif ($request->email && $duplicateContact->email === $request->email) {
            $duplicateReason = "email address ({$request->email})";
        }
        
        return back()->withErrors([
            'duplicate' => "1 duplicate contact found. A contact with this {$duplicateReason} already exists: {$duplicateContact->name}"
        ])->withInput();
    }
    
    // ⭐ HANDLE IMAGE UPLOAD ⭐
    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('contacts', 'public');
    }
    
    $source = $request->input('source');

    $contact = Contact::create([
        'user_id' => auth()->id(),
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'alt_phone' => $request->alt_phone, 
        'image' => $imagePath,
        'notes' => $request->notes,
        'organization_name' => $request->organization_name,
        'creation_date' => now(),
        'location' => $request->location,
        'contact_person' => $request->contact_person,
        'quotation_date' => $request->quotation_date,
        'source' => $request->source,
        'sales_agent' => $request->sales_agent,
        'extra_data' => null,
    ]);

    // ⭐ FIXED: Create initial follow-up - ALWAYS CREATE ONE ⭐
    // Determine which status to use
    $initialStatus = $request->filled('follow_up_status') ? $request->follow_up_status : 'New';
    $followUpDateTime = $request->filled('follow_up_date') ? $request->follow_up_date . ' ' . now()->format('H:i:s') : now();
    $followUpRemarks = $request->filled('follow_up_remarks') ? $request->follow_up_remarks : 'Initial contact creation';
    
    // Create ONE follow-up with the determined status
    $contactFollowUp = $contact->followUps()->create([
        'follow_up_date' => $followUpDateTime,
        'status' => $initialStatus, // This will be the user-selected status or "New"
        'remarks' => $followUpRemarks,
        'user_id' => auth()->id(),
    ]);
    
    // If contact is linked to a lead, create corresponding follow-up
    if ($contact->lead) {
        $contact->lead->followUps()->create([
            'follow_up_date' => $followUpDateTime,
            'status' => $initialStatus,
            'remarks' => $followUpRemarks,
            'user_id' => auth()->id(),
        ]);
    }
    
    // ⭐ DEBUG LOGGING (Optional - remove after confirming it works) ⭐
    \Log::info('Contact Created', [
        'contact_id' => $contact->id,
        'requested_status' => $request->follow_up_status,
        'used_status' => $initialStatus,
        'followup_id' => $contactFollowUp->id,
        'followup_status' => $contactFollowUp->status,
    ]);

    $role = auth()->user()->role;
    
    if ($role == 2) {
        return redirect()->route('superadmin.dashboard');
    }
    
    if ($role == 1) {
        return redirect()->route('admin.dashboard');
    }
    
    // 🔔 Send notification to current user + all admins and superadmins
    $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
    Notification::send($recipients, new ContactCreated($contact->name, Auth::user()->name));

    if ($role == 3 || $role == 0 || $role == 4) {
        return redirect()->route('contacts.page', ['scope' => 'self'])->with('success', 'Contact added.');
    }

    return redirect()->route('contacts.page')->with('success', 'Contact added.');
}
  public function destroy(Contact $contact)
{
    $user = auth()->user();
    
    // ⭐ NEW: Check delete permission first
    if (!$user->canDeleteContact()) {
        abort(403, 'Permission denied: You do not have permission to delete contacts.');
    }
    
    // Check if the contact belongs to a team member of the current Team Leader
    $isTeamMemberContact = ($user->role === 3) && $user->teamMembers->contains('id', $contact->user_id);
    
    // Authorization Logic
    // 1. SuperAdmin (2) can delete any contact
    // 2. The owner can delete their own contact
    // 3. A Team Leader (3) can delete their own contact OR a team member's contact
    if ($user->role !== 2 && $contact->user_id !== $user->id && !$isTeamMemberContact) {
        abort(403, 'Permission denied: Cannot delete this contact.');
    }

    $contactName = $contact->name;
    $contact->delete();
    
    // 🔔 Send notification to current user + all admins and superadmins
    $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
    Notification::send($recipients, new ContactDeleted($contactName, Auth::user()->name));
    
    return back()->with('success', 'Contact deleted.');
}

    public function addFollowUp(Request $request, Contact $contact)
{
    $request->validate([
        'follow_up_date' => 'required|date',
        'follow_up_time' => 'required',
        'status' => 'required|in:New,Attended,Call Later,Not Interested,Wrong Number,Quotation Sent,Quotation Received,Customer,Ex Customer,Cold,Warm,Hot',
        'remarks' => 'nullable|string',
    ]);

    // Combine user-selected date with user-selected time
    $followUpDateTime = $request->follow_up_date . ' ' . $request->follow_up_time;

    $fuStatus = normalizeStatus($request->status, 'followup');
    $followUp = $contact->followUps()->create([
        'follow_up_date' => $followUpDateTime,
        'status' => $fuStatus,
        'remarks' => $request->remarks,
        'user_id' => auth()->id(),
    ]);
    
    // ⭐ ADD THIS LOGIC ⭐
    // Check if the contact is linked to a lead and create a corresponding follow-up for the lead
    if ($contact->lead) {
        $contact->lead->followUps()->create([
            'follow_up_date' => $followUpDateTime,
            'status' => $fuStatus,
            'remarks' => $request->remarks,
            'user_id' => auth()->id(),
        ]);
    }


    // Send Follow-up notification to admins and current user
    $recipients = \App\Models\User::whereIn('role', [1, 2])->orWhere('id', auth()->id())->get()->unique('id');
    \Notification::send($recipients, new FollowUpAdded($followUp));

    return back()->with('success', 'Follow-up added successfully!');
}
    public function edit(Contact $contact)
    {
         // ⭐ NEW: Check if user is allowed to edit contacts globally first ⭐
    if (!auth()->user()->canEditContact()) {
        abort(403, 'Permission denied: Cannot access contact edit form.');
    }
        $this->authorizeEdit($contact);
        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
{
    // ⭐ NEW: Check if user is allowed to edit contacts globally first ⭐
    if (!auth()->user()->canEditContact()) {
        abort(403, 'Permission denied: Cannot update contacts.');
    }
    $this->authorizeEdit($contact);

    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'alt_phone' => 'nullable|string|max:20',  
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',  
        'notes' => 'nullable|string',
        'organization_name' => 'nullable|string|max:255',
        'creation_date' => 'nullable|date',
        'location' => 'nullable|in:Kozhikode,Alappuzha,Ernakulam,Idukki,Kannur,Kasaragod,Kollam,Kottayam,Malappuram,Palakkad,Pathanamthitta,Thiruvananthapuram,Thrissur,Wayanad',
        'contact_person' => 'nullable|string|max:255',
        'quotation_date' => 'nullable|date',
        'source' => 'nullable|string|max:255',
        'sales_agent' => 'nullable|string|max:255',
        'extra_data' => 'nullable|array',
        // ⭐ ADD STATUS VALIDATION ⭐
        'status' => 'nullable|in:New,Attended,Call Later,Not Interested,Wrong Number,Quotation Sent,Quotation Received,Customer,Ex Customer,Cold,Warm,Hot',
    ]);
    
    // ⭐ HANDLE IMAGE UPLOAD ⭐
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($contact->image) {
            \Storage::disk('public')->delete($contact->image);
        }
        $validatedData['image'] = $request->file('image')->store('contacts', 'public');
    }
    
    $updatedExtraData = $contact->extra_data ?? [];
    if (isset($validatedData['extra_data'])) {
        $updatedExtraData = array_merge($updatedExtraData, $validatedData['extra_data']);
    }
    
    // ⭐ NEW: Check if status has changed and create follow-up ⭐
    if (!empty($validatedData['status'])) {
        // Normalize incoming status
        $validatedData['status'] = normalizeStatus($validatedData['status'], 'followup');
        $currentStatus = $contact->latestFollowUp ? $contact->latestFollowUp->status : 'New';
        
        if ($validatedData['status'] !== $currentStatus) {
            // Create a new follow-up entry with the updated status
            $contact->followUps()->create([
                'follow_up_date' => now(),
                'status' => $validatedData['status'],
                'remarks' => 'Status updated via edit from "' . $currentStatus . '" to "' . $validatedData['status'] . '"',
                'user_id' => auth()->id(),
            ]);
            
            // ⭐ SYNC WITH LINKED LEAD ⭐
            if ($contact->lead) {
                $contact->lead->followUps()->create([
                    'follow_up_date' => now(),
                    'status' => $validatedData['status'],
                    'remarks' => 'Status updated via contact edit from "' . $currentStatus . '" to "' . $validatedData['status'] . '"',
                    'user_id' => auth()->id(),
                ]);
            }
            
            // 🔔 Send status change notification
            $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
            Notification::send($recipients, new StatusChanged('Contact', $contact->name, $currentStatus, $validatedData['status'], Auth::user()->name));
        }
        
        // Remove status from contact update data (it's not a direct field)
        unset($validatedData['status']);
    }
    
    $contact->update(array_merge($validatedData, ['extra_data' => $updatedExtraData]));
    
    // ⭐ UPDATE LINKED LEAD ⭐
    if ($contact->lead) {
        $contact->lead->update([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'city' => $validatedData['location'],
            'contact_person' => $validatedData['contact_person'],
            'source' => $validatedData['source'],
            'sales_agent' => $validatedData['sales_agent'],
        ]);
    }
    
    // 🔔 Send notification to current user + all admins and superadmins
    $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
    Notification::send($recipients, new ContactUpdated($contact->name, Auth::user()->name));

    return redirect()->route('contacts.page')->with('success', 'Contact updated successfully.');
}
    public function show(Contact $contact)
    {
        $this->authorizeEdit($contact);
        return view('contacts.show', compact('contact'));
    }

// In app/Http/Controllers/ContactController.php

public function userDashboard()
{
    $userId = auth()->id();
    $user = Auth::user();
    $hrData = []; // Initialize HR data array
    $followUpUserIds = [$userId]; // Default scope for follow-ups (Leader's own follow-ups)

    // ⭐ HR DATA FETCHING (Role 4) ⭐
if ($user->role == 4) {
    // 1. Fetch HR-specific CV statistics
    // Assuming HR users (Role 4) manage their own CV uploads.
    $hrData['totalCVs'] = \App\Models\CVDocument::where('user_id', $userId)->count();
    $hrData['newCVs'] = \App\Models\CVDocument::where('user_id', $userId)->where('status', 'New')->count();
    $hrData['shortlisted'] = \App\Models\CVDocument::where('user_id', $userId)->where('status', 'Shortlisted')->count();
    $hrData['interviewed'] = \App\Models\CVDocument::where('user_id', $userId)->where('status', 'Interview Scheduled')->count();
    $hrData['recentCVs'] = \App\Models\CVDocument::where('user_id', $userId)
        ->latest()
        ->take(5)
        ->get();
    }
    // ⭐ END HR DATA FETCHING ⭐

    // ⭐ START CORE CRM VISIBILITY LOGIC (Roles 0, 3, 4) ⭐
    if ($user->role == 3) {
        // Team Leader (Role 3) Logic: 
        $teamMemberIds = $user->teamMembers->pluck('id')->toArray();
        $teamMemberIds[] = $user->id;
        
        $followUpUserIds = $teamMemberIds; // KEEP: Follow-ups/Activities are still team-wide for overview.

        // --- FIX: Leader's Own Counts (Already fixed, but repeated for context) ---
        $contactsCount = \App\Models\Contact::where('user_id', $userId)->count();
        $leadsCount = \App\Models\Lead::where('created_by', $userId)->count();

        // --- ⭐ FIX: Scope for Recent/Categorized Lists to Leader's OWN items only ⭐ ---
        $allUserContacts = \App\Models\Contact::where('user_id', $userId) // Filtered by $userId only
                                                ->with('latestFollowUp')
                                                ->latest()->get();
        $allLeads = \App\Models\Lead::where('created_by', $userId) // Filtered by $userId only
                                    ->with('latestFollowUp')
                                    ->latest()->get();
        // --- END FIX ---
    } else {
        // Existing User (Role 0) AND HR (Role 4) Logic: Self-scope
        $contactsQuery = \App\Models\Contact::where('user_id', $userId);
        $leadsQuery = \App\Models\Lead::where('created_by', $userId);
        
        $contactsCount = $contactsQuery->count();
        $leadsCount = $leadsQuery->count(); 
        $allUserContacts = $contactsQuery->with('latestFollowUp')->latest()->get();
        $allLeads = $leadsQuery->with('latestFollowUp')->latest()->get();
        
        // FollowUpUserIds remains as [$userId]
    }
    // END CORE CRM VISIBILITY LOGIC

    $recentContacts = $allUserContacts->take(10);
    $recentLeads = $allLeads->take(10);
    $recentActivities = Auth::user()->notifications()->latest()->take(5)->get();

    $messages = \App\Models\Message::with('sender')->latest()->take(15)->get()->reverse();
    $users = \App\Models\User::where('id', '!=', auth()->id())->get();

    // ⭐ Fetching Today's Follow-ups (Leads ONLY) ⭐
    $todayFollowUps = \App\Models\LeadFollowUp::whereIn('user_id', $followUpUserIds) 
        ->whereDate('follow_up_date', today())
        ->with('lead')
        ->latest()
        ->get();

     // ⭐ UPDATED: All Status Categories (Leads only) ⭐
    $statusCategories = collect([
        'Hot', 'Warm', 'Cold', 'New', 'Attended', 'Call Later', 
        'Not Interested', 'Wrong Number', 'Quotation Sent', 
        'Quotation Received', 'Registered', 'Customer', 'Ex Customer'
    ]);
    
    $categorizedData = $statusCategories->mapWithKeys(function ($status) use ($allLeads) {
        $leads = $allLeads->filter(fn($l) => optional($l->latestFollowUp)->status === $status);

        $mappedLeads = $leads->map(function ($l) {
            $array = $l->toArray();
            $array['type'] = 'Lead';
            $array['name'] = $l->name;
            $array['latestFollowUpStatus'] = optional($l->latestFollowUp)->status;
            return $array;
        });
        
        $combined = $mappedLeads->sortByDesc('created_at')->values();

        return [strtolower(str_replace(' ', '_', $status)) => $combined];
    });

    // Extract individual status items
    $hotItems = $categorizedData['hot'];
    $warmItems = $categorizedData['warm'];
    $coldItems = $categorizedData['cold'];
    $newItems = $categorizedData['new'];
    $attendedItems = $categorizedData['attended'];
    $callLaterItems = $categorizedData['call_later'];
    $notInterestedItems = $categorizedData['not_interested'];
    $wrongNumberItems = $categorizedData['wrong_number'];
    $quotationSentItems = $categorizedData['quotation_sent'];
    $quotationReceivedItems = $categorizedData['quotation_received'];
    $registeredItems = $categorizedData['registered'];
    $customerItems = $categorizedData['customer'];
    $exCustomerItems = $categorizedData['ex_customer'];

    return view('dashboard.user', array_merge(compact(
        'contactsCount',
        'leadsCount',
        'recentContacts',
        'recentLeads',
        'recentActivities',
        'messages',
        'users',
        'todayFollowUps',
        'hotItems',
        'warmItems',
        'coldItems',
        'newItems',
        'attendedItems',
        'callLaterItems',
        'notInterestedItems',
        'wrongNumberItems',
        'quotationSentItems',
        'quotationReceivedItems',
        'registeredItems',
        'customerItems',
        'exCustomerItems'
    ), $hrData));
}

public function adminDashboard()
{
    // Fetch all contacts and leads with their latest follow-up status (NO USER FILTER)
    $allContacts = Contact::with('latestFollowUp')->latest()->get();
    $allLeads = Lead::with('latestFollowUp')->latest()->get();
    
    
    // ⭐ ADD THESE MISSING VARIABLES ⭐
    $contactsCount = $allContacts->count();
    $leadsCount = $allLeads->count();
    $recentContacts = $allContacts->take(10);
    $recentLeads = $allLeads->take(10);
    $recentActivities = Auth::user()->notifications()->latest()->take(5)->get();
    
    // Fetch messages and users
    $messages = \App\Models\Message::with('sender')->latest()->take(15)->get()->reverse();
    $users = \App\Models\User::where('id', '!=', auth()->id())->get();
    
    // Fetch today's follow-ups (Leads ONLY)
    $todayFollowUps = \App\Models\LeadFollowUp::whereDate('follow_up_date', today())
        ->with('lead')
        ->latest()
        ->get();
    
    // --- CATEGORIZATION LOGIC (Leads only) ---
    $statusCategories = collect([
        'Hot', 'Warm', 'Cold', 'New', 'Attended', 'Call Later', 
        'Not Interested', 'Wrong Number', 'Quotation Sent', 
        'Quotation Received', 'Registered', 'Customer', 'Ex Customer'
    ]);
    
    $categorizedData = $statusCategories->mapWithKeys(function ($status) use ($allLeads) {
        $leads = $allLeads->filter(fn($l) => optional($l->latestFollowUp)->status === $status);

        $mappedLeads = $leads->map(function ($l) {
            $array = $l->toArray();
            $array['type'] = 'Lead';
            $array['name'] = $l->name;
            $array['latestFollowUpStatus'] = optional($l->latestFollowUp)->status;
            $array['id'] = $l->id;
            return $array;
        });
        
        $combined = $mappedLeads->sortByDesc('created_at')->values();

        return [strtolower(str_replace(' ', '_', $status)) => $combined];
    });

    $hotItems = $categorizedData['hot'];
    $warmItems = $categorizedData['warm'];
    $coldItems = $categorizedData['cold'];
    $newItems = $categorizedData['new'];
    $attendedItems = $categorizedData['attended'];
    $callLaterItems = $categorizedData['call_later'];
    $notInterestedItems = $categorizedData['not_interested'];
    $wrongNumberItems = $categorizedData['wrong_number'];
    $quotationSentItems = $categorizedData['quotation_sent'];
    $quotationReceivedItems = $categorizedData['quotation_received'];
    $registeredItems = $categorizedData['registered'];
    $customerItems = $categorizedData['customer'];
    $exCustomerItems = $categorizedData['ex_customer'];

    return view('dashboard.admin', [
        'contactsCount' => $contactsCount,
        'leadsCount' => $leadsCount,
        'recentContacts' => $recentContacts,
        'recentLeads' => $recentLeads,
        'recentActivities' => $recentActivities,
        'messages' => $messages,
        'users' => $users,
        'todayFollowUps' => $todayFollowUps,
        'hotItems' => $hotItems,
        'warmItems' => $warmItems,
        'coldItems' => $coldItems,
        'newItems' => $newItems,
        'attendedItems' => $attendedItems,
        'callLaterItems' => $callLaterItems,
        'notInterestedItems' => $notInterestedItems,
        'wrongNumberItems' => $wrongNumberItems,
        'quotationSentItems' => $quotationSentItems,
        'quotationReceivedItems' => $quotationReceivedItems,
        'registeredItems' => $registeredItems,
        'customerItems' => $customerItems,
        'exCustomerItems' => $exCustomerItems,
    ]);
}

public function superAdminDashboard()
{
     // Fetch all contacts and leads with their latest follow-up status (NO USER FILTER)
    $allContacts = Contact::with('latestFollowUp')->latest()->get();
    $allLeads = Lead::with('latestFollowUp')->latest()->get();

    // Prepare Pie Chart Data
    $statuses = ['Hot', 'Warm', 'Cold', 'Customer', 'Ex Customer', 'New'];
    $pieLabels = $statuses;
    $pieData = [];
    foreach ($statuses as $status) {
        $pieData[] = $allContacts->where('latestFollowUp.status', $status)->count() + 
                     $allLeads->where('latestFollowUp.status', $status)->count();
    }

    // Prepare Bar Chart Data (Performance per User)
    $agents = User::whereIn('role', [0, 3, 4])->get();
    $userLabels = [];
    $userData = [];
    foreach ($agents as $agent) {
        $total = Contact::where('user_id', $agent->id)->count() + 
                 Lead::where('created_by', $agent->id)->count();
        if ($total > 0) {
            $userLabels[] = $agent->name;
            $userData[] = $total;
        }
    }

    // ⭐ ADD THESE MISSING VARIABLES ⭐
    $contactsCount = $allContacts->count();
    $leadsCount = $allLeads->count();
    $recentContacts = $allContacts->take(10);
    $recentLeads = $allLeads->take(10);
    $recentActivities = Auth::user()->notifications()->latest()->take(5)->get();
    
    // Fetch messages and users
    $messages = \App\Models\Message::with('sender')->latest()->take(15)->get()->reverse();
    $users = \App\Models\User::where('id', '!=', auth()->id())->get();
    
    // Fetch today's follow-ups (Leads ONLY)
    $todayFollowUps = \App\Models\LeadFollowUp::whereDate('follow_up_date', today())
        ->with('lead')
        ->latest()
        ->get();

    // --- CATEGORIZATION LOGIC (Leads only) ---
    $statusCategories = collect([
        'Hot', 'Warm', 'Cold', 'New', 'Attended', 'Call Later', 
        'Not Interested', 'Wrong Number', 'Quotation Sent', 
        'Quotation Received', 'Registered', 'Customer', 'Ex Customer'
    ]);
    
    $categorizedData = $statusCategories->mapWithKeys(function ($status) use ($allLeads) {
        $leads = $allLeads->filter(fn($l) => optional($l->latestFollowUp)->status === $status);

        $mappedLeads = $leads->map(function ($l) {
            $array = $l->toArray();
            $array['type'] = 'Lead';
            $array['name'] = $l->name;
            $array['latestFollowUpStatus'] = optional($l->latestFollowUp)->status;
            $array['id'] = $l->id;
            return $array;
        });
        
        $combined = $mappedLeads->sortByDesc('created_at')->values();

        return [strtolower(str_replace(' ', '_', $status)) => $combined];
    });

    $hotItems = $categorizedData['hot'];
    $warmItems = $categorizedData['warm'];
    $coldItems = $categorizedData['cold'];
    $newItems = $categorizedData['new'];
    $attendedItems = $categorizedData['attended'];
    $callLaterItems = $categorizedData['call_later'];
    $notInterestedItems = $categorizedData['not_interested'];
    $wrongNumberItems = $categorizedData['wrong_number'];
    $quotationSentItems = $categorizedData['quotation_sent'];
    $quotationReceivedItems = $categorizedData['quotation_received'];
    $registeredItems = $categorizedData['registered'];
    $customerItems = $categorizedData['customer'];
    $exCustomerItems = $categorizedData['ex_customer'];

    return view('dashboard.superadmin', compact(
        'contactsCount',
        'leadsCount',
        'recentContacts',
        'recentLeads',
        'recentActivities',
        'messages',
        'users',
        'todayFollowUps',
        'hotItems',
        'warmItems',
        'coldItems',
        'newItems',
        'attendedItems',
        'callLaterItems',
        'notInterestedItems',
        'wrongNumberItems',
        'quotationSentItems',
        'quotationReceivedItems',
        'registeredItems',
        'customerItems',
        'exCustomerItems',
        'pieLabels',
        'pieData',
        'userLabels',
        'userData'
    ));
}

   public function contPage(Request $request)
{
    $query = Contact::with('latestFollowUp')->latest();
    $user = auth()->user();

    // ⭐ UPDATED CONTACT VISIBILITY LOGIC ⭐
    $scopeSelf = $request->get('scope') === 'self';

    if ($user->role === 0 || $user->role === 4 || $scopeSelf) { 
        // Standard User (0, 4) OR Team Leader requesting 'self' scope: Only sees their own contacts
        $query->where('user_id', $user->id);
    } elseif ($user->role === 3) {
        // Team Leader: Sees their own contacts + contacts of their team members
        $teamMemberIds = $user->teamMembers->pluck('id')->toArray();
        $teamMemberIds[] = $user->id; // Include the leader's own ID
        $query->whereIn('user_id', $teamMemberIds);
    }
    // Admin (1) and SuperAdmin (2) see all by default (no WHERE clause)

    // ⭐ NEW: SuperAdmin User Filter ⭐
    if ($user->role === 2 && $request->filled('user_filter') && $request->user_filter !== 'all') {
        $query->where('user_id', $request->user_filter);
    }

    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%")
                ->orWhere('phone', 'like', "%{$searchTerm}%");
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
        
    if ($request->filled('status') && $request->status !== 'All') {
        $status = $request->status;
        $query->whereHas('latestFollowUp', function ($q) use ($status) {
            $q->where('status', $status);
        });
    }

    // Sales Status Filter (Handles Warm, Hot, Cold)
    if ($request->filled('sales_status') && $request->sales_status !== 'All') {
        $salesStatus = $request->sales_status;
        $query->whereHas('latestFollowUp', function ($q) use ($salesStatus) {
            $q->where('status', $salesStatus);
        });
    }

    $perPage = (int) $request->input('perPage', 10);
    $contacts = $query->paginate($perPage)->withQueryString();

    // ⭐ NEW: Fetch all users for SuperAdmin filter dropdown ⭐
    $allUsers = collect();
    if ($user->role === 2) {
        $allUsers = \App\Models\User::orderBy('name')->get(['id', 'name', 'role']);
    }
 // ⭐ NEW: Check if user can edit contact (used to hide/show button) ⭐
    $canEditContact = $user->canEditContact();
    $canDeleteContact = $user->canDeleteContact();

    // ⭐ PASS THE NEW VARIABLE TO THE VIEW ⭐
    return view('contacts.cont', compact('contacts', 'allUsers', 'canEditContact','canDeleteContact'));
}

   public function storeFollowUp(Request $request, Contact $contact)
{
    $validatedData = $request->validate([
        'follow_up_date' => 'required|date',
        'status' => 'required|in:New,Attended,Call Later,Not Interested,Wrong Number,Quotation Sent,Quotation Received,Customer,Ex Customer,Cold,Warm,Hot',
        'remarks' => 'nullable|string'
    ]);
     // 🔍 DEBUG: Check what status is being received
    \Log::info('Follow-up Status Received: ' . $validatedData['status']);

    $contactFollowUp = $contact->followUps()->create([
        'follow_up_date' => $validatedData['follow_up_date'],
        'status' => $validatedData['status'],
        'remarks' => $validatedData['remarks'],
        'user_id' => auth()->id(),
    ]);
    
    // 🔍 DEBUG: Check what was actually saved
    \Log::info('Follow-up Saved Status: ' . $contactFollowUp->status);

    // 1. Create follow-up for the contact
    $contactFollowUp = $contact->followUps()->create([
        'follow_up_date' => $validatedData['follow_up_date'],
        'status' => $validatedData['status'],
        'remarks' => $validatedData['remarks'],
        'user_id' => auth()->id(),
    ]);
    
    // 2. Find the corresponding lead and sync
    if ($contact->lead_id) {
        $lead = \App\Models\Lead::find($contact->lead_id);
        if ($lead) {
            $lead->followUps()->create([
                'follow_up_date' => $validatedData['follow_up_date'],
                'status' => $validatedData['status'],
                'remarks' => $validatedData['remarks'],
                'user_id' => auth()->id(),
            ]);
        }
    }
    
    return redirect()->back()->with('success', 'Follow-up added successfully!');
}
    
  private function authorizeEdit(Contact $contact)
{
    // ⭐ FIX: Define $user first! ⭐
    $user = auth()->user(); 

    // ⭐ ENFORCE GLOBAL PERMISSION CHECK FIRST ⭐
    if (!$user->canEditContact()) {
        // If the general "canEditContact" is explicitly set to false, deny access immediately.
        // This makes the SuperAdmin override the highest authority.
        abort(403, 'Unauthorized action: SuperAdmin restricted contact editing.');
    }
    
    // The previous logic was also defining $isTeamMember and $isTeamMemberContact
    // using the (now correctly defined) $user variable.
    $isTeamMember = $user->role === 3 && $contact->user_id == $user->id; // Although $isTeamMember isn't used below, it's safe here
    $isTeamMemberContact = $user->role === 3 && $user->teamMembers->contains('id', $contact->user_id);
    
    // ⭐ UPDATED AUTHORIZATION LOGIC ⭐
    if ($user->role == 2) return; // SuperAdmin
    if ($user->id === $contact->user_id) return; // Owner
    if ($isTeamMemberContact) return; // Team Leader can edit member's contacts
    
    abort(403, 'Unauthorized action.');
}
  public function import(Request $request)
{
    // ⭐ NEW ENFORCEMENT CHECK: Import Contact ⭐
    if (!Auth::user()->isSuperAdmin() && !Auth::user()->canImportContact()) {
        abort(403, 'Permission denied: Cannot import contacts.');
    }
    
    $request->validate([
        'file' => 'required|mimes:xlsx,csv,txt',
    ]);

    Excel::import(new ContactsImport, $request->file('file'));
    
    // ⭐ NEW: Get import results from session ⭐
    $results = session('import_results', [
        'imported' => 0,
        'skipped' => 0,
        'duplicates' => []
    ]);
    
    // ⭐ NEW: Build success message with duplicate info ⭐
    $successMessage = 'Contacts imported successfully!';
    if ($results['imported'] > 0 || $results['skipped'] > 0) {
        $successMessage = "{$results['imported']} contact(s) imported successfully.";
        
        if ($results['skipped'] > 0) {
            $successMessage .= " {$results['skipped']} contact(s) skipped (duplicates).";
        }
    }
    
    // ⭐ NEW: Store detailed duplicate information for display ⭐
    if (!empty($results['duplicates'])) {
        session()->flash('import_duplicates', $results['duplicates']);
    }
    
    // 🔔 Send notification to current user + all admins and superadmins
    $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
    Notification::send($recipients, new ContactImported($results['imported'], Auth::user()->name));

    return redirect()->route('contacts.page')->with('success', $successMessage);
}

    public function createMultiple()
    {
        return view('contacts.multiple-create');
    }

    public function storeMultiple(Request $request)
    {
        $data = $request->validate([
            'contacts.*.name' => 'required|string|max:255',
            'contacts.*.email' => 'nullable|email',
            'contacts.*.phone' => 'nullable|string|max:20',
            'contacts.*.notes' => 'nullable|string',
            'contacts.*.organization_name' => 'nullable|string',
            'contacts.*.creation_date' => 'nullable|date',
            'contacts.*.location' => 'nullable|string',
            'contacts.*.contact_person' => 'nullable|string',
            'contacts.*.quotation_date' => 'nullable|date',
            'contacts.*.source' => 'nullable|string',
            'contacts.*.sales_agent' => 'nullable|string',
        ]);

        foreach ($data['contacts'] as $contactData) {
            $contactData['user_id'] = auth()->id();
            Contact::create($contactData);
        }

        return redirect()->route('contacts.index')->with('success', 'Contacts added successfully!');
    }

    public function uploadMultiple(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt',
        ]);

        Excel::import(new ContactsImport, $request->file('file'));

        return redirect()->back()->with('success', 'Contacts imported successfully!');
    }

   // In app/Http/Controllers/ContactController.php

public function export($status = 'All')
{
    // ⭐ ENFORCEMENT FIX: CHECK FOR EXPORT PERMISSION ⭐
    if (!Auth::user()->isSuperAdmin() && !Auth::user()->canExportContact()) {
        abort(403, 'Permission denied: You do not have permission to export contacts.');
    }
    
    // The ContactsExport class now correctly accepts the status parameter.
    $fileName = 'contacts_list_' . $status . '_' . now()->format('Ymd_His') . '.xlsx';
    
    // Pass the status to the ContactsExport constructor
    
    // 🔔 Send notification to current user + all admins and superadmins
    $recipients = User::whereIn('role', [1, 2])->orWhere('id', Auth::id())->get()->unique('id');
    Notification::send($recipients, new ContactExported($status, Auth::user()->name));
    
    return Excel::download(new ContactsExport($status), $fileName);
}
    public function convertLeadToContact(Lead $lead)
    {
        try {
            $contact = Contact::create([
                'user_id' => $lead->created_by,
                'name' => $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
                'notes' => $lead->questions . ' ' . $lead->answers,
                'organization_name' => null,
                'creation_date' => $lead->creation_date ?? now(),
                'location' => $lead->city,
                'contact_person' => $lead->contact_person,
                'quotation_date' => $lead->quotation_date,
                'source' => $lead->source,
                'sales_agent' => $lead->sales_agent,
                'extra_data' => $lead->extra_data,
            ]);

            if ($lead->followUps->count() > 0) {
                foreach ($lead->followUps as $followUp) {
                    $followUp->update(['contact_id' => $contact->id, 'lead_id' => null]);
                }
            }

            $lead->delete();

            return redirect()->route('contacts.page')->with('success', 'Lead converted to a contact successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to convert lead: ' . $e->getMessage());
        }
    }
    public function exportOptions()
{
    // Check if the user is authorized to export at all (using the canImportContact proxy we established)
    if (!Auth::user()->isSuperAdmin() && !Auth::user()->canImportContact()) {
        abort(403, 'Permission denied: You do not have permission to view export options.');
    }
    
    $statuses = ['All', 'New', 'Attended', 'Call Later', 'Not Interested', 'Wrong Number', 'Quotation Sent', 'Quotation Received', 'Customer', 'Ex Customer', 'Cold', 'Warm', 'Hot'];

   // In ContactController.php -> exportOptions()
return view('contacts.export-options', compact('statuses'));}
public function exportPage()
{
    $statuses = ['All', 'New', 'Attended', 'Call Later', 'Not Interested', 'Wrong Number', 'Quotation Sent', 'Quotation Received', 'Customer', 'Ex Customer', 'Cold', 'Warm', 'Hot'];
    return view('contacts.export-page', compact('statuses'));
}
public function teamLeaderDashboard()
{
    $user = Auth::user();

    // Get the IDs of the leader and all their team members
    // Assumes the User model has the teamMembers relationship
    $teamMemberIds = $user->teamMembers->pluck('id')->toArray();
    $teamMemberIds[] = $user->id; 

    // Fetch ALL contacts and leads belonging to the team (Leader + Members)
    $allContacts = Contact::whereIn('user_id', $teamMemberIds)->with('latestFollowUp')->latest()->get();
    $allLeads = Lead::whereIn('created_by', $teamMemberIds)->with('latestFollowUp')->latest()->get();

    // --- CATEGORIZATION LOGIC FOR HOT, WARM, COLD (Using team data) ---
    $statusCategories = collect(['Hot', 'Warm', 'Cold']);
    
    $categorizedData = $statusCategories->mapWithKeys(function ($status) use ($allContacts, $allLeads) {
        $contacts = $allContacts->filter(fn($c) => optional($c->latestFollowUp)->status === $status);
        $leads = $allLeads->filter(fn($l) => optional($l->latestFollowUp)->status === $status);
        
        $mappedContacts = $contacts->map(fn($c) => array_merge($c->toArray(), ['type' => 'Contact', 'name' => $c->name, 'latestFollowUpStatus' => optional($c->latestFollowUp)->status, 'id' => $c->id]));
        $mappedLeads = $leads->map(fn($l) => array_merge($l->toArray(), ['type' => 'Lead', 'name' => $l->name, 'latestFollowUpStatus' => optional($l->latestFollowUp)->status, 'id' => $l->id]));
        
        $combined = $mappedContacts->concat($mappedLeads)->sortByDesc('created_at')->values();
        
        return [strtolower($status) => $combined->take(5)];
    });

    $hotItems = $categorizedData['hot'];
    $warmItems = $categorizedData['warm'];
    $coldItems = $categorizedData['cold'];
    // --- END CATEGORIZATION LOGIC ---

    $contactsCount = $allContacts->count();
    $leadsCount = $allLeads->count();
    $recentContacts = $allContacts->take(5);
    $recentLeads = $allLeads->take(5);
    $recentActivities = $user->unreadNotifications()->latest()->take(10)->get();

    $messages = Message::with('sender')->latest()->take(15)->get()->reverse();
    $users = User::where('id', '!=', $user->id)->get(); // Users for chat/list
    
    // Fetching Today's Follow-ups (Team-wide)
    $todayContactFollowUps = FollowUp::whereIn('user_id', $teamMemberIds)
        ->whereDate('follow_up_date', today())
        ->with('contact')
        ->latest()
        ->get();

    $todayLeadFollowUps = LeadFollowUp::whereIn('user_id', $teamMemberIds)
        ->whereDate('follow_up_date', today())
        ->with('lead')
        ->latest()
        ->get();

    $todayFollowUps = $todayContactFollowUps->merge($todayLeadFollowUps);


    return view('dashboard.teamleader', compact(
        'contactsCount',
        'leadsCount',
        'recentContacts',
        'recentLeads',
        'recentActivities',
        'messages',
        'users',
        'todayFollowUps',
        'hotItems',
        'warmItems',
        'coldItems'
    ));
}
// Add these methods to ContactController

/**
 * Import contacts for a specific team member (Team Leader use)
 */
public function importForMember(Request $request, User $member)
{
    $user = Auth::user();
    
    // Verify the user is a Team Leader and this is their team member
    if ($user->role !== 3 || $member->team_leader_id !== $user->id) {
        abort(403, 'Unauthorized: You can only import for your own team members.');
    }
    
    // Check permission
    if (!$user->canImportContact()) {
        abort(403, 'Permission denied: Cannot import contacts.');
    }
    
    $request->validate(['file' => 'required|mimes:xlsx,csv,txt']);
    
    // Store member ID in session temporarily for import process
    session(['import_for_user_id' => $member->id]);
    
    Excel::import(new ContactsImport, $request->file('file'));
    
    // Clear session
    session()->forget('import_for_user_id');
    
    return redirect()->route('teamleader.member.contacts', $member->id)
        ->with('success', "Contacts imported successfully for {$member->name}!");
}

/**
 * Store contact for a specific team member (Team Leader use)
 */
public function storeForMember(Request $request, User $member)
{
    $user = Auth::user();
    
    // Verify the user is a Team Leader and this is their team member
    if ($user->role !== 3 || $member->team_leader_id !== $user->id) {
        abort(403, 'Unauthorized: You can only add contacts for your own team members.');
    }
    
    // Check permission
    if (!$user->canAddContact()) {
        abort(403, 'Permission denied: Cannot add new contacts.');
    }
    
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'alt_phone' => 'nullable|string|max:20',
        'notes' => 'nullable|string',
        'organization_name' => 'nullable|string|max:255',
        'creation_date' => 'nullable|date',
        'location' => 'nullable|in:Kozhikode,Alappuzha,Ernakulam,Idukki,Kannur,Kasaragod,Kollam,Kottayam,Malappuram,Palakkad,Pathanamthitta,Thiruvananthapuram,Thrissur,Wayanad', // ⭐ UPDATED
        'contact_person' => 'nullable|string|max:255',
        'quotation_date' => 'nullable|date',
        'source' => 'nullable|string|max:255',
        'sales_agent' => 'nullable|string|max:255',
    ]);
    
    $source = $request->input('source');

    Contact::create([
        'user_id' => $member->id, // ⭐ Assign to team member, not Team Leader
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'phone' => $validatedData['phone'],
        'alt_phone' => $validatedData['alt_phone'],
        'notes' => $validatedData['notes'],
        'organization_name' => $validatedData['organization_name'],
        'creation_date' => $validatedData['creation_date'] ?? now(),
        'location' => $validatedData['location'],
        'contact_person' => $validatedData['contact_person'],
        'quotation_date' => $validatedData['quotation_date'],
        'source' => $validatedData['source'],
        'sales_agent' => $validatedData['sales_agent'],
        'extra_data' => null,
    ]);

    return redirect()->route('teamleader.member.contacts', $member->id)
        ->with('success', "Contact added successfully for {$member->name}.");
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
        'contact_ids' => 'required|array',
        'contact_ids.*' => 'integer|exists:contacts,id'
    ]);
    
    try {
        $deletedCount = Contact::whereIn('id', $validated['contact_ids'])->delete();
        
        return response()->json([
            'success' => true,
            'message' => "{$deletedCount} contact(s) deleted successfully."
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while deleting contacts: ' . $e->getMessage()
        ], 500);
    }
}
public function downloadReport(Request $request)
{
    $date = $request->get('date', now()->format('Y-m-d'));
    return \Excel::download(new \App\Exports\DashboardReportExport($date, $date), 'Daily_Work_Report.xlsx');
}
}