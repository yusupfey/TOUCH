@php
    $groups = [
        [
            'label' => 'Ringkasan',
            'items' => [
                ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'filter'],
            ],
        ],
        [
            'label' => 'Katalog',
            'items' => [
                ['route' => 'admin.products.index', 'label' => 'Produk', 'icon' => 'cart'],
                ['route' => 'admin.categories.index', 'label' => 'Kategori', 'icon' => 'filter'],
                ['route' => 'admin.stock.index', 'label' => 'Stok', 'icon' => 'plus'],
            ],
        ],
        [
            'label' => 'Penjualan',
            'items' => [
                ['route' => 'admin.orders.index', 'label' => 'Pesanan', 'icon' => 'cart'],
                ['route' => 'admin.payments.index', 'label' => 'Pembayaran', 'icon' => 'star'],
            ],
        ],
        [
            'label' => 'Konten',
            'items' => [
                ['route' => 'admin.landing-page.index', 'label' => 'Landing page', 'icon' => 'filter'],
                ['route' => 'admin.social-media.index', 'label' => 'Media sosial', 'icon' => 'play'],
                ['route' => 'admin.testimonials.index', 'label' => 'Testimoni', 'icon' => 'star'],
            ],
        ],
        [
            'label' => 'Pengaturan',
            'items' => [
                ['route' => 'admin.users.index', 'label' => 'Pengguna', 'icon' => 'user'],
                ['route' => 'admin.settings.index', 'label' => 'Pengaturan site', 'icon' => 'filter'],
            ],
        ],
    ];
@endphp

@foreach ($groups as $group)
    <p class="px-3 pb-1 pt-5 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted/60">{{ $group['label'] }}</p>

    @foreach ($group['items'] as $item)
        @php
            $pattern = $item['route'] === 'admin.dashboard' ? 'admin.dashboard' : $item['route'].'*';
            $active = request()->routeIs($pattern);
        @endphp
        <a href="{{ route($item['route']) }}"
           class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $active ? 'bg-accent/10 text-accent' : 'text-muted hover:bg-surface-raised hover:text-ink' }}"
           @if ($active) aria-current="page" @endif>
            <x-icon name="{{ $item['icon'] }}" class="h-4 w-4 shrink-0" />
            <span class="truncate">{{ $item['label'] }}</span>
        </a>
    @endforeach
@endforeach
