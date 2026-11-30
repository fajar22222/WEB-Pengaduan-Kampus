@props(['name' => 'document'])

<svg {{ $attributes->merge(['class' => 'icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('clipboard')
            <rect x="5" y="4" width="14" height="17" rx="2" />
            <path d="M9 4V3h6v1M9 10h6M9 14h6" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 2" />
            @break
        @case('shield-check')
            <path d="M12 3l7 3v6c0 4.4-3 7.6-7 9-4-1.4-7-4.6-7-9V6l7-3z" />
            <path d="M9 12l2 2 4-4" />
            @break
        @case('x-circle')
            <circle cx="12" cy="12" r="9" />
            <path d="M9 9l6 6M15 9l-6 6" />
            @break
        @case('wrench')
            <path d="M14.7 6.3a4 4 0 0 0-5.2 5.2L4 17l3 3 5.5-5.5a4 4 0 0 0 5.2-5.2l-3 3-3-3 3-3z" />
            @break
        @case('check-circle')
            <circle cx="12" cy="12" r="9" />
            <path d="M8 12l3 3 5-6" />
            @break
        @case('chart')
            <path d="M3 21h18M6 21V12M11 21V6M16 21v-8M21 21v-4" />
            @break
        @case('logout')
            <path d="M10 4H5v16h5M14 8l4 4-4 4M18 12H9" />
            @break
        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('building')
            <path d="M4 21V5l8-2 8 2v16M9 21v-4h6v4M8 9h2M14 9h2M8 13h2M14 13h2" />
            @break
        @case('tag')
            <path d="M20 13l-7 7-9-9V4h7l9 9z" />
            <circle cx="8.5" cy="8.5" r="1.2" />
            @break
        @case('users')
            <circle cx="9" cy="8" r="3" />
            <path d="M3 20c0-3.3 2.7-5 6-5s6 1.7 6 5M16 5a3 3 0 0 1 0 6M17 14c2.2.5 4 2.2 4 5" />
            @break
        @case('document')
            <path d="M6 3h8l4 4v14H6zM14 3v5h4M9 12h6M9 16h6" />
            @break
        @case('history')
            <path d="M3 12a9 9 0 1 0 3-6.7M3 4v5h5M12 7v5l3 2" />
            @break
        @case('home')
            <path d="M4 11l8-7 8 7v9H4zM9 20v-6h6v6" />
            @break
        @case('briefcase')
            <rect x="3" y="7" width="18" height="13" rx="2" />
            <path d="M8 7V5h8v2M3 12h18" />
            @break
        @case('download')
            <path d="M12 3v12M7 10l5 5 5-5M4 21h16" />
            @break
        @case('eye')
            <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6-10-6-10-6z" />
            <circle cx="12" cy="12" r="2.8" />
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="M3 7l9 6 9-6" />
            @break
        @case('lock')
            <rect x="5" y="10" width="14" height="11" rx="2" />
            <path d="M8 10V7a4 4 0 0 1 8 0v3" />
            @break
        @case('magnifier')
            <circle cx="11" cy="11" r="7" />
            <path d="M20 20l-4-4" />
            @break
        @case('bell')
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 8-3 8h18s-3-1-3-8" />
            <path d="M10 20a2 2 0 0 0 4 0" />
            @break
        @case('chevron-down')
            <path d="M6 9l6 6 6-6" />
            @break
        @case('arrow-up-right')
            <path d="M7 17L17 7M8 7h9v9" />
            @break
        @case('eye-off')
            <path d="M3 3l18 18M10.6 6.2A9.7 9.7 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.2 3.6M6.3 8.3C3.6 10 2 12 2 12s3.6 6 10 6c1.3 0 2.5-.3 3.6-.7" />
            <path d="M9.9 10a3 3 0 0 0 4.2 4.2" />
            @break
        @case('arrow-left')
            <path d="M15 5l-7 7 7 7" />
            @break
        @case('log-in')
            <path d="M14 4h5v16h-5M10 8l4 4-4 4M14 12H3" />
            @break
        @default
            <circle cx="12" cy="12" r="9" />
            <path d="M12 8v4M12 16h.01" />
    @endswitch
</svg>
