<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    use HasFactory;

   protected $fillable = [
    'contact_id', 'follow_up_date', 'status', 'remarks', 'user_id'
];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // app/Models/FollowUp.php

public function scopeDueToday($query)
{
    return $query->whereDate('follow_up_date', now()->toDateString());
}

}

