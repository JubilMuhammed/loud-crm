<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\UserAccessOverride; // ⭐ IMPORT NEW MODEL ⭐
use App\Models\User; // ⭐ IMPORT USER MODEL ⭐
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SuperAdminSettingController extends Controller
{
    // ... __construct method remains the same ...
    
    // ... index and update methods remain the same for GLOBAL settings ...

    // ⭐ NEW METHOD: SHOW USER-SPECIFIC OVERRIDES ⭐
    public function showUserOverrides()
    {
        // Fetch all Admins (1) and Users (0)
        $usersToManage = User::whereIn('role', [0, 1, 3, 4])
            ->with('accessOverrides') // Eager load the overrides
            ->orderBy('role', 'desc')
            ->orderBy('name')
            ->get();

        return view('superadmin.user-overrides', compact('usersToManage'));
    }

   // ⭐ UPDATED METHOD: UPDATE USER-SPECIFIC OVERRIDES ⭐
public function updateUserOverrides(Request $request)
{
    // Add validation for the new fields
    $validatedData = $request->validate([
        'user_access.*.user_id' => 'required|exists:users,id',
        'user_access.*.can_view_leads' => 'required|boolean',
        'user_access.*.can_view_contacts' => 'required|boolean',
         'user_access.*.can_edit_contact' => 'required|boolean', 
        'user_access.*.can_edit_lead' => 'required|boolean',
        'user_access.*.can_add_contact' => 'required|boolean',    // ⭐ NEW
        'user_access.*.can_import_contact' => 'required|boolean', // ⭐ NEW
        'user_access.*.can_add_lead' => 'required|boolean',       // ⭐ NEW
        'user_access.*.can_import_lead' => 'required|boolean',    // ⭐ NEW
         'user_access.*.can_export_contact' => 'required|boolean', // ⭐ NEW VALIDATION ⭐
        'user_access.*.can_export_lead' => 'required|boolean',    // ⭐ NEW VALIDATION ⭐
        // ⭐ NEW HR / CV VALIDATION ⭐
            'user_access.*.can_view_cvs' => 'required|boolean',
            'user_access.*.can_upload_cvs' => 'required|boolean',
            'user_access.*.can_edit_cvs' => 'required|boolean',
            'user_access.*.can_delete_cvs' => 'required|boolean',
            'user_access.*.can_download_cvs' => 'required|boolean', // ⭐ DOWNLOAD VALIDATION ADDED ⭐
            'user_access.*.can_transfer_assets' => 'required|boolean',  // ⭐ NEW
            'user_access.*.can_divide_assets' => 'required|boolean',    // ⭐ NEW
            'user_access.*.can_delete_contact' => 'required|boolean',  // ⭐ NEW
            'user_access.*.can_delete_lead' => 'required|boolean',     // ⭐ NEW
        ]);
    
    
    DB::beginTransaction();
    try {
        foreach ($validatedData['user_access'] as $data) {
            UserAccessOverride::updateOrCreate(
                ['user_id' => $data['user_id']],
                [
                    'can_view_leads' => $data['can_view_leads'],
                    'can_view_contacts' => $data['can_view_contacts'],
                    'can_add_contact' => $data['can_add_contact'],    // ⭐ NEW
                    'can_edit_contact' => $data['can_edit_contact'], 
                    'can_edit_lead' => $data['can_edit_lead'], 
                    'can_import_contact' => $data['can_import_contact'], // ⭐ NEW
                    'can_add_lead' => $data['can_add_lead'],          // ⭐ NEW
                    'can_import_lead' => $data['can_import_lead'],   // ⭐ NEW
                    'can_export_contact' => $data['can_export_contact'], // ⭐ NEW SAVE ⭐
                    'can_export_lead' => $data['can_export_lead'],      // ⭐ NEW SAVE ⭐
                    // ⭐ NEW HR / CV SAVE ⭐
                        'can_view_cvs' => $data['can_view_cvs'],
                        'can_upload_cvs' => $data['can_upload_cvs'],
                        'can_edit_cvs' => $data['can_edit_cvs'],
                        'can_delete_cvs' => $data['can_delete_cvs'],
                        'can_download_cvs' => $data['can_download_cvs'], // ⭐ SAVING DOWNLOAD FIELD ⭐
                        'can_transfer_assets' => $data['can_transfer_assets'],  // ⭐ NEW
                        'can_divide_assets' => $data['can_divide_assets'],
                        'can_delete_contact' => $data['can_delete_contact'],  // ⭐ NEW
                        'can_delete_lead' => $data['can_delete_lead'],        // ⭐ NEW
                ]
            );
        }

        Cache::forget('global_access_settings'); 
        DB::commit();
        
        return back()->with('success', 'User-specific access overrides saved successfully.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Failed to save overrides: ' . $e->getMessage());
    }
}


    // ⭐ UPDATED STATIC HELPER (CRITICAL CHANGE) ⭐
     public static function getAccessSetting(string $resource, int $role): bool
    {
        // 1. Check for USER-SPECIFIC OVERRIDE
        if (Auth::check() && Auth::user()->role === $role) {
            $override = UserAccessOverride::where('user_id', Auth::id())->first();
            
            if ($override) {
                // If override exists, return its specific setting, ignoring global
                if ($resource === 'leads') {
                    return $override->can_view_leads;
                }
                if ($resource === 'contacts') {
                    return $override->can_view_contacts;
                }
            }
        }
        
        // 2. FALLBACK to GLOBAL ROLE SETTING
        $roleSuffix = ($role === 1) ? '_admin' : '_user';
        $key = 'access_' . $resource . $roleSuffix;

        $settings = Cache::remember('global_access_settings', 60*60, function () {
            return Setting::pluck('value', 'key');
        });
        
        // Default to '1' (Allowed)
        return (bool)($settings[$key] ?? '1'); 
    }
}