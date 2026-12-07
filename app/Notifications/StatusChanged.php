<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class StatusChanged extends Notification
{
    use Queueable;

    protected $entityType;
    protected $entityName;
    protected $oldStatus;
    protected $newStatus;
    protected $userName;

    public function __construct($entityType, $entityName, $oldStatus, $newStatus, $userName = null)
    {
        $this->entityType = $entityType;
        $this->entityName = $entityName;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
        $this->userName = $userName ?? auth()->user()->name ?? 'Someone';
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "{$this->userName} changed status of {$this->entityType} '{$this->entityName}' from {$this->oldStatus} to {$this->newStatus}",
            'entity_type' => $this->entityType,
            'entity_name' => $this->entityName,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'type' => 'status_change'
        ];
    }
}
