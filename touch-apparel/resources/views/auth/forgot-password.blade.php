@extends('layouts.app')

@section('content')
    <main id="main-content" class="container-shell flex min-h-screen items-center justify-center py-12">
        <div class="w-full max-w-md rounded-panel border border-white/5 bg-surface p-7 sm:p-10">
            <h1 class="text-2xl font-extrabold tracking-tight text-ink">Lupa kata sandi?</h1>
            <p class="mt-2 text-sm text-muted">Masukkan email Gmail Anda untuk menerima tautan reset.</p>

            @if (session('status'))
                <div class="mt-6 rounded-2xl border border-success/40 bg-success/10 px-4 py-3 text-sm text-success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded-2xl border border-danger/40 bg-danger/10 px-4 py-3 text-sm text-danger" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-muted">Email Gmail</label>
                    <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm text-ink outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>
                <button type="submit" class="w-full rounded-full bg-accent px-5 py-3 text-sm font-bold text-panel-ink hover:bg-accent-hover">
                    Kirim tautan reset
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-muted"><a href="{{ route('login') }}" class="font-semibold text-accent">Kembali ke login</a></p>
        </div>
    </main>
@endsection
