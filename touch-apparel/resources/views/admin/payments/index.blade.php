@extends('layouts.admin')

@section('title', 'Pembayaran — Administrator TOUCH')
@section('heading', 'Pembayaran')

@section('content')
    <div class="rounded-panel border border-dashed border-line bg-surface px-6 py-16 text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-surface-raised text-accent">
            <x-icon name="star" class="h-6 w-6" />
        </span>
        <h2 class="mt-5 text-lg font-bold text-ink">Antrean verifikasi belum tersedia</h2>
        <p class="mx-auto mt-2 max-w-lg text-sm leading-relaxed text-muted">
            Bukti transfer dan tombol setujui/tolak akan tersedia setelah pembayaran manual dan upload bukti dari area member dibangun.
            File bukti transfer akan disimpan privat dan hanya dapat diakses pihak berwenang.
        </p>
    </div>
@endsection
