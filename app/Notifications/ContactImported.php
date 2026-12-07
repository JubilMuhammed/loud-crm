<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class ContactImported extends Notification
{
    use Queueable;

    protected $count;
    protected $userName;

    public function __construct($count, $userName = null)
    {
        $this->count = $count;
        $this->userName = $userName ?? auth()->user()->name ?? 'Someone';
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "{$this->userName} imported {$this->count} contact(s)",
            'count' => $this->count,
            'type' => 'import',
            'entity' => 'contact'
        ];
    }
}
