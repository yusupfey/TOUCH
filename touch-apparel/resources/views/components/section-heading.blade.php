@props([
    'eyebrow' => null,
    'title' => '',
    'description' => null,
    'align' => 'center',
])

@php
    $alignment = $align === 'left' ? 'text-left' : 'text-center';
@endphp

<div class="{{ $alignment }}">
    @if ($eyebrow)
        <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.22em] text-accent">{{ $eyebrow }}</p>
    @endif

    <h2 class="text-[26px] font-extrabold leading-[1.1] tracking-tight text-ink sm:text-[32px] lg:text-[40px]">
        {{ $title }}
    </h2>

    @if ($description)
        <p class="mt-4 max-w-2xl text-sm leading-relaxed text-muted sm:text-base {{ $align === 'center' ? 'mx-auto' : '' }}">
            {{ $description }}
        </p>
    @endif

    {{ $slot }}
</div>
