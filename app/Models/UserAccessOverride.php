<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAccessOverride extends Model
{
    use HasFactory;

    // The table is 'user_access_overrides'
    protected $table = 'user_access_overrides';

    protected $fillable = [
        'user_id',
        'can_view_leads',
        'can_view_contacts',
        'can_edit_contact',   
        'can_add_contact',      // ⭐ NEW
    'can_import_contact',   // ⭐ NEW
    'can_add_lead',         // ⭐ NEW
    'can_edit_lead',       // ⭐ NEW
    'can_import_lead',      // ⭐ NEW
     'can_export_contact', // ⭐ NEW ⭐
    'can_export_lead',    // ⭐ NEW ⭐
    // ⭐ NEW HR / CV PERMISSIONS ⭐
        'can_view_cvs',
        'can_upload_cvs',
        'can_edit_cvs',
        'can_delete_cvs',
        'can_download_cvs', // ⭐ NEW DOWNLOAD PERMISSION ⭐
        'can_transfer_assets',  // ⭐ NEW
        'can_divide_assets',    // ⭐ NEW
         'can_delete_contact',  // ⭐ NEW
        'can_delete_lead',     // ⭐ NEW
    ];

    protected $casts = [
        'can_view_leads' => 'boolean',
        'can_view_contacts' => 'boolean',
        'can_edit_contact' => 'boolean',
        'can_add_contact' => 'boolean',    // ⭐ NEW
    'can_import_contact' => 'boolean', // ⭐ NEW
    'can_add_lead' => 'boolean',       // ⭐ NEW
    'can_edit_lead' => 'boolean',      // ⭐ NEW
    'can_import_lead' => 'boolean',    // ⭐ NEW
    'can_export_contact' => 'boolean', // ⭐ NEW ⭐
    'can_export_lead' => 'boolean',    // ⭐ NEW ⭐
    // ⭐ NEW HR / CV CASTS ⭐
        'can_view_cvs' => 'boolean',
        'can_upload_cvs' => 'boolean',
        'can_edit_cvs' => 'boolean',
        'can_delete_cvs' => 'boolean',
        'can_download_cvs' => 'boolean',
        'can_transfer_assets' => 'boolean',  // ⭐ NEW
        'can_divide_assets' => 'boolean',    // ⭐ NEW
        'can_delete_contact' => 'boolean',  // ⭐ NEW
        'can_delete_lead' => 'boolean',     // ⭐ NEW
    ];

    /**
     * Define relationship back to the User model.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}