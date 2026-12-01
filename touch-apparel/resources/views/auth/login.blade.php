@extends('layouts.app')

@section('content')
    <main id="main-content" class="container-shell flex min-h-screen items-center justify-center py-12">
        <div class="w-full max-w-md rounded-panel border border-white/5 bg-surface p-7 sm:p-10">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-ink" aria-label="TOUCH — ke beranda">
                TOUCH<span class="text-accent">.</span>
            </a>

            <h1 class="mt-8 text-2xl font-extrabold tracking-tight text-ink">Masuk ke akun Anda</h1>
            <p class="mt-2 text-sm text-muted">Kelola profil, pesanan, dan koleksi favorit Anda.</p>

            @if ($errors->any())
                <div class="mt-6 rounded-2xl border border-danger/40 bg-danger/10 p-4 text-sm text-danger" role="alert">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-muted">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required autofocus
                           value="{{ old('email') }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm text-ink outline-none placeholder:text-muted/60 focus-visible:ring-2 focus-visible:ring-accent">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-muted">Kata sandi</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm text-ink outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>

                <label class="flex items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-line bg-surface-raised accent-accent">
                    Ingat saya
                </label>

                <button type="submit"
                        class="w-full rounded-full bg-accent px-5 py-3 text-sm font-bold text-panel-ink transition hover:bg-accent-hover">
                    Masuk
                </button>
            </form>

            <div class="mt-6 flex items-center justify-between text-xs text-muted">
                <a href="{{ route('password.request') }}" class="hover:text-accent">Lupa kata sandi?</a>
                <a href="{{ route('register') }}" class="font-semibold text-accent hover:text-accent-hover">Daftar member</a>
            </div>
        </div>
    </main>
@endsection
