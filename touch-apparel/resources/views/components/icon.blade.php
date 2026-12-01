@props([
    'name' => 'arrow-right',
    'class' => 'h-5 w-5',
    'filled' => false,
])

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
     fill="{{ $filled ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.75"
     stroke-linecap="round" stroke-linejoin="round"
     class="{{ $class }}" aria-hidden="true" focusable="false">
    @switch($name)
        @case('search')
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-3.6-3.6" />
            @break
        @case('arrow-right')
            <path d="M5 12h14" />
            <path d="m13 6 6 6-6 6" />
            @break
        @case('arrow-up-right')
            <path d="M7 17 17 7" />
            <path d="M8 7h9v9" />
            @break
        @case('cart')
            <path d="M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.1a2 2 0 0 0 2-1.6L20 8H6" />
            <circle cx="10" cy="20" r="1" />
            <circle cx="17" cy="20" r="1" />
            @break
        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16" />
            @break
        @case('close')
            <path d="M6 6l12 12M18 6 6 18" />
            @break
        @case('star')
            <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1L3.2 9.4l6.1-.9L12 3Z" />
            @break
        @case('play')
            <path d="M8 5.5 18 12 8 18.5v-13Z" />
            @break
        @case('heart')
            <path d="M20.8 8.6c0 4.4-8.8 10-8.8 10s-8.8-5.6-8.8-10a4.6 4.6 0 0 1 8.8-1.8 4.6 4.6 0 0 1 8.8 1.8Z" />
            @break
        @case('filter')
            <path d="M4 6h16M7 12h10M10 18h4" />
            @break
        @case('user')
            <circle cx="12" cy="8" r="4" />
            <path d="M4.5 20a7.5 7.5 0 0 1 15 0" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
    @endswitch
</svg>
