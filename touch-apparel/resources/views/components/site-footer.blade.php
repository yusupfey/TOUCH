@props([
    'categories' => [],
])

<footer class="container-shell pb-8">
    <div class="rounded-panel border border-white/5 bg-surface px-6 py-10 sm:px-10 sm:py-12">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div>
                <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-ink" aria-label="TOUCH — ke beranda">
                    TOUCH<span class="text-accent">.</span>
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-muted">
                    Fashion & konveksi dengan pendekatan editorial: potongan sederhana, detail yang diperhatikan.
                </p>
                <div class="mt-6">
                    <x-newsletter-form />
                </div>
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-ink">Editorial</h3>
                <ul class="mt-4 space-y-3 text-sm text-muted">
                    <li><a href="{{ route('home') }}#about" class="transition hover:text-accent">Tentang TOUCH</a></li>
                    <li><a href="{{ route('home') }}#best-sellers" class="transition hover:text-accent">Best sellers</a></li>
                    <li><a href="{{ route('home') }}#editorial" class="transition hover:text-accent">Cerita brand</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-ink">Get involved</h3>
                <ul class="mt-4 space-y-3 text-sm text-muted">
                    <li><a href="{{ route('home') }}#testimonials" class="transition hover:text-accent">Testimonial</a></li>
                    <li><a href="{{ route('home') }}#social" class="transition hover:text-accent">Media sosial</a></li>
                    <li><a href="{{ route('home') }}#ceo" class="transition hover:text-accent">Pesan dari brand</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-[0.18em] text-ink">Fashion</h3>
                <ul class="mt-4 space-y-3 text-sm text-muted">
                    <li><a href="{{ route('products.index') }}" class="transition hover:text-accent">Semua produk</a></li>
                    @foreach (array_slice($categories, 0, 3) as $category)
                        <li>
                            <a href="{{ route('products.index', ['category' => $category['slug']]) }}" class="transition hover:text-accent">
                                {{ $category['name'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-3 border-t border-line pt-6 text-xs text-muted sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} TOUCH. Seluruh hak dilindungi.</p>
            <p>Dibangun dengan perhatian pada detail.</p>
        </div>
    </div>
</footer>
