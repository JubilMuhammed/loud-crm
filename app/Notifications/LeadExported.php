<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class LeadExported extends Notification
{
    use Queueable;

    protected $status;
    protected $userName;

    public function __construct($status = 'All', $userName = null)
    {
        $this->status = $status;
        $this->userName = $userName ?? auth()->user()->name ?? 'Someone';
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $statusText = $this->status === 'All' ? 'all leads' : "{$this->status} leads";
        return [
            'message' => "{$this->userName} exported {$statusText}",
            'status' => $this->status,
            'type' => 'export',
            'entity' => 'lead'
        ];
    }
}
