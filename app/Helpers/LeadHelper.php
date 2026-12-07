<?php

if (! function_exists('getLeadStatusClass')) {
    function getLeadStatusClass($status)
    {
        $status = trim((string) $status);

        return match ($status) {
            'Hot' => 'hot',
            'Warm' => 'warm',
            'Cold' => 'cold',
            'Registered' => 'registered',
            'Attended' => 'attended',
            'Call Later' => 'call-later',
            'Not Interested' => 'not-interested',
            'Wrong Number' => 'wrong-number',
            'Quotation Sent' => 'quotation-sent',
            'Quotation Received' => 'quotation-received',
            default => 'n-a',
        };
    }
}
