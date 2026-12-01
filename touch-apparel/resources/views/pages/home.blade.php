@extends('layouts.app')

@section('content')
    <x-site-header :categories="$categories" />

    <main id="main-content" class="space-y-14 pb-14 sm:space-y-20 sm:pb-20 lg:space-y-24 lg:pb-24">
        {{-- 1. Hero + campaign card --}}
        <x-hero-section :banner="$banner" :campaign="$campaign" />

        {{-- 2. Category ticker / marquee --}}
        <x-category-ticker :categories="$categories" />

        {{-- 3. About --}}
        <section id="about" class="container-shell" aria-labelledby="about-heading">
            <div class="grid items-center gap-4 lg:grid-cols-2 lg:gap-6">
                <div class="relative min-h-[260px] overflow-hidden rounded-panel bg-surface sm:min-h-[360px]">
                    <img src="{{ $about['image'] }}" alt="{{ $about['imageAlt'] ?? 'Ilustrasi tentang brand TOUCH' }}"
                         width="900" height="700" loading="lazy"
                         class="absolute inset-0 h-full w-full object-cover">
                </div>
                <div class="rounded-panel border border-white/5 bg-surface p-7 sm:p-10">
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-accent">{{ $about['eyebrow'] ?? 'Tentang kami' }}</p>
                    <h2 id="about-heading" class="mt-4 text-[26px] font-extrabold leading-[1.1] tracking-tight text-ink sm:text-[32px] lg:text-[40px]">
                        {{ $about['title'] }}
                    </h2>
                    <p class="mt-5 text-sm leading-relaxed text-muted sm:text-base">
                        {{ $about['description'] }}
                    </p>
                    <a href="{{ $about['ctaUrl'] ?? route('products.index') }}"
                       class="mt-7 inline-flex items-center gap-2 rounded-full bg-accent px-5 py-3 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                        {{ $about['ctaLabel'] ?? 'Lihat koleksi' }}
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </section>

        {{-- 4. Our Products — maksimal 10 produk pilihan --}}
        <section id="products" class="container-shell" aria-labelledby="products-heading">
            <x-section-heading eyebrow="Curated for you" title="Our Products"
                               description="Sepuluh pilihan dari koleksi yang tersedia.">
                <p id="products-heading" class="sr-only">Daftar produk pilihan</p>
            </x-section-heading>

            <div class="mt-8">
                <x-product-filter :categories="$categories" />
            </div>

            <div class="mt-8">
                <x-product-grid :products="$featuredProducts" />
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-line px-6 py-3 text-xs font-bold text-ink transition hover:border-accent hover:text-accent">
                    Show all products
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </section>

        {{-- 5. Top 10 Best Sellers --}}
        <section id="best-sellers" class="container-shell" aria-labelledby="best-heading">
            <x-section-heading eyebrow="Most loved" title="Top 10 Best Sellers"
                               description="Produk yang paling banyak dipilih oleh pelanggan.">
                <p id="best-heading" class="sr-only">Produk terlaris</p>
            </x-section-heading>
            <div class="mt-8">
                <x-product-grid :products="$bestSellers" />
            </div>
        </section>

        {{-- 6. Editorial / Brand story --}}
        <div id="editorial">
            <x-editorial-section :content="$editorial" />
        </div>

        {{-- 7. Custom design / promo banner --}}
        <x-promo-banner :content="$promo" />

        {{-- 8. Brand logo strip --}}
        <x-brand-logo-strip :brands="$brands" />

        {{-- 9. Our Social Media --}}
        <div id="social">
            <x-social-gallery :items="$social" />
        </div>

        {{-- 10. Testimonials --}}
        <section id="testimonials" class="container-shell" aria-labelledby="testimonials-heading">
            <x-section-heading eyebrow="Words from members" title="Testimonials">
                <p id="testimonials-heading" class="sr-only">Testimoni pelanggan</p>
            </x-section-heading>

            <div class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach ($testimonials as $testimonial)
                    <figure class="rounded-2xl border border-white/5 bg-surface p-6">
                        <div class="flex gap-1 text-accent" aria-label="Penilaian lima bintang">
                            @for ($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)
                                <x-icon name="star" filled class="h-4 w-4" />
                            @endfor
                        </div>
                        <blockquote class="mt-4 text-sm leading-relaxed text-ink">
                            “{{ $testimonial['quote'] }}”
                        </blockquote>
                        <figcaption class="mt-5 text-xs text-muted">
                            <span class="font-bold text-ink">{{ $testimonial['name'] }}</span>
                            &middot; {{ $testimonial['role'] }}
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>

        {{-- 11. CEO / brand friendly message --}}
        <section id="ceo" class="container-shell" aria-labelledby="ceo-heading">
            <div class="grid items-center gap-4 rounded-panel border border-white/5 bg-surface p-7 sm:p-10 lg:grid-cols-[200px_1fr] lg:gap-8">
                <img src="{{ $ceo['image'] }}"
                     alt="Foto perwakilan brand TOUCH"
                     width="400" height="500" loading="lazy"
                     class="h-40 w-40 rounded-2xl object-cover sm:h-48 sm:w-48">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-accent">A note from us</p>
                    <h2 id="ceo-heading" class="mt-3 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                        {{ $ceo['title'] }}
                    </h2>
                    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-muted sm:text-base">{{ $ceo['body'] }}</p>
                    <p class="mt-4 text-xs font-bold text-ink">{{ $ceo['name'] }} <span class="font-normal text-muted">&middot; {{ $ceo['role'] }}</span></p>
                </div>
            </div>
        </section>
    </main>

    <x-site-footer :categories="$categories" />
@endsection
