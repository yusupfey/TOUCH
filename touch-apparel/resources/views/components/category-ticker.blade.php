@props([
    'categories' => [],
])

@if (count($categories) > 0)
    <div class="mt-10 overflow-hidden rounded-2xl border border-white/5 bg-surface-muted py-4 sm:mt-14">
        <div class="flex w-max animate-ticker items-center gap-8 whitespace-nowrap px-4 sm:gap-12">
            @foreach ([...$categories, ...$categories] as $category)
                <span class="flex items-center gap-8 text-lg font-extrabold tracking-tight text-ink/90 sm:gap-12 sm:text-2xl">
                    {{ $category['name'] }}
                    <x-icon name="star" filled class="h-4 w-4 shrink-0 text-accent" />
                </span>
            @endforeach
        </div>
    </div>
@endif
