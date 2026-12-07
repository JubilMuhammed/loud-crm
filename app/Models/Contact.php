<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'alt_phone', // ⭐ ADD THIS LINE ⭐
        'image',
        'notes',
        'organization_name',
        'creation_date',
        'location',
        'contact_person',
        'quotation_date',
        'source',
        'sales_agent',
        'extra_data', // ✅ Add the new column
        'created_by', // ✅ Add this line
        'lead_id', // ⭐ ADD THIS LINE
    ];

    protected $casts = [
        'creation_date' => 'date',
        'quotation_date' => 'date',
        'extra_data' => 'array', // ✅ Cast the extra_data column to a JSON array
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }
    
    public function latestFollowUp()
    {
        return $this->hasOne(FollowUp::class)->latestOfMany();
    }
     public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}