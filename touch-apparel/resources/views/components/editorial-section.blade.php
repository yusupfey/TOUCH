@props([
    'content' => [],
])

<section class="container-shell" aria-labelledby="editorial-heading">
    <div class="grid gap-4 lg:grid-cols-2 lg:gap-6">
        <div class="relative min-h-[320px] overflow-hidden rounded-panel bg-surface sm:min-h-[440px]">
            <img src="{{ $content['image'] ?? '/images/editorial/brand-story.svg' }}"
                 alt="{{ $content['imageAlt'] ?? 'Suasana workshop dan proses pembuatan pakaian TOUCH' }}"
                 width="900" height="1100" loading="lazy"
                 class="absolute inset-0 h-full w-full object-cover object-center">
        </div>

        <div class="flex flex-col justify-center rounded-panel border border-white/5 bg-surface p-7 sm:p-10">
            <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-accent">Our story</p>
            <h2 id="editorial-heading" class="mt-4 text-[26px] font-extrabold leading-[1.1] tracking-tight text-ink sm:text-[32px] lg:text-[40px]">
                {{ $content['title'] ?? 'Dibuat dengan niat, dipakai dengan percaya diri.' }}
            </h2>
            <p class="mt-5 text-sm leading-relaxed text-muted sm:text-base">
                {{ $content['body'] ?? 'Kami percaya pakaian bukan sekadar tampilan. Setiap potongan dirancang agar terasa pas, nyaman, dan tetap relevan untuk keseharian Anda.' }}
            </p>

            <div class="mt-8 grid gap-3 sm:grid-cols-2">
                @foreach (($content['values'] ?? []) as $value)
                    <div class="rounded-2xl border border-white/5 bg-surface-raised p-4">
                        <p class="text-sm font-bold text-ink">{{ $value['title'] }}</p>
                        <p class="mt-1.5 text-xs leading-relaxed text-muted">{{ $value['body'] }}</p>
                    </div>
                @endforeach
            </div>

            @if (! empty($content['ctaUrl']))
                <a href="{{ $content['ctaUrl'] }}"
                   class="mt-8 inline-flex w-fit items-center gap-2 rounded-full bg-accent px-5 py-3 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                    {{ $content['ctaLabel'] ?? 'Pelajari lebih lanjut' }}
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            @endif
        </div>
    </div>
</section>
