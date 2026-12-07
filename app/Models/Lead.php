<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder; // Add this line

class Lead extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
  protected $fillable = [
        'name',
        'email',
        'phone',
        'alt_phone',
        'image',
        'city',
        'questions',
        'answers',
        'status',
        'creation_date',
        'quotation_date',
        'contact_person',
        'source',
        'sales_agent',
        'extra_data', // ✅ Add the new column
        'created_by', // ✅ Add the new column
    ];

    protected $casts = [
        'creation_date' => 'date',
        'quotation_date' => 'date',
        'extra_data' => 'array', // ✅ Cast the extra_data column to a JSON array
    ];
public function followUps()
{
 return $this->hasMany(\App\Models\LeadFollowUp::class, 'lead_id');}
public function latestFollowUp()
{
   return $this->hasOne(LeadFollowUp::class)->latestOfMany();
}
// app/Models/Lead.php

// public function getStatusAttribute()
// {
//     // Get the latest follow-up and return its status, or 'N/A' if none exists.
//     return $this->latestFollowUp->status ?? 'N/A';
// }

// app/Models/Lead.php

public function allowedUsers()
{
    return $this->belongsToMany(User::class, 'lead_user_access', 'lead_id', 'user_id')
                ->withTimestamps();
}
public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
}

}