@extends('layouts.app')

@section('title', 'Keranjang — TOUCH')
@section('content')
    <x-site-header />

    <main id="main-content" class="container-shell pb-16 pt-10 sm:pt-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted">
            <a href="{{ route('home') }}" class="hover:text-accent">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-ink">Keranjang</span>
        </nav>

        <h1 class="mt-6 text-2xl font-extrabold tracking-tight sm:text-3xl">Keranjang belanja</h1>
        <p class="mt-2 text-sm text-muted">Harga dihitung ulang oleh sistem saat checkout.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-2xl border border-danger/40 bg-danger/10 px-4 py-3 text-sm text-danger" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($cart->items->isEmpty())
            <div class="mt-8 rounded-panel border border-dashed border-line bg-surface px-6 py-16 text-center">
                <p class="font-bold text-ink">Keranjang Anda masih kosong</p>
                <p class="mt-1 text-sm text-muted">Jelajahi koleksi dan tambahkan produk yang Anda suka.</p>
                <a href="{{ route('products.index') }}" class="mt-6 inline-flex rounded-full bg-accent px-6 py-3 text-xs font-bold text-panel-ink hover:bg-accent-hover">Jelajahi produk</a>
            </div>
        @else
            <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
                <div class="space-y-3">
                    @foreach ($cart->items as $item)
                        <article class="flex flex-wrap items-center gap-4 rounded-2xl border border-white/5 bg-surface p-4">
                            <img src="{{ $item->product?->image_path ?? '/images/products/product-01.svg' }}" alt="{{ $item->product?->name ?? 'Produk' }}"
                                 width="96" height="96" class="h-20 w-20 shrink-0 rounded-xl object-cover">

                            <div class="min-w-0 flex-1">
                                <p class="truncate font-bold text-ink">{{ $item->product?->name ?? 'Produk tidak tersedia' }}</p>
                                <p class="mt-1 text-sm text-muted">Rp {{ number_format($item->product?->price ?? 0, 0, ',', '.') }} / pcs</p>
                                <p class="mt-1 text-xs text-accent">Stok: {{ $item->product?->stock ?? 0 }}</p>
                            </div>

                            @unless ($item->custom_data)
                                <form method="POST" action="{{ route('member.cart.update', $item) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <label for="qty-{{ $item->id }}" class="sr-only">Jumlah {{ $item->product?->name }}</label>
                                    <input id="qty-{{ $item->id }}" name="quantity" type="number" min="1" max="{{ $item->product?->stock ?? 1 }}" value="{{ $item->quantity }}"
                                           class="w-20 rounded-xl border border-line bg-surface-raised px-3 py-2 text-sm text-center outline-none focus-visible:ring-2 focus-visible:ring-accent">
                                    <button type="submit" class="rounded-full border border-line px-4 py-2 text-xs font-bold text-ink hover:border-accent">Ubah</button>
                                </form>
                            @endunless

                            <form method="POST" action="{{ route('member.cart.remove', $item) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-muted hover:text-danger">Hapus</button>
                            </form>

                            @if ($item->custom_data)
                                @php $custom = $item->custom_data; @endphp
                                <div class="w-full border-t border-line pt-3">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-accent">Kustomisasi unit</p>
                                    <p class="mt-1 text-xs text-muted">Ukuran: <span class="font-bold text-ink">{{ $custom['size'] ?? '-' }}</span></p>

                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        @foreach (($custom['values'] ?? []) as $key => $values)
                                            @foreach ((array) $values as $value)
                                                @if ($value)
                                                    <span class="rounded-full bg-surface-raised px-2 py-1 text-[11px] text-ink">
                                                        {{ $key }}: {{ is_string($value) ? $value : 'gambar' }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    </div>

                                    <form method="POST" action="{{ route('member.cart.update-custom', $item) }}" class="mt-3 flex flex-wrap gap-2">
                                        @csrf @method('PATCH')
                                        <label for="custom-size-{{ $item->id }}" class="sr-only">Ukuran unit</label>
                                        <input id="custom-size-{{ $item->id }}" name="size" type="text" maxlength="50"
                                               value="{{ $custom['size'] ?? '' }}" placeholder="Ukuran"
                                               class="w-24 rounded-xl border border-line bg-surface-raised px-3 py-2 text-xs outline-none focus-visible:ring-2 focus-visible:ring-accent">
                                        <label for="custom-name-{{ $item->id }}" class="sr-only">Nama punggung</label>
                                        <input id="custom-name-{{ $item->id }}" name="back_name" type="text" maxlength="100"
                                               value="{{ $custom['values']['back_name'][0] ?? '' }}" placeholder="Nama punggung"
                                               class="min-w-40 flex-1 rounded-xl border border-line bg-surface-raised px-3 py-2 text-xs outline-none focus-visible:ring-2 focus-visible:ring-accent">
                                        <button type="submit" class="rounded-full border border-line px-4 py-2 text-xs font-bold text-ink hover:border-accent">Simpan</button>
                                    </form>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>

                <aside class="h-fit rounded-panel border border-white/5 bg-surface p-6">
                    <h2 class="text-lg font-bold">Ringkasan</h2>
                    <div class="mt-4 flex items-center justify-between text-sm text-muted">
                        <span>Total sementara</span>
                        <span class="text-lg font-extrabold text-ink">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <p class="mt-3 text-xs leading-relaxed text-muted">Total final dihitung ulang sistem saat checkout.</p>
                    <a href="{{ route('member.checkout.index') }}" class="mt-6 flex w-full items-center justify-center gap-2 rounded-full bg-accent px-5 py-3 text-xs font-bold text-panel-ink hover:bg-accent-hover">
                        Lanjut checkout
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </aside>
            </div>
        @endif
    </main>
@endsection
