<?php

if (!function_exists('stringColor')) {
    function stringColor($string)
    {
        $colors = [
            '#007bff', // Blue
            '#28a745', // Green
            '#ffc107', // Yellow
            '#17a2b8', // Teal
            '#6610f2', // Indigo
            '#e83e8c', // Pink
            '#fd7e14', // Orange
            '#6f42c1', // Purple
            '#9885bcff', // Purple
            '#8feb51ff', // Purple
            '#325a60ff', // Purple
            '#ed3939ff', // Purple
            '#192d10ff', // Purple
            '#8a6736ff', // Purple
            '#ceff0aff', // Purple
            '#464f23ff', // Purple
            '#627b01ff', // Purple
            '#595959ff', // Purple
            '#381133ff', // Purple
            '#700921ff', // Purple
            '#ffce0aff', // Purple
            '#1e1b6bff', // Purple
            '#ff8f69ff', // Purple
            '#0a99ffff', // Purple
        ];

        $index = ord(strtoupper(substr($string, 0, 1))) % count($colors);
        return $colors[$index];
    }
}
