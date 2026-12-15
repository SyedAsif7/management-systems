@php
    $coinSize = $size ?? 18;
    static $taqwaCoinSvgSeq = 0;
    $uid = 'tqCoin' . (++$taqwaCoinSvgSeq);
@endphp
<svg class="taqwa-coin-svg {{ $class ?? '' }}"
     width="{{ $coinSize }}"
     height="{{ $coinSize }}"
     viewBox="0 0 64 64"
     fill="none"
     xmlns="http://www.w3.org/2000/svg"
     aria-hidden="true"
     style="display: inline-block; vertical-align: -0.2em; flex-shrink: 0; filter: drop-shadow(0 2px 4px rgba(194, 65, 12, 0.28));">
    <defs>
        <linearGradient id="{{ $uid }}_rim" x1="10" y1="6" x2="54" y2="58" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#FFF266"/>
            <stop offset="45%" stop-color="#FFC40C"/>
            <stop offset="100%" stop-color="#E65100"/>
        </linearGradient>
        <linearGradient id="{{ $uid }}_face" x1="14" y1="12" x2="50" y2="52" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#FFE033"/>
            <stop offset="42%" stop-color="#FF9A00"/>
            <stop offset="100%" stop-color="#F24900"/>
        </linearGradient>
        <linearGradient id="{{ $uid }}_shine" x1="16" y1="10" x2="38" y2="34" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.55"/>
            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/>
        </linearGradient>
    </defs>
    {{-- Outer metallic gold-orange rim --}}
    <circle cx="32" cy="32" r="30" fill="url(#{{ $uid }}_rim)"/>
    {{-- Recessed inner bevel groove --}}
    <circle cx="32" cy="32" r="25.5" fill="#D44A00"/>
    {{-- Vibrant energetic orange-gold coin face --}}
    <circle cx="32" cy="32" r="24" fill="url(#{{ $uid }}_face)"/>
    {{-- Subtle top-left glossy highlight --}}
    <path d="M13 24C16.5 14.5 25.5 10 35 10.5C24.5 12 17.5 18 14.5 27C13.8 25.8 13.3 25 13 24Z" fill="url(#{{ $uid }}_shine)"/>
    {{-- Crisp tilted energetic white lightning bolt --}}
    <path d="M36.8 12.2L21.5 34.4H31.8L27.4 51.8L43.2 29.4H32.6L36.8 12.2Z" fill="#FFFFFF"/>
</svg>
