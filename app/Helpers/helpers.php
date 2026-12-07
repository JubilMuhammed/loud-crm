<?php

if (!function_exists('getLeadStatusClass')) {
    function getLeadStatusClass($status)
    {
        $statusMap = [
            'New' => 'new',
            'Attended' => 'attended',
            'Call Later' => 'call-later',
            'Not Interested' => 'not-interested',
            'Wrong Number' => 'wrong-number',
            'Quotation Sent' => 'quotation-sent',
            'Quotation Received' => 'quotation-received',
            'Registered' => 'registered',
            'Cold' => 'cold',
            'Warm' => 'warm',
            'Hot' => 'hot',
            'N/A' => 'n-a',
        ];

        return $statusMap[$status] ?? 'n-a';
    }
}