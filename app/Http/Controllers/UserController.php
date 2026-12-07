<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class UserController extends Controller
{
    public function index()
    {
        // Fetch all users except the current SuperAdmin
        $users = User::with('teamLeader') // ⭐ Eager load team leader
                     ->where('id', '!=', Auth::id())
                     ->orderBy('role', 'desc')
                     ->orderBy('name', 'asc')
                     ->get();

        // ⭐ Get all Team Leaders for assignment dropdown
        $teamLeaders = User::where('role', 3)->orderBy('name')->get();

        return view('superadmin.user-control', compact('users', 'teamLeaders'));
    }

    public function destroy(User $user)
    {
        if (Auth::user()->role !== 2) {
            abort(403, 'Permission denied. Only SuperAdmins can delete user accounts.');
        }

        if (Auth::id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // ⭐ Check if user is a Team Leader with team members
        if ($user->isTeamLeader() && $user->teamMembers()->count() > 0) {
            return back()->with('error', 'Cannot delete Team Leader with assigned team members. Please reassign them first.');
        }

        try {
            $user->delete();
            return back()->with('success', 'User account deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }

    public function create()
    {
        if (auth()->user()->role !== 2) {
            abort(403, 'Unauthorized');
        }

        // ⭐ Get all Team Leaders for assignment dropdown
        $teamLeaders = User::where('role', 3)->orderBy('name')->get();

        return view('superadmin.user-create', compact('teamLeaders'));
    }

   public function store(Request $request)
{
    // Enforce SuperAdmin access
    if (auth()->user()->role !== 2) {
        abort(403, 'Unauthorized');
    }
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        // ⭐ UPDATED: Allow roles 0, 1, 3, and 4 (HR) ⭐
        'role' => 'required|integer|in:0,1,3,4', 
    ]);
    User::create([
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'password' => Hash::make($validatedData['password']),
        'role' => $validatedData['role'],
        'email_verified_at' => now(), // Assume creation by admin implies verification
    ]);
    return redirect()->route('users.control')->with('success', 'New user account created successfully.');
}

  public function updateRole(Request $request, User $user)
{
    // 1. Enforce SuperAdmin access
    if (auth()->user()->role !== 2) {
        return response()->json(['error' => 'Unauthorized action.'], 403);
    }
    // 2. Prevent SuperAdmin from changing their own role
    if (Auth::id() === $user->id) {
        return response()->json(['error' => 'You cannot change your own role.'], 400);
    }
    $validatedData = $request->validate([
        // ⭐ UPDATED: Allow roles 0, 1, 2, 3, and 4 (HR) ⭐
        'role' => 'required|integer|in:0,1,2,3,4',
    ]);
    // 3. Update the role
    $user->role = $validatedData['role'];
    $user->save();
    return response()->json(['success' => true, 'new_role' => $user->role, 'message' => "Role updated to {$user->role} successfully."], 200);
}


    /**
     * ⭐ NEW: Update team leader assignment
     */
    public function updateTeamLeader(Request $request, User $user)
    {
        if (auth()->user()->role !== 2) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
        }

        $validatedData = $request->validate([
            'team_leader_id' => 'nullable|exists:users,id',
        ]);

        // Validate the selected user is actually a Team Leader
        if ($validatedData['team_leader_id']) {
            $teamLeader = User::find($validatedData['team_leader_id']);
            if (!$teamLeader || !$teamLeader->isTeamLeader()) {
                return response()->json(['error' => 'Selected user is not a Team Leader.'], 400);
            }
        }

        $user->team_leader_id = $validatedData['team_leader_id'];
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Team Leader assignment updated successfully.'
        ], 200);
    }
    public function showTeamManagement()
{
    // 1. Enforce SuperAdmin access (assuming only SuperAdmin can manage teams globally)
    if (auth()->user()->role !== 2) {
        abort(403, 'Unauthorized action.');
    }

    // ⭐ Placeholder Data Fetching (You may need to adjust this based on your User model relations) ⭐
    
    // Fetch all users who are Team Leaders (Role 3)
    $teamLeaders = \App\Models\User::where('role', 3)
                                    ->with('teamMembers') // Assuming you have this relationship
                                    ->get();

    // Fetch all users who are not SuperAdmin/Admin/Team Leader AND don't have a team_leader_id set.
    // This is the pool of users available to be assigned to a team.
    $unassignedUsers = \App\Models\User::where('role', 0) // Basic User role
                                        ->whereNull('team_leader_id')
                                        ->where('id', '!=', auth()->id()) // Exclude current user
                                        ->get();

    return view('superadmin.team-management', compact('teamLeaders', 'unassignedUsers'));
}
public function assignTeamLeader(Request $request, User $user)
{
    // 1. Enforce SuperAdmin access
    if (auth()->user()->role !== 2) {
        return response()->json(['error' => 'Unauthorized action.'], 403);
    }
    
    // 2. Validate the request
    $validated = $request->validate([
        // team_leader_id can be null (for unassigning) or must be a valid User ID with role 3
        'team_leader_id' => 'nullable|exists:users,id', 
    ]);

    $leaderId = $validated['team_leader_id'];

    // If a leader is selected, ensure they are actually a Team Leader (role 3)
    if ($leaderId) {
        $leader = User::find($leaderId);
        if ($leader->role != 3) {
            return back()->with('error', 'The assigned user must be a Team Leader.');
        }
    }
    
    // 3. Prevent assigning a user to themselves or changing the role of a leader/admin
    if ($user->role !== 0) {
         return back()->with('error', 'Only basic users (Role 0) can be assigned to a team.');
    }

    // 4. Update the user's team_leader_id
    $user->team_leader_id = $leaderId;
    $user->save();

    $message = $leaderId 
        ? "User **{$user->name}** assigned to Team Leader **{$leader->name}** successfully." 
        : "User **{$user->name}** unassigned from their team successfully.";

    return back()->with('success', $message);
}
public function showTeamMembers()
    {
        $user = Auth::user();

        // Allow both SuperAdmin (2) and Team Leader (3)
        if (!in_array($user->role, [2, 3])) {
             abort(403, 'Unauthorized access: Only SuperAdmins and Team Leaders can view this page.');
        }
        
        // For SuperAdmin: show all team leaders and their members (optional enhancement)
        // For Team Leader: show their team members
        if ($user->role === 3) {
            $teamMembers = $user->teamMembers()->orderBy('name')->get();
            $leaderName = $user->name;
            $teamMemberIds = $teamMembers->pluck('id')->toArray();
        } else {
            // SuperAdmin can see this as well, but we'll just show empty for now
            $teamMembers = collect(); // Empty collection
            $leaderName = $user->name;
            $teamMemberIds = [];
        }
        
      // --- CHART 1: Team Status Distribution (Pie Chart) ---
    // Includes counts from both Contacts and Leads for the whole team
    $statuses = ['Hot', 'Warm', 'Cold', 'Customer', 'Ex Customer', 'New'];
    $pieLabels = $statuses;
    $pieData = [];
    
    foreach ($statuses as $status) {
        $count = \App\Models\Contact::whereIn('user_id', $teamMemberIds)
                    ->whereHas('latestFollowUp', fn($q) => $q->where('status', $status))->count() +
                 \App\Models\Lead::whereIn('created_by', $teamMemberIds)
                    ->whereHas('latestFollowUp', fn($q) => $q->where('status', $status))->count();
        $pieData[] = $count;
    }

    // --- CHART 2: Member Wise Performance (Bar Chart) ---
    $userLabels = [];
    $userData = [];
    
    // Include the Leader and all Members in the comparison
    $performanceNodes = collect([$user])->concat($teamMembers);

    foreach ($performanceNodes as $node) {
        $totalAssets = \App\Models\Contact::where('user_id', $node->id)->count() + 
                       \App\Models\Lead::where('created_by', $node->id)->count();
        
        $userLabels[] = $node->name;
        $userData[] = $totalAssets;
    }

    return view('teamleader.members-index', compact(
        'teamMembers', 
        'leaderName', 
        'pieLabels', 
        'pieData', 
        'userLabels', 
        'userData'
    ));
}
   public function showMemberLeads(User $member, Request $request) // ⭐ MODIFIED SIGNATURE ⭐
{
    $user = Auth::user();
    
    // Verify the current user is the team leader of this member
    if ($user->role !== 3 || $member->team_leader_id !== $user->id) {
        abort(403, 'Unauthorized: You can only view leads of your own team members.');
    }
    
    // Start the query, filtered by the member's ID
    $query = \App\Models\Lead::where('created_by', $member->id)
        ->with('latestFollowUp')
        ->latest();

    // --- APPLY SEARCH FILTER ---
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

    // --- APPLY STATUS FILTERS ---
    $statusFilters = [];
    
    // Check Operational Status (e.g., Attended, Rescheduled) using 'status'
    if ($request->filled('status') && $request->status !== 'All') {
        $statusFilters[] = $request->status;
    }
    // Check Temperature Status (e.g., Warm, Hot, Cold) using 'sales_status'
    if ($request->filled('sales_status') && $request->sales_status !== 'All') {
        $statusFilters[] = $request->sales_status;
    }

    if (!empty($statusFilters)) {
        // Apply the filter on the latestFollowUp relationship
        $query->whereHas('latestFollowUp', function ($q) use ($statusFilters) {
            $q->whereIn('status', $statusFilters);
        });
    }

    // --- APPLY PAGINATION ---
    // Note: The Blade file uses 'perPage' for its select input
    $perPage = (int) $request->input('perPage', 15);
    
    $leads = $query->paginate($perPage)->withQueryString();
    
    return view('teamleader.member-leads', [
        'member' => $member,
        'leads' => $leads,
        'leaderName' => $user->name
    ]);
}


public function showMemberContacts(User $member, Request $request) // ⭐ ADD Request $request ⭐
{
    $user = Auth::user();
    
    // Verify the current user is the team leader of this member
    if ($user->role !== 3 || $member->team_leader_id !== $user->id) {
        abort(403, 'Unauthorized: You can only view contacts of your own team members.');
    }
    
    // Fetch contacts belonging to this team member
    $query = \App\Models\Contact::where('user_id', $member->id)
        ->with('latestFollowUp')
        ->latest();

    // ⭐ APPLY FILTERING LOGIC ⭐
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%")
                ->orWhere('phone', 'like', "%{$searchTerm}%");
        });
    }
// ⭐ DATE RANGE FILTERS (NEW) ⭐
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
    
    $statusFilters = [];
    if ($request->filled('status') && $request->status !== 'All') {
        $statusFilters[] = $request->status;
    }
    if ($request->filled('sales_status') && $request->sales_status !== 'All') {
        $statusFilters[] = $request->sales_status;
    }

    if (!empty($statusFilters)) {
        $query->whereHas('latestFollowUp', function ($q) use ($statusFilters) {
            $q->whereIn('status', $statusFilters);
        });
    }

    // ⭐ APPLY PER PAGE LOGIC ⭐
    $perPage = (int) $request->input('perPage', 15); // Use 15 as default or whatever the view requests
    
    $contacts = $query->paginate($perPage)->withQueryString();
    
    return view('teamleader.member-contacts', [
        'member' => $member,
        'contacts' => $contacts,
        'leaderName' => $user->name
    ]);
}
public function showAssetDivider()
{
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Please login to access this page.');
    }

    $user = Auth::user();

    // Check permission
    if ($user->role === 3 && !$this->checkAssetPermission('can_divide_assets')) {
        abort(403, 'You do not have permission to divide assets. Please contact your administrator.');
    }

    // Verify user is a Team Leader
    if ($user->role !== 3) {
        abort(403, 'Unauthorized action: Only Team Leaders can access this page.');
    }

    // 1. Fetch the Team Leader's own leads and contacts
    $leaderContacts = \App\Models\Contact::where('user_id', $user->id)->latest()->get();
    $leaderLeads = \App\Models\Lead::where('created_by', $user->id)->latest()->get();

    // 2. Fetch the assignable team members (excluding the leader itself)
    $teamMembers = $user->teamMembers()->where('id', '!=', $user->id)->get();

    return view('teamleader.asset-divider', compact('leaderContacts', 'leaderLeads', 'teamMembers'));
}

/**
 * Handles the logic for assigning (dividing) assets to team members.
 */
public function assignAssets(Request $request)
{
    $user = Auth::user();
    
    // Check permission
    if ($user->role === 3 && !$this->checkAssetPermission('can_divide_assets')) {
        abort(403, 'You do not have permission to divide assets.');
    }

    if ($user->role !== 3) {
        abort(403, 'Unauthorized action.');
    }

    $validated = $request->validate([
        'asset_type' => 'required|in:contact,lead',
        'asset_ids' => 'required|array',
        'asset_ids.*' => 'integer|exists:App\Models\Contact,id', // Loosely check contacts/leads table ID
        'new_user_id' => 'required|exists:users,id',
    ]);
    
    $assetType = $validated['asset_type'];
    $assetIds = $validated['asset_ids'];
    $newUserId = $validated['new_user_id'];
    $leaderId = Auth::id();

    // Verify the new user is a member of the current team leader
    $isTeamMember = Auth::user()->teamMembers()->where('id', $newUserId)->exists();
    if (!$isTeamMember) {
        return back()->with('error', 'Cannot assign assets: The selected user is not in your team.');
    }

    if ($assetType === 'contact') {
        // Transfer ownership of selected contacts
        $count = \App\Models\Contact::whereIn('id', $assetIds)
            ->where('user_id', $leaderId) // Only allow transfer of the leader's own assets
            ->update(['user_id' => $newUserId]);
        $message = "Successfully assigned $count contact(s) to team member.";

    } elseif ($assetType === 'lead') {
        // Transfer ownership of selected leads
        $count = \App\Models\Lead::whereIn('id', $assetIds)
            ->where('created_by', $leaderId) // Only allow transfer of the leader's own assets
            ->update(['created_by' => $newUserId]);
        $message = "Successfully assigned $count lead(s) to team member.";
    }

    return redirect()->route('teamleader.assets.divide')->with('success', $message);
}
public function showTransferAssets()
{
    $user = Auth::user();
    
    // Check permission
    if ($user->role === 3 && !$this->checkAssetPermission('can_transfer_assets')) {
        abort(403, 'You do not have permission to transfer assets. Please contact your administrator.');
    }
    
    // Only SuperAdmin and Team Leaders can access
    if (!in_array($user->role, [2, 3])) {
        abort(403, 'Unauthorized: Only SuperAdmins and Team Leaders can transfer assets.');
    }
    
    // Get available users based on role
    if ($user->role === 2) {
        // SuperAdmin sees all users except themselves
        $availableUsers = User::where('id', '!=', $user->id)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);
    } else {
        // Team Leader sees themselves and their team members
        $teamMemberIds = $user->teamMembers->pluck('id')->toArray();
        $teamMemberIds[] = $user->id;
        
        $availableUsers = User::whereIn('id', $teamMemberIds)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);
    }
    
    return view('teamleader.transfer-assets', compact('availableUsers'));
}

/**
 * Execute the asset transfer
 */
public function executeTransfer(Request $request)
{
    $user = Auth::user();
    
    // Check permission
    if ($user->role === 3 && !$this->checkAssetPermission('can_transfer_assets')) {
        abort(403, 'You do not have permission to transfer assets.');
    }
    
    // Verify authorization
    if (!in_array($user->role, [2, 3])) {
        abort(403, 'Unauthorized: Only SuperAdmins and Team Leaders can transfer assets.');
    }
    
    $validated = $request->validate([
        'source_user_id' => 'required|exists:users,id',
        'destination_user_id' => 'required|exists:users,id|different:source_user_id',
        'contact_ids' => 'nullable|array',
        'contact_ids.*' => 'integer|exists:contacts,id',
        'lead_ids' => 'nullable|array',
        'lead_ids.*' => 'integer|exists:leads,id',
    ]);
    
    $sourceUserId = $validated['source_user_id'];
    $destinationUserId = $validated['destination_user_id'];
    
    // Verify the user has permission to transfer from source user
    if ($user->role === 3) {
        // Team Leader can only transfer from themselves or their team members
        $allowedUserIds = $user->teamMembers->pluck('id')->toArray();
        $allowedUserIds[] = $user->id;
        
        if (!in_array($sourceUserId, $allowedUserIds) || !in_array($destinationUserId, $allowedUserIds)) {
            abort(403, 'Unauthorized: You can only transfer assets within your team.');
        }
    }
    
    $contactIds = $validated['contact_ids'] ?? [];
    $leadIds = $validated['lead_ids'] ?? [];
    
    // Ensure at least one asset is selected
    if (empty($contactIds) && empty($leadIds)) {
        return back()->withErrors(['error' => 'Please select at least one contact or lead to transfer.']);
    }
    
    $transferredContacts = 0;
    $transferredLeads = 0;
    
    try {
        \DB::beginTransaction();
        
        // Transfer Contacts
        if (!empty($contactIds)) {
            $transferredContacts = \App\Models\Contact::whereIn('id', $contactIds)
                ->where('user_id', $sourceUserId)
                ->update(['user_id' => $destinationUserId]);
        }
        
        // Transfer Leads
        if (!empty($leadIds)) {
            $transferredLeads = \App\Models\Lead::whereIn('id', $leadIds)
                ->where('created_by', $sourceUserId)
                ->update(['created_by' => $destinationUserId]);
        }
        
        \DB::commit();
        
        $sourceUser = User::find($sourceUserId);
        $destinationUser = User::find($destinationUserId);
        
        $message = "Successfully transferred {$transferredContacts} contact(s) and {$transferredLeads} lead(s) from {$sourceUser->name} to {$destinationUser->name}.";
        
        return redirect()->route('assets.transfer')->with('success', $message);
        
    } catch (\Exception $e) {
        \DB::rollBack();
        \Log::error('Asset transfer failed: ' . $e->getMessage());
        
        return back()->withErrors(['error' => 'Transfer failed: ' . $e->getMessage()]);
    }
}

/**
 * API endpoint to get user's contacts and leads (for AJAX)
 */
public function getUserAssets($userId)
{
    $user = Auth::user();
    
    // Verify authorization
    if (!in_array($user->role, [2, 3])) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }
    
    // Team Leaders can only access their own or team members' data
    if ($user->role === 3) {
        $allowedUserIds = $user->teamMembers->pluck('id')->toArray();
        $allowedUserIds[] = $user->id;
        
        if (!in_array($userId, $allowedUserIds)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
    }
    
    $contacts = \App\Models\Contact::where('user_id', $userId)
        ->select('id', 'name', 'email', 'phone')
        ->orderBy('name')
        ->get();
    
    $leads = \App\Models\Lead::where('created_by', $userId)
        ->select('id', 'name', 'email', 'phone', 'city')
        ->orderBy('name')
        ->get();
    
    return response()->json([
        'contacts' => $contacts,
        'leads' => $leads
    ]);
}
private function checkAssetPermission(string $permission): bool
{
    $user = Auth::user();
    
    // SuperAdmin always has access
    if ($user->role === 2) {
        return true;
    }
    
    // Check override for Team Leaders
    if ($user->role === 3) {
        $override = $user->accessOverrides;
        if ($override) {
            return $override->$permission ?? true;
        }
        return true; // Default to allowed if no override
    }
    
    return false;
}
public function changePassword(Request $request, User $user)
{
    // 1. Enforce SuperAdmin access
    if (auth()->user()->role !== 2) {
        return response()->json(['error' => 'Unauthorized action.'], 403);
    }
    
    // 2. Prevent changing own password through this method
    if (Auth::id() === $user->id) {
        return response()->json(['error' => 'You cannot change your own password here. Use profile settings.'], 400);
    }
    
    // 3. Validate the password
    $validatedData = $request->validate([
        'password' => 'required|string|min:8|confirmed',
    ]);
    
    try {
        // 4. Update the password
        $user->password = Hash::make($validatedData['password']);
        $user->save();
        
        return response()->json([
            'success' => true,
            'message' => "Password changed successfully for {$user->name}"
        ], 200);
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Failed to change password: ' . $e->getMessage()
        ], 500);
    }
}
}