@props([
    'categories' => [],
    'active' => null,
    'sort' => null,
])

<div class="flex flex-wrap items-center justify-center gap-2">
    <a href="{{ route('products.index') }}"
       class="rounded-full border px-4 py-2 text-xs font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent {{ ! $active ? 'border-accent bg-accent text-panel-ink' : 'border-line bg-surface text-muted hover:border-accent hover:text-ink' }}">
        Semua
    </a>

    @foreach ($categories as $category)
        <a href="{{ route('products.index', ['category' => $category['slug']]) }}"
           class="rounded-full border px-4 py-2 text-xs font-bold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent {{ $active === $category['slug'] ? 'border-accent bg-accent text-panel-ink' : 'border-line bg-surface text-muted hover:border-accent hover:text-ink' }}">
            {{ $category['name'] }}
        </a>
    @endforeach

    <details class="relative">
        <summary class="flex cursor-pointer list-none items-center gap-2 rounded-full border border-line bg-surface px-4 py-2 text-xs font-bold text-ink transition hover:border-accent [&::-webkit-details-marker]:hidden">
            <x-icon name="filter" class="h-4 w-4 text-accent" />
            Filter
        </summary>
        <div class="absolute right-0 top-11 z-30 w-64 rounded-2xl border border-line bg-surface p-4 shadow-2xl">
            <form method="GET" action="{{ route('products.index') }}" class="space-y-3">
                @if ($active)
                    <input type="hidden" name="category" value="{{ $active }}">
                @endif

                <div>
                    <label for="filter-sort" class="block text-[11px] font-bold uppercase tracking-wider text-muted">Urutkan</label>
                    <select id="filter-sort" name="sort"
                            class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-3 py-2 text-sm text-ink outline-none focus-visible:ring-2 focus-visible:ring-accent">
                        <option value="">Default</option>
                        <option value="newest" @selected($sort === 'newest')>Terbaru</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Harga terendah</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Harga tertinggi</option>
                    </select>
                </div>

                <button type="submit"
                        class="w-full rounded-full bg-accent px-4 py-2 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                    Terapkan filter
                </button>
            </form>
        </div>
    </details>
</div>
