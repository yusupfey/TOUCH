@props([
    'campaign' => [],
])

<article class="flex items-center gap-4 overflow-hidden rounded-panel border border-white/5 bg-surface p-3 sm:p-4">
    <img src="{{ $campaign['image'] ?? '/images/campaigns/featured-collection.svg' }}"
         alt="{{ $campaign['title'] ?? 'Koleksi pilihan TOUCH' }}"
         width="600" height="600" loading="lazy"
         class="h-20 w-24 shrink-0 rounded-2xl object-cover sm:h-24 sm:w-32">

    <div class="min-w-0 flex-1">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-accent">Featured collection</p>
        <h3 class="mt-1 truncate text-base font-bold text-ink sm:text-lg">
            {{ $campaign['title'] ?? 'Koleksi pilihan' }}
        </h3>
        <p class="mt-1 truncate text-xs text-muted">
            {{ $campaign['items'] ?? 8 }} item &middot; {{ $campaign['label'] ?? 'Edisi terbatas' }}
        </p>
    </div>

    <x-icon-button href="{{ $campaign['url'] ?? route('products.index') }}"
                   label="Lihat {{ $campaign['title'] ?? 'koleksi pilihan' }}"
                   variant="accent">
        <x-icon name="arrow-up-right" class="h-5 w-5" />
    </x-icon-button>
</article>
