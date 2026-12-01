@extends('layouts.app')

@section('title', 'Riwayat Order — TOUCH')
@section('content')
    <x-site-header />

    <main id="main-content" class="container-shell pb-16 pt-10 sm:pt-14">
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Riwayat pesanan</h1>
        <p class="mt-2 text-sm text-muted">Hanya pesanan milik Anda yang ditampilkan.</p>

        @if ($orders->isEmpty())
            <div class="mt-8 rounded-panel border border-dashed border-line bg-surface px-6 py-16 text-center">
                <p class="font-bold text-ink">Belum ada pesanan</p>
                <a href="{{ route('products.index') }}" class="mt-5 inline-flex rounded-full bg-accent px-6 py-3 text-xs font-bold text-panel-ink hover:bg-accent-hover">Mulai belanja</a>
            </div>
        @else
            <div class="mt-8 space-y-3">
                @foreach ($orders as $order)
                    <a href="{{ route('member.orders.show', $order) }}" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-white/5 bg-surface p-5 transition hover:border-accent/50">
                        <div>
                            <p class="font-bold text-ink">{{ $order->order_number }}</p>
                            <p class="mt-1 text-xs text-muted">{{ $order->created_at->format('d M Y H:i') }} &middot; {{ $order->items->count() }} item</p>
                        </div>
                        <div class="text-right">
                            @php
                                $tone = match ($order->status) {
                                    \App\Models\Order::PENDING_PAYMENT, \App\Models\Order::PAID, \App\Models\Order::SHIPPED, \App\Models\Order::COMPLETED => 'accent',
                                    \App\Models\Order::REJECTED_PAYMENT, \App\Models\Order::CANCELLED => 'danger',
                                    default => 'muted',
                                };
                            @endphp
                            <x-badge :label="$order->status" :tone="$tone" />
                            <p class="mt-2 text-sm font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </main>
@endsection
