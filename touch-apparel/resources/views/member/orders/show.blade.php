@extends('layouts.app')

@section('title', 'Order '.$order->order_number.' — TOUCH')
@section('content')
    <x-site-header />

    <main id="main-content" class="container-shell pb-16 pt-10 sm:pt-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted">
            <a href="{{ route('member.orders.index') }}" class="hover:text-accent">Riwayat pesanan</a>
            <span class="mx-2">/</span>
            <span class="text-ink">{{ $order->order_number }}</span>
        </nav>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $order->order_number }}</h1>
            <x-badge :label="$order->status" :tone="$order->status === 'PENDING_PAYMENT' ? 'accent' : 'muted'" />
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
            <section class="rounded-panel border border-white/5 bg-surface p-6">
                <h2 class="text-lg font-bold">Item pesanan</h2>
                <ul class="mt-4 divide-y divide-white/5">
                    @foreach ($order->items as $item)
                        <li class="flex items-center justify-between gap-3 py-4">
                            <div class="min-w-0">
                                <p class="truncate font-bold text-ink">{{ $item->name_snapshot }}</p>
                                <p class="text-xs text-muted">{{ $item->quantity }} × Rp {{ number_format($item->price_snapshot, 0, ',', '.') }}</p>
                                @if ($item->custom_data)
                                    <p class="mt-1 text-[11px] text-accent">
                                        Ukuran {{ $item->custom_data['size'] ?? '-' }}
                                        @foreach (($item->custom_data['values'] ?? []) as $key => $values)
                                            @foreach ((array) $values as $value)
                                                @if ($value) &middot; {{ $key }}: {{ is_string($value) ? $value : 'gambar' }} @endif
                                            @endforeach
                                        @endforeach
                                    </p>
                                @endif
                            </div>
                            <p class="shrink-0 text-sm font-bold">Rp {{ number_format($item->price_snapshot * $item->quantity, 0, ',', '.') }}</p>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 flex items-center justify-between border-t border-line pt-4">
                    <span class="text-sm text-muted">Total</span>
                    <span class="text-xl font-extrabold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </section>

            <aside class="space-y-4">
                <div class="rounded-panel border border-white/5 bg-surface p-6">
                    <h2 class="text-sm font-bold">Informasi penerima</h2>
                    <p class="mt-3 text-sm text-ink">{{ $order->customer_name }}</p>
                    <p class="text-sm text-muted">{{ $order->phone }}</p>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $order->address }}</p>
                </div>

                <div class="rounded-panel border border-white/5 bg-surface p-6">
                    <h2 class="text-sm font-bold">Transfer ke</h2>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div><dt class="text-muted">Bank</dt><dd class="font-bold">{{ $bank['name'] ?? '-' }}</dd></div>
                        <div><dt class="text-muted">No. rekening</dt><dd class="font-bold">{{ $bank['number'] ?? '-' }}</dd></div>
                        <div><dt class="text-muted">Atas nama</dt><dd class="font-bold">{{ $bank['account'] ?? '-' }}</dd></div>
                    </dl>
                    <p class="mt-4 rounded-xl bg-surface-raised px-3 py-2.5 text-xs leading-relaxed text-muted">
                        Upload bukti transfer akan tersedia setelah modul pembayaran manual aktif. Jangan menganggap order lunas sebelum verifikasi administrator.
                    </p>
                </div>
            </aside>
        </div>
    </main>
@endsection
