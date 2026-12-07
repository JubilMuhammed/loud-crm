<?php

if (!function_exists('renderStatusBadge')) {
    function renderStatusBadge($status)
    {
            switch ($status) {
            case 'Attended':
                return '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Attended</span>';
            case 'Not Attended':
                return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Not Attended</span>';
            case 'Rescheduled':
                return '<span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">Rescheduled</span>';
            case 'Not Interested':
                return '<span class="badge bg-dark-subtle text-dark border border-dark-subtle px-2 py-1">Not Interested</span>';
            case 'Warm':
                return '<span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">Warm</span>';
            case 'Hot':
                return '<span class="badge bg-danger text-white border border-danger px-2 py-1">Hot</span>';
            case 'Cold':
                return '<span class="badge bg-secondary text-white border border-secondary px-2 py-1">Cold</span>';
            case 'Quotation Send':
                return '<span class="badge" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6; border: 1px solid rgba(139, 92, 246, 0.2); padding: 4px 8px;">Quotation Send</span>';
            case 'Order Received':
                return '<span class="badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); padding: 4px 8px;">Order Received</span>';
            default:
                return '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">' . htmlspecialchars($status) . '</span>';
        }
    }
}

if (!function_exists('normalizeStatus')) {
    /**
     * Normalize status strings to a canonical set to avoid DB enum truncation.
     * @param string|null $status
     * @param string $context  // 'followup'|'lead'|'import'
     * @return string
     */
    function normalizeStatus($status, $context = 'followup')
    {
        $s = trim((string) ($status ?? ''));
        $lower = strtolower($s);

        $map = [
            'new' => 'New',
            'attended' => 'Attended',
            'call later' => 'Call Later',
            'call_later' => 'Call Later',
            'not interested' => 'Not Interested',
            'wrong number' => 'Wrong Number',
            'quotation sent' => 'Quotation Sent',
            'quotation send' => 'Quotation Sent',
            'quotation_received' => 'Quotation Received',
            'quotation received' => 'Quotation Received',
            'registered' => 'Registered',
            'cold' => 'Cold',
            'warm' => 'Warm',
            'hot' => 'Hot',
            'pending' => 'Pending',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'not attended' => 'Not Attended',
            'rescheduled' => 'Rescheduled',
            'order received' => 'Order Received',
        ];

        if (isset($map[$lower])) {
            return $map[$lower];
        }

        // Fallbacks by context
        if ($context === 'lead') {
            return $s !== '' ? $s : 'New';
        }

        if ($context === 'followup' || $context === 'import') {
            // followups historically expected Attended/Not Attended/Rescheduled; default to 'Not Attended'
            if ($s === '') return 'Not Attended';
            return $s;
        }

        return $s !== '' ? $s : 'New';
    }
}