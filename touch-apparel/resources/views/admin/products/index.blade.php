@extends('layouts.admin')

@section('title', 'Produk — Administrator TOUCH')
@section('heading', 'Produk')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted">Kelola katalog, harga, stok awal, dan produk yang tampil di homepage.</p>
        <a href="{{ route('admin.products.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
            <x-icon name="plus" class="h-4 w-4" />
            Tambah produk
        </a>
    </div>

    <livewire:admin.product-table />
@endsection
