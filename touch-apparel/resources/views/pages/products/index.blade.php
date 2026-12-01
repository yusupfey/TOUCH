@extends('layouts.app')

@section('content')
    <x-site-header :categories="$categories" />

    <main id="main-content" class="container-shell pb-16 pt-10 sm:pb-24 sm:pt-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted">
            <a href="{{ route('home') }}" class="hover:text-accent">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-ink">Semua produk</span>
        </nav>

        <div class="mt-6">
            <x-section-heading eyebrow="Collection" title="Semua Produk"
                               description="Jelajahi seluruh koleksi yang tersedia.">
                <p class="sr-only">Daftar seluruh produk</p>
            </x-section-heading>
        </div>

        <div class="mt-8 flex flex-col items-stretch gap-4 lg:flex-row lg:items-center lg:justify-between">
            <form method="GET" action="{{ route('products.index') }}" role="search"
                  class="flex w-full max-w-md items-center gap-2 rounded-full border border-line bg-surface px-4 py-1.5">
                @if ($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif
                <label for="catalog-search" class="sr-only">Cari produk</label>
                <x-icon name="search" class="h-5 w-5 shrink-0 text-muted" />
                <input id="catalog-search" name="q" type="search" value="{{ $search }}"
                       placeholder="Cari nama produk..."
                       class="min-w-0 flex-1 bg-transparent py-2 text-sm text-ink outline-none placeholder:text-muted/60">
                <button type="submit"
                        class="rounded-full bg-accent px-4 py-2 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                    Cari
                </button>
            </form>

            <x-product-filter :categories="$categories" :active="$activeCategory" :sort="$sort" />
        </div>

        <p class="mt-8 text-xs text-muted">
            Menampilkan <span class="font-bold text-ink">{{ count($products) }}</span> produk
            @if ($search !== '')
                untuk “{{ $search }}”
            @endif
        </p>

        <div class="mt-4">
            <x-product-grid :products="$products" />
        </div>

        {{-- TODO Phase 2: pagination dari backend (filter tetap terbawa saat pindah halaman). --}}
    </main>

    <x-site-footer :categories="$categories" />
@endsection
