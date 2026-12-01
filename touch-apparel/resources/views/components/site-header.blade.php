@props([
    'categories' => [],
    'cartCount' => 0,
    'userName' => null,
])

@php
    $authUser = auth()->user();
    $isVerified = $authUser && $authUser->hasVerifiedEmail();
    // Nama tampilan diambil dari bagian sebelum '@' pada email.
    $displayName = $userName ?: ($authUser ? explode('@', $authUser->email)[0] : null);
@endphp

<header class="sticky top-0 z-40 border-b border-white/5 bg-page/90 backdrop-blur-md">
    <div class="container-shell flex h-16 items-center justify-between gap-4 sm:h-18">
        <a href="{{ route('home') }}" class="shrink-0 text-xl font-extrabold tracking-tight text-ink sm:text-2xl" aria-label="TOUCH — ke beranda">
            TOUCH<span class="text-accent">.</span>
        </a>

        <nav class="hidden items-center gap-6 lg:flex" aria-label="Navigasi utama">
            <a href="{{ route('home') }}"
               class="relative py-2 text-sm font-semibold transition hover:text-accent {{ request()->routeIs('home') ? 'text-ink after:opacity-100' : 'text-muted after:opacity-0 hover:after:opacity-100' }} after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-accent after:transition after:content-['']">
                Beranda
            </a>
            <a href="{{ route('products.index') }}"
               class="relative py-2 text-sm font-semibold transition hover:text-accent {{ request()->routeIs('products.*') ? 'text-ink after:opacity-100' : 'text-muted after:opacity-0 hover:after:opacity-100' }} after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-accent after:transition after:content-['']">
                Shop
            </a>
            @foreach (array_slice($categories, 0, 3) as $category)
                <a href="{{ route('products.index', ['category' => $category['slug']]) }}"
                   class="py-2 text-sm font-medium text-muted transition hover:text-accent">
                    {{ $category['name'] }}
                </a>
            @endforeach
            <a href="{{ route('home') }}#about" class="py-2 text-sm font-medium text-muted transition hover:text-accent">Tentang</a>
        </nav>

        <div class="flex items-center gap-2">
            @if ($authUser)
                {{-- Keranjang hanya muncul setelah login DAN email terverifikasi --}}
                @if ($isVerified)
                    <x-icon-button href="{{ route('member.cart.index') }}" label="Keranjang belanja" class="relative hidden sm:inline-flex">
                        <x-icon name="cart" class="h-5 w-5" />
                        @if ($cartCount > 0)
                            <span class="absolute -right-1 -top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-accent px-1 text-[10px] font-extrabold text-panel-ink">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </x-icon-button>
                @endif

                {{-- Menu akun: nama dari email + dropdown logout --}}
                <details class="relative">
                    <summary class="flex cursor-pointer list-none items-center gap-2 py-1.5 text-ink transition hover:text-accent [&::-webkit-details-marker]:hidden">
                        <x-icon name="user" class="h-4 w-4 shrink-0 text-accent" />
                        <span class="hidden max-w-28 truncate text-xs font-bold sm:inline">{{ $displayName }}</span>
                        <span class="sr-only">Buka menu akun</span>
                    </summary>

                    <div class="absolute right-0 top-12 z-50 w-56 rounded-2xl border border-line bg-surface p-2 shadow-2xl">
                        <div class="border-b border-line px-3 py-2.5">
                            <p class="truncate text-xs font-bold text-ink">{{ $displayName }}</p>
                            <p class="truncate text-[11px] text-muted">{{ $authUser->email }}</p>
                        </div>

                        <div class="py-1">
                            @if ($isVerified)
                                <a href="{{ route('member.cart.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm text-ink hover:bg-surface-raised hover:text-accent">
                                    <x-icon name="cart" class="h-4 w-4" /> Keranjang
                                </a>
                                <a href="{{ route('member.orders.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm text-ink hover:bg-surface-raised hover:text-accent">
                                    <x-icon name="filter" class="h-4 w-4" /> Pesanan saya
                                </a>
                            @else
                                <a href="{{ route('verification.notice') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm font-semibold text-accent hover:bg-surface-raised">
                                    <x-icon name="star" class="h-4 w-4" /> Verifikasi email
                                </a>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-line pt-1">
                            @csrf
                            <button type="submit" class="w-full rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-danger hover:bg-danger/10">
                                Keluar
                            </button>
                        </form>
                    </div>
                </details>
            @else
                <a href="{{ route('login') }}"
                   class="hidden rounded-full border border-line px-5 py-2 text-xs font-bold text-ink transition hover:border-accent hover:text-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent sm:inline-flex">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="hidden rounded-full bg-accent px-5 py-2 text-xs font-bold text-panel-ink transition hover:bg-accent-hover lg:inline-flex">
                    Daftar
                </a>
            @endif

            <details class="relative lg:hidden">
                <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-full border border-line bg-surface-raised text-ink [&::-webkit-details-marker]:hidden">
                    <x-icon name="menu" class="h-5 w-5" />
                    <span class="sr-only">Buka menu navigasi</span>
                </summary>
                <div class="absolute right-0 top-12 z-50 w-64 rounded-2xl border border-line bg-surface p-4 shadow-2xl">
                    <nav aria-label="Navigasi mobile" class="flex flex-col gap-1">
                        <a href="{{ route('home') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-surface-raised hover:text-accent">Beranda</a>
                        <a href="{{ route('products.index') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-surface-raised hover:text-accent">Shop</a>
                        @foreach ($categories as $category)
                            <a href="{{ route('products.index', ['category' => $category['slug']]) }}" class="rounded-xl px-3 py-2.5 text-sm text-muted hover:bg-surface-raised hover:text-accent">{{ $category['name'] }}</a>
                        @endforeach
                        <a href="{{ route('home') }}#about" class="rounded-xl px-3 py-2.5 text-sm text-muted hover:bg-surface-raised hover:text-accent">Tentang</a>
                        <a href="{{ route('home') }}#testimonials" class="rounded-xl px-3 py-2.5 text-sm text-muted hover:bg-surface-raised hover:text-accent">Testimonial</a>
                    </nav>

                    @if ($authUser)
                        <div class="mt-3 border-t border-line pt-3">
                            <p class="px-3 text-xs font-bold text-ink">{{ $displayName }}</p>
                            <p class="px-3 text-[11px] text-muted">{{ $authUser->email }}</p>
                            <div class="mt-2 flex flex-col gap-1">
                                @if ($isVerified)
                                    <a href="{{ route('member.cart.index') }}" class="rounded-xl px-3 py-2 text-sm text-ink hover:bg-surface-raised hover:text-accent">Keranjang</a>
                                    <a href="{{ route('member.orders.index') }}" class="rounded-xl px-3 py-2 text-sm text-ink hover:bg-surface-raised hover:text-accent">Pesanan saya</a>
                                @else
                                    <a href="{{ route('verification.notice') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-accent hover:bg-surface-raised">Verifikasi email</a>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                                @csrf
                                <button type="submit" class="w-full rounded-full bg-surface-raised py-2.5 text-xs font-bold text-danger hover:bg-danger hover:text-white">Keluar</button>
                            </form>
                        </div>
                    @else
                        <div class="mt-3 grid gap-2">
                            <a href="{{ route('login') }}" class="flex items-center justify-center rounded-full border border-line px-4 py-2.5 text-xs font-bold text-ink hover:border-accent">Masuk</a>
                            <a href="{{ route('register') }}" class="flex items-center justify-center rounded-full bg-accent px-4 py-2.5 text-xs font-bold text-panel-ink hover:bg-accent-hover">Daftar</a>
                        </div>
                    @endif
                </div>
            </details>
        </div>
    </div>
</header>
