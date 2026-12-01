@extends('layouts.app')

@section('content')
    <x-site-header />

    <main id="main-content" class="container-shell pb-16 pt-10 sm:pb-24 sm:pt-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted">
            <a href="{{ route('home') }}" class="hover:text-accent">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ route('products.index') }}" class="hover:text-accent">Produk</a>
            <span class="mx-2">/</span>
            <span class="text-ink">{{ $product['name'] }}</span>
        </nav>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div class="overflow-hidden rounded-panel bg-panel">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                     width="900" height="675" fetchpriority="high"
                     class="aspect-[4/3] w-full object-cover">
            </div>

            <div class="flex flex-col justify-center rounded-panel border border-white/5 bg-surface p-7 sm:p-10">
                <div class="flex items-center gap-3">
                    <x-badge :label="$product['category']" tone="muted" />
                    @if ($product['badge'])
                        <x-badge :label="$product['badge']" />
                    @endif
                </div>

                <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-ink sm:text-4xl">
                    {{ $product['name'] }}
                </h1>

                <div class="mt-3 flex items-center gap-1.5 text-sm text-muted">
                    <x-icon name="star" filled class="h-4 w-4 text-accent" />
                    <span class="font-semibold text-ink">{{ $product['rating'] }}</span>
                    <span>({{ $product['reviews'] }} ulasan)</span>
                </div>

                <p class="mt-6 text-3xl font-extrabold text-ink">{{ $product['price'] }}</p>
                <p class="mt-3 text-sm leading-relaxed text-muted">
                    Detail produk, pilihan varian, dan informasi stok akan ditampilkan dari data backend setelah modul katalog tersedia.
                </p>

                <div class="mt-8">
                    @guest
                        <a href="{{ route('login') }}"
                           class="inline-flex h-11 items-center gap-2 rounded-full bg-accent px-6 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                            Masuk untuk memesan
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <p class="mt-3 text-xs text-muted">
                            Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-accent">Daftar terlebih dahulu</a>.
                            Email Gmail akan diverifikasi sebelum Anda dapat order.
                        </p>
                    @else
                        @unless (auth()->user()->hasVerifiedEmail())
                            <a href="{{ route('verification.notice') }}"
                               class="inline-flex h-11 items-center gap-2 rounded-full bg-accent px-6 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                                Verifikasi email untuk memesan
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                            <p class="mt-3 text-xs text-muted">Tautan verifikasi dikirim ke {{ auth()->user()->email }}.</p>
                        @else
                            @if (! empty($productModel->customization))
                                <livewire:product-customizer :product="$productModel" />
                            @else
                                @if ($errors->any())
                                    <div class="mb-4 rounded-2xl border border-danger/40 bg-danger/10 px-4 py-3 text-sm text-danger" role="alert">
                                        <ul class="list-inside list-disc space-y-1">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('member.cart.add', $product['slug']) }}">
                                    @csrf

                                    @if (! empty($productModel->sizes))
                                        <fieldset>
                                            <legend class="text-xs font-bold uppercase tracking-wider text-muted">Ukuran</legend>
                                            <div class="mt-2 flex flex-wrap gap-2">
                                                @foreach ($productModel->sizes as $index => $size)
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="size" value="{{ $size }}" class="peer sr-only"
                                                               @checked(old('size', $index === 0 ? $size : null) === $size)>
                                                        <span class="inline-flex rounded-full border border-line bg-surface-raised px-4 py-2 text-xs font-bold text-ink transition peer-checked:border-accent peer-checked:bg-accent peer-checked:text-panel-ink peer-focus-visible:ring-2 peer-focus-visible:ring-accent">
                                                            {{ $size }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </fieldset>
                                    @endif

                                    <div class="mt-5">
                                        <label for="quantity" class="block text-xs font-bold uppercase tracking-wider text-muted">Jumlah</label>
                                        <input id="quantity" name="quantity" type="number" min="1" max="{{ max(1, $productModel->stock) }}"
                                               value="{{ old('quantity', 1) }}"
                                               class="mt-1.5 w-24 rounded-xl border border-line bg-surface-raised px-4 py-2.5 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                                    </div>

                                    <button type="submit"
                                            class="mt-6 inline-flex h-11 items-center gap-2 rounded-full bg-accent px-6 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                                        Tambah ke keranjang
                                        <x-icon name="arrow-right" class="h-4 w-4" />
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('member.cart.index') }}" class="mt-3 inline-block text-xs font-bold text-accent hover:text-accent-hover">Lihat keranjang</a>
                        @endunless
                    @endguest
                </div>
            </div>
        </div>

        <section class="mt-16" aria-labelledby="related-heading">
            <h2 id="related-heading" class="text-2xl font-extrabold tracking-tight text-ink">Produk lainnya</h2>
            <div class="mt-6">
                <x-product-grid :products="$related" />
            </div>
        </section>
    </main>

    <x-site-footer />
@endsection
