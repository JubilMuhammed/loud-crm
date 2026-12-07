<?php

namespace App\Observers;

use App\Models\FollowUp;

class FollowUpObserver
{
    /**
     * Handle the FollowUp "created" event.
     *
     * @param  \App\Models\FollowUp  $followUp
     * @return void
     */
    public function created(FollowUp $followUp)
    {
        // Check if this follow-up belongs to a contact that originated from a lead.
        if ($followUp->contact && $followUp->contact->lead) {
            $lead = $followUp->contact->lead;
            $lead->status = $followUp->status;
            $lead->save();
        }
    }
}