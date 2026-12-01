@props([
    'label' => 'New',
    'tone' => 'accent',
])

@php
    $toneClass = match ($tone) {
        'accent' => 'bg-accent text-panel-ink',
        'danger' => 'bg-danger text-white',
        default => 'bg-surface-raised text-ink',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider ' . $toneClass]) }}>
    {{ $label }}
</span>
