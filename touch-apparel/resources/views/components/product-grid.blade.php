@props([
    'products' => [],
])

@if (count($products) > 0)
    <div class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 sm:gap-5 lg:grid-cols-3">
        @foreach ($products as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
@else
    {{-- Empty state: pesan jelas + opsi reset filter. --}}
    <div class="rounded-panel border border-dashed border-line bg-surface px-6 py-16 text-center">
        <p class="text-lg font-bold text-ink">Belum ada produk yang cocok</p>
        <p class="mx-auto mt-2 max-w-md text-sm text-muted">
            Coba ubah kata kunci atau kategori untuk melihat koleksi lainnya.
        </p>
        <a href="{{ route('products.index') }}"
           class="mt-6 inline-flex items-center gap-2 rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
            Reset filter
            <x-icon name="arrow-right" class="h-4 w-4" />
        </a>
    </div>
@endif
