<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#101010">
    <title>@yield('title', 'Dashboard Administrator — TOUCH')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-page font-sans text-ink antialiased">
    <a href="#admin-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-accent focus:px-5 focus:py-2 focus:text-sm focus:font-bold focus:text-panel-ink">
        Lewati ke konten
    </a>

    <div class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
        {{-- Sidebar desktop: tetap terlihat saat halaman digulir --}}
        <aside class="sticky top-0 hidden h-screen flex-col border-r border-white/5 bg-surface lg:flex">
            <div class="flex h-16 shrink-0 items-center border-b border-white/5 px-6">
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-extrabold tracking-tight" aria-label="TOUCH admin">
                    TOUCH<span class="text-accent">.</span>
                    <span class="ml-2 rounded-full bg-surface-raised px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-muted">Admin</span>
                </a>
            </div>

            <nav class="no-scrollbar flex-1 space-y-1 overflow-y-auto px-3 py-5" aria-label="Navigasi administrator">
                @include('admin.partials.navigation')
            </nav>

            <div class="shrink-0 border-t border-white/5 p-4">
                <div class="flex items-center gap-3 rounded-2xl bg-surface-raised px-3 py-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent text-sm font-extrabold text-panel-ink">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-xs font-bold">{{ auth()->user()->name }}</span>
                        <span class="block truncate text-[11px] text-muted">{{ auth()->user()->email }}</span>
                    </span>
                </div>
            </div>
        </aside>

        <div class="min-w-0">
            {{-- Toggle drawer mobile (CSS-only, bisa ditutup dengan klik di luar) --}}
            <input type="checkbox" id="admin-drawer" class="peer sr-only" aria-label="Buka atau tutup menu administrator">

            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-white/5 bg-page/95 px-4 backdrop-blur sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <label for="admin-drawer"
                           class="flex h-10 w-10 shrink-0 cursor-pointer list-none items-center justify-center rounded-full border border-line bg-surface text-ink transition hover:border-accent hover:text-accent lg:hidden">
                        <x-icon name="menu" class="h-5 w-5" />
                        <span class="sr-only">Buka menu administrator</span>
                    </label>

                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-accent">Administrator</p>
                        <h1 class="truncate text-sm font-bold sm:text-base">@yield('heading', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener"
                       class="hidden items-center gap-2 rounded-full border border-line px-4 py-2 text-xs font-semibold text-muted transition hover:border-accent hover:text-accent sm:inline-flex">
                        Lihat website
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-full bg-surface-raised px-4 py-2 text-xs font-bold text-ink transition hover:bg-danger hover:text-white">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            {{-- Drawer mobile --}}
            <div class="fixed inset-0 z-40 hidden peer-checked:block lg:hidden">
                <label for="admin-drawer" class="absolute inset-0 bg-black/60 backdrop-blur-sm" aria-label="Tutup menu"></label>

                <aside class="absolute inset-y-0 left-0 flex w-[280px] max-w-[85vw] flex-col border-r border-line bg-surface shadow-2xl">
                    <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/5 px-5">
                        <a href="{{ route('admin.dashboard') }}" class="text-lg font-extrabold tracking-tight" aria-label="TOUCH admin">
                            TOUCH<span class="text-accent">.</span>
                        </a>
                        <label for="admin-drawer"
                               class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border border-line text-muted transition hover:border-accent hover:text-accent">
                            <x-icon name="close" class="h-4 w-4" />
                            <span class="sr-only">Tutup menu</span>
                        </label>
                    </div>

                    <nav class="no-scrollbar flex-1 space-y-1 overflow-y-auto px-3 py-5" aria-label="Navigasi administrator mobile">
                        @include('admin.partials.navigation')
                    </nav>

                    <div class="shrink-0 border-t border-white/5 p-4">
                        <div class="mb-3 flex items-center gap-3 rounded-2xl bg-surface-raised px-3 py-2.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-accent text-sm font-extrabold text-panel-ink">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-xs font-bold">{{ auth()->user()->name }}</span>
                                <span class="block truncate text-[11px] text-muted">{{ auth()->user()->email }}</span>
                            </span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full rounded-full bg-surface-raised py-2.5 text-xs font-bold text-ink hover:bg-danger hover:text-white">Keluar</button>
                        </form>
                    </div>
                </aside>
            </div>

            <main id="admin-content" class="px-4 py-6 sm:px-6 sm:py-8">
                @if (session('status'))
                    <div class="mb-6 rounded-2xl border border-success/40 bg-success/10 px-4 py-3 text-sm text-success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-danger/40 bg-danger/10 px-4 py-3 text-sm text-danger" role="alert">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
