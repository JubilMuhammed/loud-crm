<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Http\Controllers\SuperAdminSettingController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Http\Controllers\SuperAdminHRController;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Role constants
    const ROLE_USER = 0;
    const ROLE_ADMIN = 1;
    const ROLE_SUPERADMIN = 2;
    // ⭐ NEW: TEAM LEADER ROLE ⭐
    const ROLE_TEAM_LEADER = 3;
    const ROLE_HR = 4; // ⭐ NEW CONSTANT ⭐

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'team_leader_id', // ⭐ NEW FIELD ⭐
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'role' => 'integer',
        'team_leader_id' => 'integer',
    ];

    /**
     * Role check helpers
     */
    public function isUser()
    {
        return $this->role === self::ROLE_USER;
    }

    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

   public function isSuperAdmin()
{
    return $this->role === 2;
}

// ⭐ NEW: Team Leader Check Helper ⭐
public function isTeamLeader()
{
    return $this->role === self::ROLE_TEAM_LEADER;
}
    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function allowedLeads()
    {
        return $this->belongsToMany(Lead::class, 'lead_user');
    }

    /**
     * Relationship: User-specific access overrides
     */
    public function accessOverrides()
    {
        return $this->hasOne(UserAccessOverride::class);
    }
    
// ⭐ NEW: Team Members Relationship (Users this user is leading) ⭐
    public function teamMembers()
    {
        return $this->hasMany(User::class, 'team_leader_id');
    }

    // ⭐ NEW: Team Leader Relationship (The user who is this user's leader) ⭐
    public function teamLeader()
    {
        return $this->belongsTo(User::class, 'team_leader_id');
    }

// ⭐ GENERAL ACCESS CHECKER (Checks override first, then global) ⭐
protected function checkPermission(string $action)
{
    if ($this->isSuperAdmin()) {
        return true; // SuperAdmins always have full access
    }

    $override = $this->accessOverrides;

    // Check individual override
    if ($override) {
        // Return boolean value directly from the database field
        return (bool)$override->{$action};
    }
    
    // Fallback to Global Role Setting if no override exists
    $resource = str_replace(['can_add_', 'can_import_'], '', $action);
    $role = $this->role;

    // Call the static helper from SuperAdminSettingController
    return SuperAdminSettingController::getAccessSetting($resource, $role);
}
// ⭐ Specific Permission Methods ⭐
public function canAddLead() {
    return $this->checkPermission('can_add_lead');
}

public function canImportLead() {
    return $this->checkPermission('can_import_lead');
}

public function canAddContact() {
    return $this->checkPermission('can_add_contact');
}

public function canImportContact() {
    return $this->checkPermission('can_import_contact');
}
public function canExportContact() 
{
    // Check for super admin bypass
    if ($this->isSuperAdmin()) {
        return true; 
    }
    
    $override = $this->accessOverrides;

    // Check individual override for export contact
    if ($override) {
        return (bool)$override->can_export_contact;
    }
    
    // Fallback to general role export permissions logic if necessary
    // Since we don't have global export keys, we fall back to canImportContact proxy or role.
    // Assuming Admin role (1) is generally allowed if no specific override exists.
    return $this->role >= 1; 
}

public function canExportLead() 
{
    if ($this->isSuperAdmin()) {
        return true; 
    }

    $override = $this->accessOverrides;

    // Check individual override for export lead
    if ($override) {
        return (bool)$override->can_export_lead;
    }
    
    // Fallback to general role export permissions logic
    return $this->role >= 1;
}
public function isHR()
{
    return $this->role === self::ROLE_HR; // Assuming 4 is HR
}

public function canViewCvs(): bool
{
    if ($this->role === 2) return true; // SuperAdmin always can
    
    $override = $this->accessOverrides;
    if ($override) {
        return (bool) $override->can_view_cvs;
    }
    
    return true; // Default to allowed if no override
}

/**
 * Check if user can upload CVs (considering override)
 */
public function canUploadCvs(): bool
{
    if ($this->role === 2) return true;
    
    $override = $this->accessOverrides;
    if ($override) {
        return (bool) $override->can_upload_cvs;
    }
    
    return true;
}

/**
 * Check if user can edit CVs (considering override)
 */
public function canEditCvs(): bool
{
    if ($this->role === 2) return true;
    
    $override = $this->accessOverrides;
    if ($override) {
        return (bool) $override->can_edit_cvs;
    }
    
    return true;
}

/**
 * Check if user can delete CVs (considering override)
 */
public function canDeleteCvs(): bool
{
    if ($this->role === 2) return true;
    
    $override = $this->accessOverrides;
    if ($override) {
        return (bool) $override->can_delete_cvs;
    }
    
    return true;
}

/**
 * Check if user can download CVs (considering override)
 */
public function canDownloadCvs(): bool
{
    if ($this->role === 2) return true;
    
    $override = $this->accessOverrides;
    if ($override) {
        return (bool) $override->can_download_cvs;
    }
    
    return true;
}
// ⭐ NEW: Contact Edit Permission Method ⭐
public function canEditContact() 
{
    // SuperAdmins are always allowed to edit
    if ($this->isSuperAdmin()) {
        return true; 
    }

    $override = $this->accessOverrides;

    // 1. Check individual override
    if ($override) {
        // Assuming the database field is named 'can_edit_contact'
        return (bool)$override->can_edit_contact;
    }
    
    // 2. Fallback to default policy: Only the owner (role 0) or Team Leader (role 3) of the contact can edit.
    // However, for this general permission check, we'll assume basic non-admin/non-superadmin users 
    // are allowed by default if they own the item (handled in controller) or if their role is Admin (1) or TL (3)
    // if no override exists. A safer default is to allow Admin(1), TL(3), and HR(4) roles if no override,
    // and rely on controller logic for ownership checks later.
    return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_TEAM_LEADER, self::ROLE_HR, self::ROLE_USER]);
}
public function canEditLead() 
{
    if ($this->isSuperAdmin()) {
        return true; 
    }

    $override = $this->accessOverrides;

    // 1. Check individual override
    if ($override) {
        // Assuming the database field is named 'can_edit_lead'
        return (bool)$override->can_edit_lead;
    }
    
    // 2. Fallback: Allow Admin (1), Team Leader (3), HR (4), and the Lead owner (Role 0 is covered in controller).
    return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_TEAM_LEADER, self::ROLE_HR, self::ROLE_USER]);
}
public function cvDocuments()
{
    return $this->hasMany(CVDocument::class, 'user_id');
}
public function canDeleteContact(): bool
{
    // SuperAdmin always can
    if ($this->role === 2) {
        return true;
    }
    
    // Check override for other roles
    $override = $this->accessOverrides;
    if ($override) {
        return $override->can_delete_contact ?? true;
    }
    
    return true; // Default to allowed
}

/**
 * Check if user can delete leads
 */
public function canDeleteLead(): bool
{
    // SuperAdmin always can
    if ($this->role === 2) {
        return true;
    }
    
    // Check override for other roles
    $override = $this->accessOverrides;
    if ($override) {
        return $override->can_delete_lead ?? true;
    }
    
    return true; // Default to allowed
}
}
