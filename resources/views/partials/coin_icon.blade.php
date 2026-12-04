@php $coinSize = $size ?? 16; @endphp
<svg class="taqwa-coin-svg {{ $class ?? '' }}"
     width="{{ $coinSize }}"
     height="{{ $coinSize }}"
     viewBox="0 0 24 24"
     fill="none"
     xmlns="http://www.w3.org/2000/svg"
     aria-hidden="true"
     style="display: inline-block; vertical-align: -0.18em; flex-shrink: 0;">
    <circle cx="12" cy="12" r="11" fill="#F59E0B"/>
    <circle cx="12" cy="12" r="9.8" fill="#FFA600"/>
    <path d="M13.4 4.8L7.4 13.1H11.5L10.6 19.2L16.6 10.9H12.5L13.4 4.8Z" fill="#FFFFFF"/>
</svg>
