<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class ContactDeleted extends Notification
{
    use Queueable;

    protected $contactName;
    protected $userName;

    public function __construct($contactName, $userName = null)
    {
        $this->contactName = $contactName;
        $this->userName = $userName ?? auth()->user()->name ?? 'Someone';
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "{$this->userName} deleted contact '{$this->contactName}'",
            'contact_name' => $this->contactName,
            'type' => 'delete',
            'entity' => 'contact'
        ];
    }
}
