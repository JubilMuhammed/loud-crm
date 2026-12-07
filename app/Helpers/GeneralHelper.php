<?php
// We wrap it in a function_exists check to prevent redeclaration errors
if (!function_exists('renderStatusBadge')) {
    function renderStatusBadge($status) {
        if ($status === 'Attended') return '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Attended</span>';
        if ($status === 'Not Attended') return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Not Attended</span>';
        if ($status === 'Rescheduled') return '<span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">Rescheduled</span>';
        if ($status === 'Not Interested') return '<span class="badge bg-dark-subtle text-dark border border-dark-subtle px-2 py-1">Not Interested</span>';
        if ($status === 'Warm') return '<span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">Warm</span>';
        if ($status === 'Hot') return '<span class="badge bg-warning text-dark border border-warning px-2 py-1">Hot</span>';
        if ($status === 'Cold') return '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">Cold</span>';
        if ($status === 'Quotation Send') return '<span class="badge bg-purple-subtle text-purple border border-purple-subtle px-2 py-1" style="background-color: rgba(139, 92, 246, 0.1) !important; color: #8b5cf6 !important; border-color: rgba(139, 92, 246, 0.2) !important;">Quotation Send</span>';
        if ($status === 'Order Received') return '<span class="badge bg-teal-subtle text-teal border border-teal-subtle px-2 py-1" style="background-color: rgba(16, 185, 129, 0.1) !important; color: #10b981 !important; border-color: rgba(16, 185, 129, 0.2) !important;">Order Received</span>';
        return '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">N/A</span>';
    }
}