@props([
    'brands' => [],
])

@if (count($brands) > 0)
    {{-- Hanya tampilkan brand/partner yang benar-benar memiliki izin. --}}
    <section class="container-shell" aria-label="Brand dan partner">
        <div class="overflow-hidden rounded-2xl bg-panel py-6">
            <div class="no-scrollbar flex items-center justify-start gap-10 overflow-x-auto px-6 sm:justify-center sm:gap-16">
                @foreach ($brands as $brand)
                    <span class="shrink-0 text-lg font-extrabold tracking-tight text-panel-ink/35 sm:text-2xl">
                        {{ $brand }}
                    </span>
                @endforeach
            </div>
        </div>
    </section>
@endif
