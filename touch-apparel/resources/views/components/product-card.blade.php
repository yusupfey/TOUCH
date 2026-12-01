@props([
    'product' => [],
])

<article class="group overflow-hidden rounded-2xl border border-white/5 bg-surface transition duration-200 hover:border-white/15">
    <div class="relative aspect-[4/3] overflow-hidden rounded-t-2xl bg-panel">
        <img src="{{ $product['image'] ?? '/images/products/product-01.svg' }}"
             alt="{{ $product['name'] ?? 'Produk fashion TOUCH' }}"
             width="640" height="480" loading="lazy"
             class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">

        @if (! empty($product['badge']))
            <div class="absolute left-3 top-3">
                <x-badge :label="$product['badge']" />
            </div>
        @endif

        <div class="absolute right-3 top-3 opacity-0 transition duration-200 group-hover:opacity-100 group-focus-within:opacity-100">
            <x-icon-button label="Simpan {{ $product['name'] ?? 'produk' }} ke favorit" class="h-9 w-9 border-transparent bg-panel text-panel-ink hover:bg-white hover:text-panel-ink">
                <x-icon name="heart" class="h-4 w-4" />
            </x-icon-button>
        </div>

        @if (! empty($product['unavailable']))
            <div class="absolute inset-0 flex items-center justify-center bg-page/70">
                <x-badge label="Sementara tidak tersedia" tone="danger" />
            </div>
        @endif
    </div>

    <div class="p-4">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-accent">
            {{ $product['category'] ?? 'Fashion' }}
        </p>

        <h3 class="mt-1.5 truncate text-base font-bold text-ink">
            <a href="{{ route('products.show', $product['slug'] ?? 'produk') }}" class="transition hover:text-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent">
                {{ $product['name'] ?? 'Produk tanpa nama' }}
            </a>
        </h3>

        @if (! empty($product['rating']))
            <div class="mt-2 flex items-center gap-1.5 text-xs text-muted">
                <x-icon name="star" filled class="h-3.5 w-3.5 text-accent" />
                <span class="font-semibold text-ink">{{ $product['rating'] }}</span>
                <span>({{ $product['reviews'] ?? 0 }} ulasan)</span>
            </div>
        @endif

        <div class="mt-4 flex items-end justify-between gap-3">
            <div>
                <p class="text-[11px] text-muted">Harga</p>
                <p class="text-lg font-extrabold text-ink">{{ $product['price'] ?? '-' }}</p>
            </div>
            <x-icon-button href="{{ route('products.show', $product['slug'] ?? 'produk') }}"
                           label="Lihat detail {{ $product['name'] ?? 'produk' }}"
                           variant="accent">
                <x-icon name="arrow-up-right" class="h-5 w-5" />
            </x-icon-button>
        </div>
    </div>
</article>
