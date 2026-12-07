<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\LeadFollowUpController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadToContactController; // Add this line
use App\Http\Controllers\SuperAdminSettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HRController;
use App\Models\CVDocument;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\SuperAdminHRController;
use App\Http\Controllers\FacebookWebhookController;
use App\Http\Controllers\ReportController;

use App\Models\Contact;

// ─── Facebook Lead Ads Webhook (no auth — must be public) ────────────────────
Route::get('/facebook/webhook',  [FacebookWebhookController::class, 'verify']);
Route::post('/facebook/webhook', [FacebookWebhookController::class, 'handle']);
// ─────────────────────────────────────────────────────────────────────────────

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Settings
    Route::get('/settings', function() {
        return view('profile.settings', ['user' => auth()->user()]);
    })->name('settings.index');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    
    // Contacts & Followups
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/create', [ContactController::class, 'create'])->name('contacts.create');
    Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
    Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');
    Route::post('/contacts/{contact}/followup', [ContactController::class, 'addFollowUp'])->name('contacts.followup');
    Route::get('/contacts/{contact}/edit', [ContactController::class, 'edit'])->name('contacts.edit');
    Route::put('/contacts/{contact}', [ContactController::class, 'update'])->name('contacts.update');
    Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');

    
Route::post('/contacts/import', [ContactController::class, 'import'])->name('contacts.import');
Route::get('/contacts/multiple/create', [ContactController::class, 'createMultiple'])->name('contacts.multiple.create');
Route::post('/contacts/multiple/store', [ContactController::class, 'storeMultiple'])->name('contacts.multiple.store');

    Route::post('/followups/store', [FollowUpController::class, 'store'])->name('followups.store');
    Route::delete('/followups/{id}', [FollowUpController::class, 'destroy'])->name('followups.destroy');

    // DASHBOARD Routes
Route::group(['middleware' => ['auth', 'role:0|3']], function () {
        Route::get('/user/dashboard', [ContactController::class, 'userDashboard'])->name('user.dashboard');
    });


   Route::middleware(['auth', 'role:1'])->group(function () {
    Route::get('/admin/dashboard', [ContactController::class, 'adminDashboard'])->name('admin.dashboard');
});

   Route::middleware(['auth', 'role:2'])->group(function () {
    Route::get('/superadmin/dashboard', [ContactController::class, 'superAdminDashboard'])
         ->name('superadmin.dashboard');
});

});
// In routes/web.php, replace the existing route::get('/dashboard', function () { ... }) block

route::get('/dashboard', function () {
    $user = Auth::user();
    
    if ($user->role == 4) { 
        dd('Redirecting to HR dashboard', route('hr.dashboard')); // Debug line
        return redirect()->route('hr.dashboard'); 
    }
    
    // 2. Standard User/Team Leader REDIRECT (Roles 0, 3)
    if ($user->role == 0 || $user->role == 3) { 
        return redirect()->route('user.dashboard');
    } 
    
    // 3. Admin REDIRECT (Role 1)
    elseif ($user->role == 1) {
        return redirect()->route('admin.dashboard');
    } 
    
    // 4. SuperAdmin REDIRECT (Role 2)
    elseif ($user->role == 2) {
        return redirect()->route('superadmin.dashboard');
    }

    abort(403);
})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [ContactController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/user', [ContactController::class, 'userDashboard'])->name('user.dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('contacts', ContactController::class)->only(['store', 'index']);
    Route::post('/followups', [FollowUpController::class, 'store'])->name('followups.store');
});
Route::middleware(['auth'])->group(function () {
    Route::resource('contacts', ContactController::class);
    Route::post('contacts/{contact}/followup', [FollowUpController::class, 'store'])->name('contacts.followup');
});
Route::get('/export-contacts', [ContactController::class, 'exportContacts'])->name('export.contacts');
Route::get('/followups/export/excel', [FollowUpController::class, 'exportExcel'])->name('followups.export.excel');
Route::get('/followups/export/pdf', [FollowUpController::class, 'exportPDF'])->name('followups.export.pdf');
Route::get('/contacts/export', [ContactController::class, 'export'])->name('contacts.export');

Route::resource('contacts', ContactController::class);
Route::get('/followups/create/{contact}', [FollowUpController::class, 'create'])->name('followups.create');
Route::resource('followups', FollowUpController::class);
Route::resource('leads', LeadController::class)->middleware('auth');
Route::middleware(['auth'])->group(function () {
    Route::resource('leads', LeadController::class)->only(['index', 'create', 'store']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
});
use App\Http\Controllers\LeadViewController;

Route::get('/leads', [LeadViewController::class, 'index'])->name('leads.index');
Route::post('/leads/{lead}/follow-up', [LeadFollowUpController::class, 'store'])->name('leads.follow-up.store');
Route::post('/leads/clear-activities', function (Request $request) {
    $cleared = session()->get('cleared_followup_ids', []);
    $latest = \App\Models\LeadFollowUp::latest()->take(10)->pluck('id')->toArray();
    session()->put('cleared_followup_ids', array_unique(array_merge($cleared, $latest)));
    return back();
})->name('leads.clear-activities');


Route::get('/leads/create', [LeadController::class, 'create'])->name('leads.create');
Route::post('/leads/store', [LeadController::class, 'store'])->name('leads.store');
Route::get('/notifications/mark-all-read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return back();
})->name('notifications.markAllAsRead');

Route::get('/notifications/all', function () {
    $notifications = auth()->user()->notifications()->latest()->paginate(20);
    return view('notifications.all', compact('notifications'));
})->name('notifications.all');
Route::get('/contacts-page', function () {
    return view('contacts.cont');
})->name('contacts.page');
Route::get('/contacts-page', [ContactController::class, 'contPage'])->name('contacts.page');



// Mark a single notification as read
Route::post('/notifications/{id}/mark', function ($id) {
    $notification = auth()->user()->notifications()->findOrFail($id);
    $notification->markAsRead();
    return back()->with('success', 'Notification marked as read');
})->name('notifications.markSingle');

// Mark all notifications as read
Route::post('/notifications/mark-all', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return back();
})->name('notifications.markAll');


Route::get('/notifications/mark', function () {
    $user = Auth::user();
    $user->unreadNotifications->markAsRead();
    return back();
})->name('notifications.mark');


Route::get('/notifications/mark-all-as-read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return back();
})->name('notifications.markAllAsRead');

// Clear all notifications (delete from database)
Route::delete('/notifications/clear-all', function () {
    auth()->user()->notifications()->delete();
    return back()->with('success', 'All notifications cleared');
})->name('notifications.clearAll');



Route::get('/activities', [App\Http\Controllers\ActivityController::class, 'index'])->name('activities.index');

Route::middleware('auth')->group(function () {
    Route::get('/chat', [MessageController::class, 'index'])->name('chat.index');
    Route::post('/chat/send', [MessageController::class, 'store'])->name('chat.send');
});
Route::post('/messages/mark-all-read', [MessageController::class, 'markAllAsRead'])->name('messages.markAllAsRead');
Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
Route::post('/contacts/{contact}/follow-up', [ContactController::class, 'storeFollowUp'])->name('contacts.follow-up.store');
Route::post('/followups/store', [FollowUpController::class, 'store'])->name('followups.store');
Route::get('/dashboard/superadmin', [ContactController::class, 'superAdminDashboard'])->name('superadmin.dashboard');

Route::post('/leads/import', [LeadController::class, 'import'])->name('leads.import');

Route::post('/leads/{lead}/assign-access', [LeadController::class, 'assignAccess'])
    ->name('leads.assignAccess')
    ->middleware('auth');

    Route::get('/leads/{lead}/access', [LeadController::class, 'accessPage'])
    ->name('leads.accessPage')
    ->middleware('auth');

 // Dashboard-specific route to handle "soft-hiding" of recent items
    Route::post('/dashboard/hide-recent-item/{type}/{id}', function (Illuminate\Http\Request $request, $type, $id) {
        $hiddenItems = $request->session()->get('hidden_recent_items', []);

        // Use a unique key for contacts and leads
        $key = "{$type}_{$id}";

        if (!in_array($key, $hiddenItems)) {
            $hiddenItems[] = $key;
            $request->session()->put('hidden_recent_items', $hiddenItems);
        }

        return response()->json(['success' => true]);
    })->name('dashboard.hide-recent-item');
    

    Route::middleware(['auth'])->group(function () {
    Route::get('/leads/{lead}/access', [LeadController::class, 'accessPage'])->name('leads.access');
    Route::post('/leads/{lead}/access', [LeadController::class, 'assignAccess'])->name('leads.assignAccess');
});

Route::get('leads/{lead}/access', [LeadController::class, 'accessPage'])->name('leads.accessPage');

Route::post('/hide-recent-item', function (Request $request) {
    $request->validate([
        'item_id' => 'required|string',
    ]);

    $hiddenItems = Session::get('hidden_recent_items', []);

    if (!in_array($request->item_id, $hiddenItems)) {
        $hiddenItems[] = $request->item_id;
        Session::put('hidden_recent_items', $hiddenItems);
    }

    return response()->json(['success' => true]);
})->name('hide.recent.item');


// New route for converting lead to contact
Route::post('/contacts/convert-lead/{lead}', [ContactController::class, 'convertLeadToContact'])
    ->name('contacts.convertLead');

// Add these routes to your web.php file
// In web.php - make sure this points to the main LeadController, not API
Route::post('/leads/{lead}/follow-up', [LeadController::class, 'storeFollowUp'])->name('leads.follow-up.store');
// Convert lead to contact route
Route::post('/contacts/convert-lead/{lead}', [ContactController::class, 'convertLeadToContact'])->name('contacts.convertLead');

// Add the new conversion route here
Route::post('/leads/{lead}/convert', [LeadToContactController::class, 'convert'])->name('leads.convert');

// Ensure this route is active and used for all imports
Route::post('/leads/import', [LeadController::class, 'import'])->name('leads.import');

// For contacts follow-up
   Route::post('/contacts/{contact}/follow-up', [ContactController::class, 'storeFollowUp'])->name('contacts.follow-up.store');
   
   // For leads follow-up  
   Route::post('/leads/{lead}/follow-up', [LeadController::class, 'storeFollowUp'])->name('leads.follow-up.store');
   Route::post('/leads/{lead}/follow-up', [LeadFollowUpController::class, 'store'])->name('leads.follow-up.store');

   
// ⭐ SUPERADMIN SETTINGS ROUTES (MUST BE OUTSIDE THE GLOBAL RESTRICTION) ⭐
Route::middleware(['auth', 'role:2'])->group(function () {
    Route::get('/superadmin/settings', [SuperAdminSettingController::class, 'index'])->name('superadmin.settings.index');
    Route::put('/superadmin/settings', [SuperAdminSettingController::class, 'update'])->name('superadmin.settings.update');
    // ⭐ NEW USER OVERRIDE ROUTES ⭐
    Route::get('/superadmin/access/users', [SuperAdminSettingController::class, 'showUserOverrides'])->name('superadmin.access.users');
    Route::post('/superadmin/access/users', [SuperAdminSettingController::class, 'updateUserOverrides'])->name('superadmin.access.users.update');
});


// ⭐ GLOBAL ACCESS RESTRICTION MIDDLEWARE GROUP ⭐
Route::middleware(['auth', 'global.access'])->group(function () {
    // Contacts & Followups (Routes must be named for checking above)
    Route::resource('contacts', ContactController::class)->except(['store', 'index']); 
    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
    Route::get('/contacts-page', [ContactController::class, 'contPage'])->name('contacts.page'); 
    Route::post('/contacts/{contact}/follow-up', [ContactController::class, 'storeFollowUp'])->name('contacts.follow-up.store');

    // Leads
    Route::resource('leads', LeadController::class)->except(['create']);
    Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
  

    // Import/Export
    Route::post('/leads/import', [LeadController::class, 'import'])->name('leads.import');
    Route::post('/contacts/import', [ContactController::class, 'import'])->name('contacts.import');

    // ... (Include all other routes that should be affected by global settings)
});


Route::middleware(['auth', 'role:2'])->group(function () {
    Route::get('/users/control', [UserController::class, 'index'])->name('users.control');
});

// Route to handle deletion (must be placed where you defined the existing users.destroy route)
Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
// routes/web.php

// In routes/web.php, inside the correct middleware group (e.g., the global access restriction group)

// In routes/web.php, inside the correct middleware group

// Export Contacts by status
Route::get('/contacts/export/{status}/excel', [ContactController::class, 'export'])->name('contacts.export.status');

// Export Leads by status
Route::get('/leads/export/{status}/excel', [\App\Http\Controllers\LeadController::class, 'export'])->name('leads.export.status');
Route::get('/contacts/export-page', [ContactController::class, 'exportPage'])->name('contacts.export.page');

Route::post('/contacts/bulk-delete', [ContactController::class, 'bulkDelete'])
    ->name('contacts.bulk-delete')
    ->middleware('auth');

    Route::get('/users/control/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users/control', [UserController::class, 'store'])->name('users.store');

// Route to handle deletion (Existing)
Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

// ⭐ NEW ROUTE FOR UPDATING USER ROLE (AJAX/POST) ⭐
Route::post('/users/{user}/update-role', [UserController::class, 'updateRole'])->name('users.update.role');

Route::post('/contacts/bulk-delete', [ContactController::class, 'bulkDelete'])->name('contacts.bulk-delete');

Route::post('/leads/bulk-delete', [LeadController::class, 'bulkDelete'])->name('leads.bulk-delete');



// Team Leader Management Routes (SuperAdmin Only)
Route::middleware(['auth'])->group(function () {
    
    // Display team management interface
    Route::get('/users/team-management', [UserController::class, 'showTeamManagement'])
        ->name('users.team-management');
    
    // Assign/remove team leader for a user
    Route::post('/users/{user}/assign-team-leader', [UserController::class, 'assignTeamLeader'])
        ->name('users.assign-team-leader');
    
});
 Route::post('/users/{user}/assign-leader', [UserController::class, 'assignTeamLeader'])->name('users.assign-leader');


 // ⭐ NEW HR SPECIFIC ROUTES (Requires Role 4) ⭐
Route::group(['middleware' => ['auth', 'role:4']], function () {
    // HR Dashboard (We will still define a route, but the controller will redirect to the user dashboard)
 // In routes/web.php, inside the ['auth', 'role:4'] group

Route::get('/hr/dashboard', [HRController::class, 'dashboard'])->name('hr.dashboard');

    // CV Management Routes (Resource-style, matching your controller)
    Route::get('/hr/cvs', [HRController::class, 'index'])->name('hr.cvs.index');
    Route::get('/hr/cvs/create', [HRController::class, 'create'])->name('hr.cvs.create');
    Route::post('/hr/cvs', [HRController::class, 'store'])->name('hr.cvs.store');
    Route::get('/hr/cvs/{cv}', [HRController::class, 'show'])->name('hr.cvs.show');
    Route::get('/hr/cvs/{cv}/edit', [HRController::class, 'edit'])->name('hr.cvs.edit');
    Route::put('/hr/cvs/{cv}', [HRController::class, 'update'])->name('hr.cvs.update');
    Route::delete('/hr/cvs/{cv}', [HRController::class, 'destroy'])->name('hr.cvs.destroy');
    Route::get('/hr/cvs/{cv}/download', [HRController::class, 'download'])->name('hr.cvs.download');
// Add this route here:
    Route::get('/hr/cvs/{cv}/view', function (CVDocument $cv) {
        $filePath = storage_path('app/public/' . $cv->file_path);
        if (!file_exists($filePath)) {
            abort(404);
        }
        return Response::file($filePath);
    })->name('hr.cvs.view');
});


Route::group(['middleware' => ['auth', 'role:2,3']], function () { 
    Route::get('/team-leader/members', [UserController::class, 'showTeamMembers'])->name('teamleader.members.index');
     // ⭐ NEW ROUTES FOR VIEWING MEMBER DATA ⭐
    Route::get('/team-leader/members/{member}/leads', [UserController::class, 'showMemberLeads'])
        ->name('teamleader.member.leads');
    
    Route::get('/team-leader/members/{member}/contacts', [UserController::class, 'showMemberContacts'])
        ->name('teamleader.member.contacts');
});

// In routes/web.php (inside the Route::group(['middleware' => ['auth', 'role:2,3']], function () { ... }) )

// Lead/Contact Assignment for Team Leaders
Route::get('/team-leader/divide-assets', [UserController::class, 'showAssetDivider'])->name('teamleader.assets.divide');
Route::post('/team-leader/assign-assets', [UserController::class, 'assignAssets'])->name('teamleader.assets.assign');



// ⭐ NEW: Team Member Specific Import/Export Routes ⭐
    Route::post('/team-leader/members/{member}/contacts/import', [ContactController::class, 'importForMember'])
        ->name('teamleader.member.contacts.import');
    
    Route::post('/team-leader/members/{member}/leads/import', [LeadController::class, 'importForMember'])
        ->name('teamleader.member.leads.import');
    
    Route::post('/team-leader/members/{member}/contacts/store', [ContactController::class, 'storeForMember'])
        ->name('teamleader.member.contacts.store');
    
    Route::post('/team-leader/members/{member}/leads/store', [LeadController::class, 'storeForMember'])
        ->name('teamleader.member.leads.store');
     
        
        
                // SuperAdmin HR Controls
Route::middleware(['auth', 'role:2'])->group(function () {
    Route::get('/superadmin/hr-controls', [SuperAdminHRController::class, 'index'])->name('superadmin.hr.index');
    Route::get('/superadmin/hr-controls/{user}', [SuperAdminHRController::class, 'showHRPerformance'])->name('superadmin.hr.show');
    Route::get('/superadmin/hr-controls/cv/{cv}', [SuperAdminHRController::class, 'viewCV'])->name('superadmin.hr.cv.view');
    Route::get('/superadmin/hr-controls/cv/{cv}/download', [SuperAdminHRController::class, 'downloadCV'])->name('superadmin.hr.cv.download');
    // ⭐ NEW: Edit, Update, and Delete Routes for SuperAdmin ⭐
    Route::get('/superadmin/hr-controls/cv/{cv}/edit', [SuperAdminHRController::class, 'editCV'])->name('superadmin.hr.cv.edit');
    Route::put('/superadmin/hr-controls/cv/{cv}/update', [SuperAdminHRController::class, 'updateCV'])->name('superadmin.hr.cv.update');
    Route::delete('/superadmin/hr-controls/cv/{cv}', [SuperAdminHRController::class, 'destroyCV'])->name('superadmin.hr.cv.destroy');
});

Route::get('/superadmin/hr-controls/cv/{cv}/file-view', function (CVDocument $cv) {
    // SECURITY: Ensure only SuperAdmin (Role 2) can access this handler
    if (Auth::user()->role !== 2) {
        abort(403);
    }
    
    // NOTE: This assumes file_path is relative to storage/app/public
    $filePath = storage_path('app/public/' . $cv->file_path);
    
    if (!file_exists($filePath)) {
        // If file not found, serve a small, invisible image/data, or abort
        // Aborting (404) is cleaner and handled better by the browser
        abort(404, 'CV file not found on disk.');
    }

    // Use response()->file to serve the content inline (for PDF embed)
    return response()->file($filePath);
})->name('superadmin.hr.cv.file-view');

// Image viewing routes for Contacts and Leads
Route::middleware(['auth'])->group(function () {
    
    // Contact image viewer
    Route::get('/contacts/{contact}/image', function (\App\Models\Contact $contact) {
        // Security check
        $user = Auth::user();
        
        // Allow access if: SuperAdmin, or owner, or team leader of owner
        $isTeamMemberContact = ($user->role === 3) && $user->teamMembers->contains('id', $contact->user_id);
        
        if ($user->role !== 2 && $contact->user_id !== $user->id && !$isTeamMemberContact) {
            abort(403);
        }
        
        if (!$contact->image) {
            abort(404, 'No image found');
        }
        
        $filePath = storage_path('app/public/' . $contact->image);
        
        if (!file_exists($filePath)) {
            abort(404, 'Image file not found');
        }
        
        return Response::file($filePath);
    })->name('contacts.image.view');
         
    // Lead image viewer
    Route::get('/leads/{lead}/image', function (\App\Models\Lead $lead) {
        // Security check
        $user = Auth::user();
        
        // Allow access if: SuperAdmin, or owner, or team leader of owner
        $isTeamMemberLead = ($user->role === 3) && $user->teamMembers->contains('id', $lead->created_by);
        
        if ($user->role !== 2 && $lead->created_by !== $user->id && !$isTeamMemberLead) {
            abort(403);
        }
        
        if (!$lead->image) {
            abort(404, 'No image found');
        }
        
        $filePath = storage_path('app/public/' . $lead->image);
        
        if (!file_exists($filePath)) {
            abort(404, 'Image file not found');
        }
        
        return Response::file($filePath);
    })->name('leads.image.view');
});
// Asset Transfer Routes (SuperAdmin & Team Leader)
Route::middleware(['auth'])->group(function () {
    // Show transfer page
    Route::get('/assets/transfer', [UserController::class, 'showTransferAssets'])
        ->name('assets.transfer');
    
    // Execute transfer
    Route::post('/assets/transfer/execute', [UserController::class, 'executeTransfer'])
        ->name('assets.transfer.execute');
    
    // API endpoint for AJAX (get user's contacts and leads)
    Route::get('/api/user/{userId}/assets', [UserController::class, 'getUserAssets'])
        ->name('api.user.assets');
});
Route::post('/users/{user}/change-password', [UserController::class, 'changePassword'])->name('users.changePassword');


Route::get('/test-latest-status', function() {
    // Get the most recent contact
    $contact = \App\Models\Contact::latest()->first();
    
    if (!$contact) {
        return "No contacts found";
    }
    
    // Get all follow-ups for this contact
    $allFollowUps = \App\Models\FollowUp::where('contact_id', $contact->id)
        ->orderBy('id', 'desc')
        ->get();
    
    // Get the latest follow-up using the relationship
    $latestFollowUp = $contact->latestFollowUp;
    
    return [
        'contact' => [
            'id' => $contact->id,
            'name' => $contact->name,
            'created_at' => $contact->created_at,
        ],
        'all_followups' => $allFollowUps->map(function($fu) {
            return [
                'id' => $fu->id,
                'status' => $fu->status,
                'date' => $fu->follow_up_date,
                'created_at' => $fu->created_at,
            ];
        }),
        'latest_followup_via_relationship' => $latestFollowUp ? [
            'id' => $latestFollowUp->id,
            'status' => $latestFollowUp->status,
            'date' => $latestFollowUp->follow_up_date,
            'created_at' => $latestFollowUp->created_at,
        ] : 'NONE FOUND',
        'direct_query_latest' => $allFollowUps->first() ? [
            'id' => $allFollowUps->first()->id,
            'status' => $allFollowUps->first()->status,
            'date' => $allFollowUps->first()->follow_up_date,
        ] : 'NONE',
    ];
})->middleware('auth');
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/download-report', [ReportController::class, 'download'])->name('dashboard.report.download');
});