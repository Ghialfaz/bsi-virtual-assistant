{{-- resources/views/components/icon.blade.php --}}
@props(['name', 'size' => 20])

<svg
    width="{{ $size }}"
    height="{{ $size }}"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="2"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    {{ $attributes }}
>
    @switch($name)
        @case('landmark')
            <line x1="3" x2="21" y1="22" y2="22"/>
            <line x1="6" x2="6" y1="18" y2="11"/>
            <line x1="10" x2="10" y1="18" y2="11"/>
            <line x1="14" x2="14" y1="18" y2="11"/>
            <line x1="18" x2="18" y1="18" y2="11"/>
            <polygon points="12 2 20 7 4 7 12 2"/>
            @break
        @case('shield-check')
            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
            <path d="m9 12 2 2 4-4"/>
            @break
        @case('sparkle')
            <path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/>
            @break
        @case('cpu')
            <path d="M12 20v2"/>
            <path d="M12 2v2"/>
            <path d="M17 20v2"/>
            <path d="M17 2v2"/>
            <path d="M2 12h2"/>
            <path d="M2 17h2"/>
            <path d="M2 7h2"/>
            <path d="M20 12h2"/>
            <path d="M20 17h2"/>
            <path d="M20 7h2"/>
            <path d="M7 20v2"/>
            <path d="M7 2v2"/>
            <rect x="4" y="4" width="16" height="16" rx="2"/>
            <rect x="8" y="8" width="8" height="8" rx="1"/>
            @break
        @case('eye')
            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
            <circle cx="12" cy="12" r="3"/>
            @break
        @case('eye-off')
            <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49"/>
            <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242"/>
            <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143"/>
            <path d="m2 2 20 20"/>
            @break
        @case('bot')
            <rect width="18" height="10" x="3" y="8" rx="2"/>
            <path d="M12 8V4"/>
            <path d="M8 12h.01"/>
            <path d="M16 12h.01"/>
            <path d="M9 16h6"/>
            @break
        @case('facebook')
            @break
        @case('linkedin')
            @break
        @case('instagram')
            @break
        @case('x')
            @break
    @endswitch
</svg>