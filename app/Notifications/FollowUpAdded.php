<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;

class FollowUpAdded extends Notification
{
    use Queueable;

    protected $followUp;

    public function __construct($followUp)
    {
        $this->followUp = $followUp;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
{
    $type = '';
    $name = '';
    
    if (isset($this->followUp->contact_id) && $this->followUp->contact) {
        $type = 'Contact';
        $name = $this->followUp->contact->name;
    } elseif (isset($this->followUp->lead_id) && $this->followUp->lead) {
        $type = 'Lead';
        $name = $this->followUp->lead->name;
    }

    return [
        'message' => "Follow-up added as {$this->followUp->status} for {$type} {$name}",
        'follow_up_id' => $this->followUp->id,
        'status' => $this->followUp->status,
        'remarks' => $this->followUp->remarks,
        'date' => $this->followUp->follow_up_date,
        'type' => $type,
    ];
}

}
