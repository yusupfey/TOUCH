@extends('layouts.admin')

@section('title', 'Pesanan — Administrator TOUCH')
@section('heading', 'Pesanan')

@section('content')
    <div class="rounded-panel border border-dashed border-line bg-surface px-6 py-16 text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-surface-raised text-accent">
            <x-icon name="cart" class="h-6 w-6" />
        </span>
        <h2 class="mt-5 text-lg font-bold text-ink">Modul pesanan belum tersedia</h2>
        <p class="mx-auto mt-2 max-w-lg text-sm leading-relaxed text-muted">
            Daftar pesanan, detail item, dan riwayat status akan muncul setelah alur belanja member dibangun.
            Sesuai `PROJECT_FLOW.md`, data pesanan tidak dibuat secara contoh agar angka tetap jujur.
        </p>
    </div>
@endsection
