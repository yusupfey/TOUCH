@props([
    'banner' => [],
    'campaign' => [],
])

<section class="container-shell pt-6 sm:pt-10" aria-labelledby="hero-heading">
    <div class="grid gap-4 lg:grid-cols-[minmax(0,1.12fr)_minmax(0,0.88fr)]">
        <div class="flex flex-col gap-4">
            <div class="hero-lines relative overflow-hidden rounded-panel bg-panel p-7 text-panel-ink sm:p-10 lg:p-12">
                <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-panel-ink/60">
                    {{ $banner['eyebrow'] ?? 'New season · 2026' }}
                </p>

                <h1 id="hero-heading" class="mt-5 max-w-xl text-[32px] font-extrabold leading-[1.05] tracking-tight sm:text-[48px] lg:text-[56px] xl:text-[64px]">
                    {{ $banner['title'] ?? 'Temukan gaya' }}
                    <span class="mt-1 inline-block rounded-lg bg-accent px-2.5 py-0.5 text-panel-ink">
                        {{ $banner['highlight'] ?? 'terbaikmu.' }}
                    </span>
                </h1>

                <p class="mt-5 max-w-lg text-sm leading-relaxed text-panel-ink/70 sm:text-base">
                    {{ $banner['description'] ?? 'Koleksi pakaian yang dibuat untuk menemani setiap cerita Anda.' }}
                </p>

                <form action="{{ route('products.index') }}" method="GET" role="search"
                      class="mt-7 flex w-full max-w-lg items-center gap-2 rounded-full border border-panel-ink/10 bg-white p-1.5 pl-4">
                    <label for="hero-search" class="sr-only">Cari produk</label>
                    <x-icon name="search" class="h-5 w-5 shrink-0 text-panel-ink/45" />
                    <input id="hero-search" name="q" type="search" autocomplete="off"
                           placeholder="Cari jaket, kemeja, atau koleksi..."
                           class="min-w-0 flex-1 bg-transparent py-2 text-sm text-panel-ink outline-none placeholder:text-panel-ink/40 focus-visible:outline-none">
                    <button type="submit"
                            class="inline-flex h-10 shrink-0 items-center gap-2 rounded-full bg-panel-ink px-5 text-xs font-bold text-panel transition hover:bg-panel-ink/85 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-panel">
                        Cari
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                </form>
            </div>

            <x-campaign-card :campaign="$campaign" />
        </div>

        <div class="relative min-h-[380px] overflow-hidden rounded-panel bg-surface sm:min-h-[520px] lg:min-h-0">
            <img src="{{ $banner['image'] ?? '/images/hero/hero-fashion.svg' }}"
                 alt="{{ $banner['imageAlt'] ?? 'Model mengenakan koleksi fashion TOUCH' }}"
                 width="900" height="1200" fetchpriority="high"
                 class="absolute inset-0 h-full w-full object-cover object-[center_32%]">

            <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 bg-gradient-to-t from-black/75 via-black/25 to-transparent p-5 sm:p-7">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-accent">Editorial 2026</p>
                    <p class="mt-1 text-xl font-bold text-white sm:text-2xl">Wear your story.</p>
                </div>
                <x-icon-button href="{{ route('products.index') }}" label="Belanja koleksi" variant="accent">
                    <x-icon name="arrow-up-right" class="h-5 w-5" />
                </x-icon-button>
            </div>
        </div>
    </div>
</section>
