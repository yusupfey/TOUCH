@props([
    'content' => [],
])

<section class="container-shell" aria-labelledby="promo-heading">
    <div class="text-center">
        <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-accent">Made for you</p>
        <h2 id="promo-heading" class="mt-3 text-[26px] font-extrabold uppercase leading-[1.1] tracking-tight text-ink sm:text-[32px] lg:text-[40px]">
            {{ $content['title'] ?? 'Desain sesuai cerita Anda' }}
        </h2>
    </div>

    <div class="relative mt-6 min-h-[280px] overflow-hidden rounded-panel bg-surface sm:min-h-[400px]">
        <img src="{{ $content['image'] ?? '/images/banners/custom-design.svg' }}"
             alt="{{ $content['imageAlt'] ?? 'Banner koleksi custom design TOUCH' }}"
             width="1600" height="700" loading="lazy"
             class="absolute inset-0 h-full w-full object-cover object-center">

        <div class="absolute inset-0 flex flex-col items-center justify-center gap-5 bg-black/35 px-6 text-center">
            <p class="max-w-xl text-sm leading-relaxed text-white/90 sm:text-base">
                {{ $content['description'] ?? 'Wujudkan pakaian yang benar-benar merepresentasikan brand dan komunitas Anda.' }}
            </p>
            <a href="{{ $content['url'] ?? route('products.index') }}"
               class="inline-flex items-center gap-2 rounded-full bg-accent px-6 py-3 text-xs font-bold text-panel-ink transition hover:bg-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                {{ $content['ctaLabel'] ?? 'Jelajahi produk' }}
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</section>
