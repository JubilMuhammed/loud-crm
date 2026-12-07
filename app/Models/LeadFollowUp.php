<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadFollowUp extends Model
{
    use HasFactory;

    protected $table = 'lead_follow_ups'; // Adjust table name as needed

    protected $fillable = [
        'lead_id',
        'follow_up_date',
        'status',
        'remarks',
        'user_id',
    ];

    protected $casts = [
        'follow_up_date' => 'date',
    ];

    /**
     * Get the lead that owns the follow-up.
     */
    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    /**
     * Get the user who created this follow-up.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}