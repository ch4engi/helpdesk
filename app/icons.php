<?php
function icon(string $name): string {
    $paths = [
        'plus' => 'M5 12h14M12 5v14',
        'exit' => 'M10 4H4v16h6M9 12h12m-5-5 5 5-5 5',
        'search' => 'M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Zm-2 5 6 6',
        'ticket' => 'M3 5h18v5a2 2 0 0 0 0 4v5H3v-5a2 2 0 0 0 0-4zM15 8v1m0 2v2m0 2v1',
        'Hardware' => 'M3 4h18v13H3zM8 21h8m-4-4v4',
        'Network' => 'M2 8q10-9 20 0M5 12q7-6 14 0M8 16q4-3 8 0M11.7 20h.6',
        'Software' => 'M3 4h18v16H3zM3 9h18M7 6.5h.2m3 0h.2M9 9v11',
        'Access' => 'M6 10h12q2 0 2 2v7q0 2-2 2H6q-2 0-2-2v-7q0-2 2-2ZM8 10V7a4 4 0 1 1 8 0v3m-4 4v3',
        'Other' => 'M4 4h16v13H9l-5 4ZM8 9h8m-8 4h4',
        'check' => 'm5 12 4 4 10-10',
        'shield' => 'm12 3 8 3v6q0 5-8 9-8-4-8-9V6ZM9 12l2 2 4-4',
        'clock' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM12 7v5l3 1.5',
        'eye' => 'M2 12Q12-3 22 12 12 27 2 12ZM15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'hidden' => 'M3 3l18 18M9 5q7-2 13 7l-3 4M5 8l-3 4q5 8 14 6'
    ];
    return '<svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="' . ($paths[$name] ?? $paths['Other']) . '"/></svg>';
}
function brand(): string {
    return '<span class="mark">' . icon('ticket') . '</span>Relay<span class="subbrand">IT Helpdesk</span>';
}
