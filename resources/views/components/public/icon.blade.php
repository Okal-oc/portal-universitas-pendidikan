@props(['name'])

<span {{ $attributes->class(['material-symbol']) }} aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        @switch($name)
            @case('school')
                <path d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Z"/><path d="M6 11v5.5c3.5 3 8.5 3 12 0V11M21.5 9v6"/>
                @break
            @case('menu')
                <path d="M4 6h16M4 12h16M4 18h16"/>
                @break
            @case('close')
                <path d="m6 6 12 12M18 6 6 18"/>
                @break
            @case('search')
                <circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/>
                @break
            @case('download')
                <path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v3h16v-3"/>
                @break
            @case('arrow-right')
                <path d="M4 12h15m-6-6 6 6-6 6"/>
                @break
            @case('arrow-up-right')
                <path d="M7 17 17 7M7 7h10v10"/>
                @break
            @case('chevron-left')
                <path d="m15 18-6-6 6-6"/>
                @break
            @case('chevron-right')
                <path d="m9 18 6-6-6-6"/>
                @break
            @case('calendar')
                <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>
                @break
            @case('file')
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/>
                @break
            @case('hard-drive')
                <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 14h18M7 17h.01M11 17h.01"/>
                @break
            @case('location')
                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>
                @break
            @case('mail')
                <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>
                @break
            @case('quote')
                <path d="M10 11H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v7a5 5 0 0 1-5 5M21 11h-5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v7a5 5 0 0 1-5 5"/>
                @break
            @case('users')
                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6m3-3h-6"/>
                @break
            @case('book')
                <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22V5.5ZM4 5.5v16.5M8 7h8M8 11h8"/>
                @break
            @case('sparkles')
                <path d="m12 3 1.6 5.4L19 10l-5.4 1.6L12 17l-1.6-5.4L5 10l5.4-1.6L12 3ZM19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15ZM5 2l.6 1.4L7 4l-1.4.6L5 6l-.6-1.4L3 4l1.4-.6L5 2Z"/>
                @break
            @default
                <circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/>
        @endswitch
    </svg>
</span>
