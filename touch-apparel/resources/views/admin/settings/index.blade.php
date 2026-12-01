@extends('layouts.admin')

@section('title', 'Pengaturan site — Administrator TOUCH')
@section('heading', 'Pengaturan site')

@section('content')
    <section class="mb-6 max-w-3xl rounded-panel border border-white/5 bg-surface p-6" aria-labelledby="mail-status-heading">
        <h2 id="mail-status-heading" class="text-lg font-bold">Status email verifikasi</h2>

        @if ($mail['configured'])
            <p class="mt-2 text-sm text-success">Gmail SMTP sudah terkonfigurasi. Tautan verifikasi akan dikirim ke email member.</p>
        @else
            <p class="mt-2 text-sm text-accent">
                Belum terkonfigurasi. Email verifikasi saat ini ditulis ke <code>storage/logs/laravel.log</code>.
            </p>
            <p class="mt-2 text-xs leading-relaxed text-muted">
                Isi <code>MAIL_USERNAME</code>, <code>MAIL_PASSWORD</code> (App Password Gmail), dan
                <code>MAIL_FROM_ADDRESS</code> di <code>.env</code>, lalu jalankan
                <code>php artisan config:clear</code>. Uji dengan
                <code>php artisan mail:check nama@gmail.com</code>.
            </p>
        @endif

        <dl class="mt-4 grid gap-2 text-xs text-muted sm:grid-cols-3">
            <div><dt>Mailer</dt><dd class="font-bold text-ink">{{ $mail['mailer'] }}</dd></div>
            <div><dt>Username</dt><dd class="font-bold text-ink">{{ $mail['username'] ?: '-' }}</dd></div>
            <div><dt>From</dt><dd class="font-bold text-ink">{{ $mail['from'] ?: '-' }}</dd></div>
        </dl>
    </section>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl rounded-panel border border-white/5 bg-surface p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div class="grid gap-5 sm:grid-cols-2">
            @foreach ($settings as $setting)
                <div class="{{ in_array($setting->key, ['site_description'], true) ? 'sm:col-span-2' : '' }}">
                    <label for="setting_{{ $setting->key }}" class="block text-xs font-bold uppercase tracking-wider text-muted">{{ $setting->label }}</label>
                    <input id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]" type="text"
                           value="{{ old('settings.'.$setting->key, $setting->value) }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>
            @endforeach
        </div>

        <p class="mt-5 text-xs leading-relaxed text-muted">Informasi rekening ini akan dipakai pada instruksi pembayaran setelah modul pembayaran tersedia.</p>

        <div class="mt-8">
            <button type="submit" class="rounded-full bg-accent px-6 py-3 text-xs font-bold text-panel-ink hover:bg-accent-hover">Simpan pengaturan</button>
        </div>
    </form>
@endsection
