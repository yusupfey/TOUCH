@props([
    'items' => [],
])

@if (count($items) > 0)
    <section class="container-shell" aria-labelledby="social-heading">
        <x-section-heading eyebrow="Follow along" title="Our Social Media">
            <p id="social-heading" class="sr-only">Galeri konten media sosial</p>
        </x-section-heading>

        <div class="no-scrollbar mt-8 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2 sm:grid sm:grid-cols-3 sm:overflow-visible lg:grid-cols-6">
            @foreach ($items as $item)
                <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer"
                   class="group relative aspect-[3/4] w-40 shrink-0 snap-center overflow-hidden rounded-2xl bg-surface sm:w-auto"
                   aria-label="Buka konten {{ $item['platform'] }}">
                    <img src="{{ $item['image'] }}"
                         alt="{{ $item['caption'] ?? 'Konten ' . $item['platform'] }}"
                         width="450" height="600" loading="lazy"
                         class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                    <span class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-2 bg-gradient-to-t from-black/80 to-transparent px-3 pb-3 pt-8 text-[11px] font-semibold text-white">
                        <span class="truncate">{{ $item['platform'] }}</span>
                        @if (! empty($item['video']))
                            <x-icon name="play" filled class="h-4 w-4 shrink-0 text-accent" />
                        @endif
                    </span>
                </a>
            @endforeach
        </div>
    </section>
@endif
