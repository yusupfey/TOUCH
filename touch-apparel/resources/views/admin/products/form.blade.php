@extends('layouts.admin')

@section('title', ($product->exists ? 'Edit' : 'Tambah').' Produk — TOUCH')
@section('heading', $product->exists ? 'Edit produk' : 'Tambah produk')

@section('content')
    @php
        $editing = $product->exists;
    @endphp

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}"
          class="rounded-panel border border-white/5 bg-surface p-6 sm:p-8">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="grid gap-5 lg:grid-cols-2">
            <div class="lg:col-span-2">
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-muted">Nama produk</label>
                <input id="name" name="name" type="text" required maxlength="150"
                       value="{{ old('name', $product->name) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>

            <div>
                <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-muted">Kategori</label>
                <select id="category_id" name="category_id" required
                        class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="price" class="block text-xs font-bold uppercase tracking-wider text-muted">Harga (Rp)</label>
                <input id="price" name="price" type="number" min="0" required
                       value="{{ old('price', $product->price) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>

            <div>
                <label for="stock" class="block text-xs font-bold uppercase tracking-wider text-muted">Stok awal</label>
                <input id="stock" name="stock" type="number" min="0" required
                       value="{{ old('stock', $product->stock) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>

            <div>
                <label for="badge" class="block text-xs font-bold uppercase tracking-wider text-muted">Badge</label>
                <input id="badge" name="badge" type="text" maxlength="30" placeholder="New / Sale"
                       value="{{ old('badge', $product->badge) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>

            <div>
                <label for="image" class="block text-xs font-bold uppercase tracking-wider text-muted">Foto produk</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-2.5 text-sm file:mr-3 file:rounded-full file:bg-accent file:px-3 file:py-1 file:text-xs file:font-bold file:text-panel-ink">
                <p class="mt-1.5 text-[11px] text-muted">JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan untuk mempertahankan gambar lama.</p>
            </div>

            <div>
                <label for="best_seller_rank" class="block text-xs font-bold uppercase tracking-wider text-muted">Ranking best seller</label>
                <input id="best_seller_rank" name="best_seller_rank" type="number" min="1"
                       value="{{ old('best_seller_rank', $product->best_seller_rank) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                <p class="mt-1.5 text-[11px] text-muted">Kosongkan jika tidak termasuk Top 10.</p>
            </div>

            <div class="lg:col-span-2">
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-muted">Deskripsi</label>
                <textarea id="description" name="description" rows="4" maxlength="2000"
                          class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <div class="mt-8 border-t border-line pt-6">
            <h3 class="text-sm font-bold text-ink">Ukuran produk</h3>
            <p class="mt-1 text-xs text-muted">Isi daftar ukuran, pisahkan dengan koma. Contoh: S, M, L, XL, XXL.</p>
            <textarea id="sizes" name="sizes" rows="2" maxlength="500"
                      class="mt-2 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">{{ old('sizes', implode(', ', $product->sizes ?? [])) }}</textarea>
        </div>

        <div class="mt-8 border-t border-line pt-6">
            <h3 class="text-sm font-bold text-ink">Kustomisasi jersey</h3>
            <p class="mt-1 text-xs leading-relaxed text-muted">
                Aktifkan field yang boleh diisi pembeli. Untuk teks/gambar, tentukan jumlah kolom yang muncul saat memesan.
            </p>

            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach ($slots as $key => $slot)
                    @php
                        $cfg = $product->customization[$key] ?? [];
                        $checked = old('custom.'.$key.'.enabled', ! empty($cfg));
                    @endphp
                    <div class="rounded-2xl border border-line bg-surface-raised p-4">
                        <label class="flex items-center gap-2 text-sm font-bold text-ink">
                            <input type="checkbox" name="custom[{{ $key }}][enabled]" value="1" @checked($checked) class="h-4 w-4 accent-accent">
                            {{ $slot['label'] }}
                        </label>
                        <p class="mt-1 text-[11px] text-muted">{{ $slot['position'] }}</p>

                        @if ($slot['fixed'])
                            <p class="mt-3 text-[11px] text-muted">Selalu satu kolom teks.</p>
                        @else
                            <div class="mt-3 grid grid-cols-2 gap-2">
                                <div>
                                    <label for="kind_{{ $key }}" class="block text-[11px] font-bold uppercase tracking-wider text-muted">Jenis</label>
                                    <select id="kind_{{ $key }}" name="custom[{{ $key }}][kind]"
                                            class="mt-1 w-full rounded-xl border border-line bg-surface px-3 py-2 text-xs outline-none focus-visible:ring-2 focus-visible:ring-accent">
                                        <option value="text" @selected(old('custom.'.$key.'.kind', $cfg['kind'] ?? 'text') === 'text')>Teks</option>
                                        <option value="image" @selected(old('custom.'.$key.'.kind', $cfg['kind'] ?? 'text') === 'image')>Gambar</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="count_{{ $key }}" class="block text-[11px] font-bold uppercase tracking-wider text-muted">Jumlah</label>
                                    <input id="count_{{ $key }}" type="number" min="1" max="10"
                                           name="custom[{{ $key }}][count]"
                                           value="{{ old('custom.'.$key.'.count', $cfg['count'] ?? 1) }}"
                                           class="mt-1 w-full rounded-xl border border-line bg-surface px-3 py-2 text-xs outline-none focus-visible:ring-2 focus-visible:ring-accent">
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-5">
            <label class="flex items-center gap-2 text-sm text-ink">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editing ? $product->is_active : true)) class="h-4 w-4 accent-accent">
                Aktif ditampilkan
            </label>
            <label class="flex items-center gap-2 text-sm text-ink">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="h-4 w-4 accent-accent">
                Produk pilihan homepage
            </label>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit" class="rounded-full bg-accent px-6 py-3 text-xs font-bold text-panel-ink hover:bg-accent-hover">
                {{ $editing ? 'Simpan perubahan' : 'Tambah produk' }}
            </button>
            <a href="{{ route('admin.products.index') }}" class="rounded-full border border-line px-6 py-3 text-xs font-bold text-muted hover:border-accent hover:text-ink">
                Batal
            </a>
        </div>
    </form>
@endsection
