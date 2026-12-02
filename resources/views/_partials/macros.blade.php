@php
    $width = $width ?? '28';
@endphp

<span class="text-primary">
    <svg
        width="{{ $width }}"
        height="{{ $width }}"
        viewBox="0 0 32 32"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        role="img"
        aria-label="EV Reservation"
    >
        <rect x="2" y="2" width="28" height="28" rx="8" fill="currentColor" fill-opacity=".16" />
        <path d="M18.5 5.5 9 17h6l-1.5 9.5L23 14h-6l1.5-8.5Z" fill="currentColor" />
    </svg>
</span>
