@extends('layouts.app')

@section('content')
    <main id="main-content" class="container-shell flex min-h-screen items-center justify-center py-12">
        <div class="w-full max-w-md rounded-panel border border-white/5 bg-surface p-7 sm:p-10">
            <h1 class="text-2xl font-extrabold tracking-tight text-ink">Buat kata sandi baru</h1>

            @if ($errors->any())
                <div class="mt-6 rounded-2xl border border-danger/40 bg-danger/10 px-4 py-3 text-sm text-danger" role="alert">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="mt-7 space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ request()->route('token') }}">

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-muted">Email Gmail</label>
                    <input id="email" name="email" type="email" required autofocus value="{{ old('email', request()->email) }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm text-ink outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-muted">Kata sandi baru</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm text-ink outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-muted">Konfirmasi kata sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm text-ink outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>
                <button type="submit" class="w-full rounded-full bg-accent px-5 py-3 text-sm font-bold text-panel-ink hover:bg-accent-hover">
                    Simpan kata sandi
                </button>
            </form>
        </div>
    </main>
@endsection
