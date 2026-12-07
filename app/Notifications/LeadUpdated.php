<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class LeadUpdated extends Notification
{
    use Queueable;

    protected $leadName;
    protected $userName;

    public function __construct($leadName, $userName = null)
    {
        $this->leadName = $leadName;
        $this->userName = $userName ?? auth()->user()->name ?? 'Someone';
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "{$this->userName} updated lead '{$this->leadName}'",
            'lead_name' => $this->leadName,
            'type' => 'update',
            'entity' => 'lead'
        ];
    }
}
