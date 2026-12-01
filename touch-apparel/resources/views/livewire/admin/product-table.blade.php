<div>
    <div class="mb-5 flex flex-wrap gap-3">
        <div class="min-w-[220px] flex-1">
            <label for="product-search" class="sr-only">Cari produk</label>
            <input id="product-search" type="search" wire:model.live="search" placeholder="Cari nama produk..."
                   class="w-full rounded-xl border border-line bg-surface px-4 py-2.5 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
        </div>
        <div>
            <label for="product-category" class="sr-only">Filter kategori</label>
            <select id="product-category" wire:model.live="category"
                    class="rounded-xl border border-line bg-surface px-4 py-2.5 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                <option value="">Semua kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="product-per-page" class="sr-only">Jumlah per halaman</label>
            <select id="product-per-page" wire:model.live="perPage"
                    class="rounded-xl border border-line bg-surface px-4 py-2.5 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                <option value="10">10 / halaman</option>
                <option value="20">20 / halaman</option>
                <option value="50">50 / halaman</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto rounded-panel border border-white/5 bg-surface">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-surface-raised text-[11px] uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($products as $product)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image_path }}" alt="" width="48" height="48"
                                     class="h-12 w-12 shrink-0 rounded-xl object-cover">
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-ink">{{ $product->name }}</p>
                                    <p class="text-xs text-muted">{{ $product->category?->name ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-ink">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 {{ $product->stock <= 5 ? 'text-danger' : 'text-ink' }}">{{ $product->stock }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1.5">
                                <x-badge :label="$product->is_active ? 'Aktif' : 'Arsip'" :tone="$product->is_active ? 'accent' : 'muted'" />
                                @if ($product->is_featured)
                                    <x-badge label="Unggulan" tone="muted" />
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1.5">
                                <x-icon-button href="{{ route('admin.products.edit', $product) }}" label="Edit {{ $product->name }}">
                                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                                </x-icon-button>
                                <x-icon-button label="Ubah status aktif" wire:click="toggleActive({{ $product->id }})">
                                    <x-icon name="filter" class="h-4 w-4" />
                                </x-icon-button>
                                <x-icon-button label="Ubah produk unggulan" wire:click="toggleFeatured({{ $product->id }})">
                                    <x-icon name="star" class="h-4 w-4" />
                                </x-icon-button>
                                <x-icon-button label="Arsipkan {{ $product->name }}" wire:click="confirmDelete({{ $product->id }})">
                                    <x-icon name="close" class="h-4 w-4" />
                                </x-icon-button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center">
                            <p class="font-bold text-ink">Tidak ada produk</p>
                            <p class="mt-1 text-sm text-muted">Coba kata kunci atau filter lain.</p>
                            <button type="button" wire:click="resetFilters"
                                    class="mt-4 rounded-full border border-line px-4 py-2 text-xs font-bold text-ink hover:border-accent">
                                Reset filter
                            </button>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $products->links() }}</div>

    @if ($confirmingDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-sm rounded-panel border border-line bg-surface p-6">
                <h3 class="text-lg font-bold">Arsipkan produk ini?</h3>
                <p class="mt-2 text-sm text-muted">Produk akan disembunyikan dari katalog, bukan dihapus permanen.</p>
                <div class="mt-6 flex gap-3">
                    <button type="button" wire:click="delete" class="rounded-full bg-danger px-5 py-2.5 text-xs font-bold text-white">Ya, arsipkan</button>
                    <button type="button" wire:click="$set('confirmingDelete', null)" class="rounded-full border border-line px-5 py-2.5 text-xs font-bold text-ink">Batal</button>
                </div>
            </div>
        </div>
    @endif
</div>
