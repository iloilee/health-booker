@php $hbLogoUid = \Illuminate\Support\Str::random(6); @endphp
<svg viewBox="0 0 64 64" class="w-full h-full block" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <linearGradient id="hb-bg-{{ $hbLogoUid }}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#111827"/>
            <stop offset="100%" stop-color="#0b1220"/>
        </linearGradient>
        <linearGradient id="hb-fg-{{ $hbLogoUid }}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#2898ff"/>
            <stop offset="100%" stop-color="#0d60d1"/>
        </linearGradient>
    </defs>
    <rect width="64" height="64" rx="15" fill="url(#hb-bg-{{ $hbLogoUid }})"/>
    <rect x="0.75" y="0.75" width="62.5" height="62.5" rx="14.25" fill="none" stroke="#2898ff" stroke-opacity="0.55" stroke-width="1.5"/>
    <g transform="translate(13, 13) scale(0.7917)">
        <path fill-rule="evenodd" clip-rule="evenodd" d="M24 0.757355L47.2426 24L24 47.2426L0.757355 24L24 0.757355ZM21 35.7574V12.2426L9.24264 24L21 35.7574Z" fill="url(#hb-fg-{{ $hbLogoUid }})"/>
    </g>
</svg>
