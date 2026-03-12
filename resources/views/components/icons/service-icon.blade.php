@props(['icon' => 'default'])

@php
    $icons = [
        'brakes' => '
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="8" />
                <circle cx="12" cy="12" r="2.5" />
                <path d="M12 4v2M12 18v2M4 12h2M18 12h2" />
            </svg>
        ',
        'suspension' => '
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M7 5v14M17 5v14" />
                <path d="M9 7h6M9 11h6M9 15h6M9 19h6" />
            </svg>
        ',
        'engine' => '
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 10h3l2-2h6l2 2h3v5h-2l-1.5 2H7.5L6 15H4z" />
                <circle cx="9" cy="13" r="1.2" />
                <circle cx="15" cy="13" r="1.2" />
            </svg>
        ',
        'transmission' => '
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="4" y="9" width="16" height="6" rx="2" />
                <path d="M8 9V6M16 15v3" />
                <circle cx="12" cy="12" r="1.4" />
            </svg>
        ',
        'electrical' => '
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M13 3L7 13h4l-1 8 7-11h-4l1-7z" />
            </svg>
        ',
        'default' => '
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14" />
            </svg>
        ',
        'maintenance' => '
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="3" />
                <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.05.05a2 2 0 1 1-2.83 2.83l-.05-.05a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1.04 1.56V21a2 2 0 1 1-4 0v-.08a1.7 1.7 0 0 0-1.05-1.56 1.7 1.7 0 0 0-1.86.34l-.06.05a2 2 0 1 1-2.82-2.83l.05-.05a1.7 1.7 0 0 0 .34-1.87 1.7 1.7 0 0 0-1.56-1.04H3a2 2 0 1 1 0-4h.08a1.7 1.7 0 0 0 1.56-1.05 1.7 1.7 0 0 0-.34-1.86l-.05-.06a2 2 0 1 1 2.83-2.82l.05.05a1.7 1.7 0 0 0 1.87.34h.01A1.7 1.7 0 0 0 10 3.08V3a2 2 0 1 1 4 0v.08a1.7 1.7 0 0 0 1.04 1.56h.01a1.7 1.7 0 0 0 1.86-.34l.06-.05a2 2 0 1 1 2.82 2.83l-.05.05a1.7 1.7 0 0 0-.34 1.87v.01a1.7 1.7 0 0 0 1.56 1.04H21a2 2 0 1 1 0 4h-.08a1.7 1.7 0 0 0-1.56 1.04z" />
            </svg>
        ',
        'diagnostic' => '
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="4" y="5" width="16" height="12" rx="2" />
                <path d="M8 21h8M10 17v4M14 17v4" />
                <path d="M8 10h8M8 13h5" />
            </svg>
        ',
        'preventive' => '
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3l7 3v6c0 4.5-2.7 7.4-7 9-4.3-1.6-7-4.5-7-9V6l7-3z" />
                <path d="M9 12.5l2 2 4-4" />
            </svg>
        ',
        'remap' => '
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 12a8 8 0 0 1 13.6-5.6" />
                <path d="M20 12a8 8 0 0 1-13.6 5.6" />
                <path d="M17 3v4h-4" />
                <path d="M7 21v-4h4" />
            </svg>
            </svg>
        ',
    ];
@endphp

{!! $icons[$icon] ?? $icons['default'] !!}