@extends('layouts.app')

@section('content')
    <main id="main-content" class="container-shell flex min-h-screen items-center justify-center py-12">
        <div class="w-full max-w-md rounded-panel border border-white/5 bg-surface p-7 sm:p-10">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-ink" aria-label="TOUCH — ke beranda">
                TOUCH<span class="text-accent">.</span>
            </a>

            <h1 class="mt-8 text-2xl font-extrabold tracking-tight text-ink">Cek email Gmail Anda</h1>
            <p class="mt-2 text-sm leading-relaxed text-muted">
                Kami telah mengirim tautan verifikasi ke <span class="font-bold text-ink">{{ auth()->user()->email }}</span>.
                Verifikasi wajib dilakukan sebelum Anda dapat memesan.
            </p>

            @if (session('status') === 'verification-link-sent')
                <div class="mt-6 rounded-2xl border border-success/40 bg-success/10 px-4 py-3 text-sm text-success" role="status">
                    Tautan verifikasi baru telah dikirim.
                </div>
            @endif

            @if (config('mail.default') === 'log')
                <div class="mt-5 rounded-2xl border border-accent/40 bg-accent/10 px-4 py-3 text-xs leading-relaxed text-ink" role="note">
                    <p class="font-bold">Mode development (email belum dikirim)</p>
                    <p class="mt-1">
                        Kredensial Gmail belum diisi, jadi tautan verifikasi ditulis ke
                        <code class="rounded bg-surface-raised px-1">storage/logs/laravel.log</code>.
                        Isi <code>MAIL_USERNAME</code> dan <code>MAIL_PASSWORD</code> di <code>.env</code>
                        untuk mengirim ke email sungguhan.
                    </p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded-2xl border border-danger/40 bg-danger/10 px-4 py-3 text-sm text-danger" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}" class="mt-7">
                @csrf
                <button type="submit"
                        class="w-full rounded-full bg-accent px-5 py-3 text-sm font-bold text-panel-ink transition hover:bg-accent-hover">
                    Kirim ulang tautan verifikasi
                </button>
            </form>

            <p class="mt-4 text-xs leading-relaxed text-muted">
                Jika email tidak muncul, periksa folder spam. Pada lingkungan development tanpa kredensial Gmail,
                tautan verifikasi ditulis ke log aplikasi.
            </p>

            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button type="submit" class="text-xs font-bold text-muted hover:text-danger">Keluar</button>
            </form>
        </div>
    </main>
@endsection
