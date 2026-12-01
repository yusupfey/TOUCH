@props([
    'label' => '',
    'href' => null,
    'variant' => 'dark',
    'type' => 'button',
])

@php
    $classes = 'inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border transition duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-page disabled:cursor-not-allowed disabled:opacity-50';
    $classes .= $variant === 'accent'
        ? ' border-accent bg-accent text-panel-ink hover:bg-accent-hover'
        : ' border-line bg-surface-raised text-ink hover:border-accent hover:text-accent';
@endphp

@if ($href)
    <a href="{{ $href }}" aria-label="{{ $label }}" title="{{ $label }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" aria-label="{{ $label }}" title="{{ $label }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
