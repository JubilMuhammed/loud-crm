<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\User; 
use App\Models\LeadFollowUp;
use App\Imports\LeadsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\ContactController; // For any redirects or shared logic
use App\Http\Controllers\LeadToContactController; // For the convert method if used
use Carbon\Carbon;


class LeadController extends Controller
{
    /**
     * Display a listing of the leads.
     */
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

        // ⭐ UPDATED: Pass $allUsers to the view ⭐
        return view('leads.index', compact('leads', 'allUsers'));
    }

    /**
     * Show the form for creating a new lead.
     */
    public function create()
    {
        return view('leads.create');
    }

    /**
     * Store a newly created lead and a corresponding contact.
     */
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
    
    // 1. Create the lead record
    $lead = Lead::create(array_merge($validatedData, ['created_by' => Auth::id()]));
    
    // ⭐ FIXED: Create initial follow-up with the ACTUAL selected status ⭐
    if ($request->filled('follow_up_date') && $request->filled('follow_up_status')) {
        // Use the status directly from the form
        $lead->followUps()->create([
            'follow_up_date' => $request->follow_up_date,
            'status' => $request->follow_up_status, // ← DIRECT STATUS, NO NORMALIZATION
            'remarks' => $request->follow_up_remarks,
            'user_id' => auth()->id(),
        ]);
    } else {
        // Create default follow-up with "New" status
        $lead->followUps()->create([
            'follow_up_date' => now()->toDateString(),
            'status' => 'New',
            'remarks' => 'Initial lead creation',
            'user_id' => auth()->id(),
        ]);
    }
    
    // 2. Create a new contact and link it to the lead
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
    
    // ⭐ CREATE CORRESPONDING CONTACT FOLLOW-UP ⭐
    if ($request->filled('follow_up_date') && $request->filled('follow_up_status')) {
        $contact->followUps()->create([
            'follow_up_date' => $request->follow_up_date,
            'status' => $request->follow_up_status, // ← DIRECT STATUS
            'remarks' => $request->follow_up_remarks,
            'user_id' => auth()->id(),
        ]);
    } else {
        $contact->followUps()->create([
            'follow_up_date' => now()->toDateString(),
            'status' => 'New',
            'remarks' => 'Initial contact creation from lead',
            'user_id' => auth()->id(),
        ]);
    }

    return redirect()->route('leads.index')->with('success', 'Lead and corresponding contact added successfully.');
}

    /**
     * Display the specified lead.
     */
    public function show(Lead $lead)
    {
        return view('leads.show', compact('lead'));
    }

    /**
     * Show the form for editing the specified lead.
     */
   public function edit(Lead $lead)
{
    // ⭐ CORRECTED: Define $user first ⭐
    $user = auth()->user(); 
    
    // Enforce global permission check
    if (!$user->canEditLead()) {
        abort(403, 'Permission denied: Editing leads is restricted.');
    }

    $isTeamMemberLead = $user->role === 3 && $user->teamMembers->contains('id', $lead->created_by);
    
    // UPDATED AUTHORIZATION LOGIC for Edit
    if ($user->role !== 2 && $user->role !== 1 && $user->id !== $lead->created_by && !$isTeamMemberLead) {
        abort(403, 'Unauthorized action.');
    }
    
    return view('leads.edit', compact('lead'));
}

    /**
     * Update the specified lead in storage.
     */
    public function update(Request $request, Lead $lead)
    {
 // ⭐ CORRECTED: Define $user first ⭐
    $user = auth()->user(); 
    
    // Enforce global permission check
    if (!$user->canEditLead()) {
        abort(403, 'Permission denied: Updating leads is restricted.');
    }

    $isTeamMemberLead = $user->role === 3 && $user->teamMembers->contains('id', $lead->created_by);
    
    // UPDATED AUTHORIZATION LOGIC for Update (Ownership checks after global lock)
    if ($user->role !== 2 && $user->role !== 1 && $user->id !== $lead->created_by && !$isTeamMemberLead) {
        abort(403, 'Unauthorized action: You can only update your own or team members\' leads.');
    }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'alt_phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // ⭐ NEW
            'city' => 'nullable|in:Kozhikode,Alappuzha,Ernakulam,Idukki,Kannur,Kasaragod,Kollam,Kottayam,Malappuram,Palakkad,Pathanamthitta,Thiruvananthapuram,Thrissur,Wayanad', // ⭐ UPDATED
            'questions' => 'nullable|string',
            'answers' => 'nullable|string',
            'status' => 'required|in:New,Attended,Call Later,Not Interested,Wrong Number,Registered,Cold,Warm,Hot',
            'creation_date' => 'nullable|date',
            'quotation_date' => 'nullable|date',
            'contact_person' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:255',
            'sales_agent' => 'nullable|string|max:255',
            'extra_data' => 'nullable|array',
        ]);
         // ⭐ HANDLE IMAGE UPLOAD ⭐
 if ($request->hasFile('image')) {
    $image = $request->file('image');
    $imageName = time() . '_' . $image->getClientOriginalName();
    $image->move(public_path('uploads/leads'), $imageName);
    $imagePath = 'uploads/leads/' . $imageName;
}
        $updatedExtraData = $lead->extra_data ?? [];
        if (isset($validatedData['extra_data'])) {
            $updatedExtraData = array_merge($updatedExtraData, $validatedData['extra_data']);
        }
        
        $lead->update(array_merge($validatedData, ['extra_data' => $updatedExtraData]));

        return redirect()->route('leads.index')->with('success', 'Lead updated successfully.');
    }
    
    /**
     * Remove the specified lead from storage.
     */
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

    $lead->delete();
    return back()->with('success', 'Lead deleted successfully.');
}

    /**
     * Handle Excel import for leads.
     */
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
    $successMessage = 'Leads imported successfully!';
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
    
    
    // ⭐ FIX: Redirect based on user role with proper scope ⭐
    $user = Auth::user();
    
    // Team Leaders should be redirected to their self-scoped view
    if ($user->role === 3) {
        return redirect()->route('leads.index', ['scope' => 'self'])
            ->with('success', 'Leads imported successfully!');
    }
    
    // For other roles (Admin, SuperAdmin, Standard User), redirect normally
    return redirect()->route('leads.index')
        ->with('success', 'Leads imported successfully!');
}

    /**
     * Store a new follow-up for a lead.
     */
    public function storeFollowUp(Request $request, Lead $lead)
    {
        $validatedData = $request->validate([
            'follow_up_date' => 'required|date',
            'status' => 'required|in:New,Attended,Call Later,Not Interested,Wrong Number,Registered,Cold,Warm,Hot',
            'remarks' => 'nullable|string'
        ]);

        $lead->followUps()->create($validatedData);

        return back()->with('success', 'Follow-up added successfully!');
    }

    /**
     * Store a new lead from an external API (e.g., Make.com).
     */
    public function storeFromApi(Request $request)
    {
        \Log::info('Payload received from Make.com:', $request->all());

        // This validator needs to be separate from the create logic below
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:255',
            'questions' => 'nullable',
            'answers' => 'nullable',
        ]);
        
        if ($validator->fails()) {
            \Log::error('Validation Failed', $validator->errors()->toArray());
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        // The 'created_by' column should be added here
        $lead = Lead::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'city' => $data['city'] ?? null,
            'questions' => isset($data['questions'])
                ? (is_array($data['questions']) ? json_encode($data['questions']) : $data['questions'])
                : null,
            'answers' => isset($data['answers'])
                ? (is_array($data['answers']) ? json_encode($data['answers']) : $data['answers'])
                : null,
            'is_fetched' => true,
            'created_by' => Auth::id() ?? null, // Correctly set the created_by field
        ]);

        return response()->json(['message' => 'Lead created successfully', 'lead' => $lead], 201);
    }
    
    /**
     * Show the access page for a lead.
     */
    public function accessPage(Lead $lead)
    {
        $users = \App\Models\User::whereIn('role', [0, 1])->get();
        return view('leads.access', compact('lead', 'users'));
    }

    /**
     * Assign users access to a lead (many-to-many).
     */
    public function assignAccess(Request $request, Lead $lead)
    {
        $request->validate([
            'users' => 'array',
            'users.*' => 'exists:users,id',
        ]);

        // sync keeps only the selected users, removes others
        $lead->allowedUsers()->sync($request->users ?? []);

        return back()->with('success', 'Access updated successfully.');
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
        'status' => 'nullable|in:New,Attended,Call Later,Not Interested,Wrong Number,Registered,Cold,Warm,Hot',
        'creation_date' => 'nullable|date',
        'quotation_date' => 'nullable|date',
        'contact_person' => 'nullable|string|max:255',
        'source' => 'nullable|string|max:255',
        'sales_agent' => 'nullable|string|max:255',
    ]);
    
    $validatedData['status'] = $validatedData['status'] ?? 'New';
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