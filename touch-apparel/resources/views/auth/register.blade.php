@extends('layouts.app')

@section('content')
    <main id="main-content" class="container-shell flex min-h-screen items-center justify-center py-12">
        <div class="w-full max-w-md rounded-panel border border-white/5 bg-surface p-7 sm:p-10">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-ink" aria-label="TOUCH — ke beranda">
                TOUCH<span class="text-accent">.</span>
            </a>

            <h1 class="mt-8 text-2xl font-extrabold tracking-tight text-ink">Buat akun member</h1>
            <p class="mt-2 text-sm text-muted">Registrasi publik hanya membuat akun member. Satu email Gmail hanya untuk satu akun, dan verifikasi email wajib sebelum memesan.</p>

            @if ($errors->any())
                <div class="mt-6 rounded-2xl border border-danger/40 bg-danger/10 p-4 text-sm text-danger" role="alert">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-muted">Nama</label>
                    <input id="name" name="name" type="text" autocomplete="name" required autofocus
                           value="{{ old('name') }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm text-ink outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-muted">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                           value="{{ old('email') }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm text-ink outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-muted">Kata sandi</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm text-ink outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-muted">Konfirmasi kata sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm text-ink outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>

                <button type="submit"
                        class="w-full rounded-full bg-accent px-5 py-3 text-sm font-bold text-panel-ink transition hover:bg-accent-hover">
                    Daftar
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-muted">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-accent">Masuk</a>
            </p>
        </div>
    </main>
@endsection
