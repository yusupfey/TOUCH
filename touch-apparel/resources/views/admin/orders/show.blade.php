@extends('layouts.admin')

@section('title', 'Pesanan '.$order->order_number.' — Administrator TOUCH')
@section('heading', 'Detail pesanan')

@section('content')
    <nav aria-label="Breadcrumb" class="mb-5 text-xs text-muted">
        <a href="{{ route('admin.orders.index') }}" class="hover:text-accent">Daftar pesanan</a>
        <span class="mx-2">/</span>
        <span class="text-ink">{{ $order->order_number }}</span>
    </nav>

    <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <div class="space-y-6">
            <section class="rounded-panel border border-white/5 bg-surface p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-ink">{{ $order->order_number }}</h2>
                        <p class="mt-1 text-xs text-muted">{{ $order->created_at?->format('d M Y H:i') }}</p>
                    </div>
                    @php
                        $tone = match ($order->status) {
                            \App\Models\Order::COMPLETED, \App\Models\Order::PAID, \App\Models\Order::SHIPPED => 'accent',
                            \App\Models\Order::REJECTED_PAYMENT, \App\Models\Order::CANCELLED => 'danger',
                            default => 'muted',
                        };
                    @endphp
                    <x-badge :label="$order->status" :tone="$tone" />
                </div>

                <h3 class="mt-6 text-sm font-bold text-ink">Item pesanan</h3>
                <ul class="mt-3 divide-y divide-white/5">
                    @foreach ($order->items as $item)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-ink">{{ $item->name_snapshot }}</p>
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
                            <p class="shrink-0 font-bold">Rp {{ number_format($item->price_snapshot * $item->quantity, 0, ',', '.') }}</p>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-3 flex items-center justify-between border-t border-line pt-4">
                    <span class="text-sm text-muted">Total pesanan</span>
                    <span class="text-lg font-extrabold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </section>

            <section class="rounded-panel border border-white/5 bg-surface p-6">
                <h2 class="text-sm font-bold text-ink">Riwayat status</h2>
                @forelse ($order->statusHistories as $history)
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-white/5 pt-3 text-xs">
                        <span class="text-muted">{{ $history->from_status ?? '—' }} → <span class="font-bold text-ink">{{ $history->to_status }}</span></span>
                        <span class="text-muted">{{ $history->created_at?->format('d M Y H:i') }}</span>
                        @if ($history->note)
                            <span class="w-full text-muted">{{ $history->note }}</span>
                        @endif
                    </div>
                @empty
                    <p class="mt-3 text-sm text-muted">Belum ada perubahan status yang tercatat.</p>
                @endforelse
            </section>
        </div>

        <aside class="space-y-4">
            <section class="rounded-panel border border-white/5 bg-surface p-6">
                <h2 class="text-sm font-bold text-ink">Aksi pesanan</h2>

                @if ($order->status === \App\Models\Order::PENDING_PAYMENT)
                    <p class="mt-3 text-xs leading-relaxed text-muted">
                        Menunggu bukti transfer dari member. Detail pesanan ini dapat dilihat kapan saja; sistem akan mencatat status
                        <span class="font-bold text-ink">WAITING_VERIFICATION</span> otomatis saat member mengunggah bukti.
                    </p>
                @elseif ($order->status === \App\Models\Order::WAITING_VERIFICATION)
                    <p class="mt-3 text-xs leading-relaxed text-muted">
                        Bukti transfer sudah diunggah dan menunggu verifikasi administrator.
                    </p>
                    @if ($order->payment)
                        <a href="{{ route('admin.payments.show', $order->payment) }}"
                           class="mt-4 inline-flex w-full items-center justify-center rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                            Periksa pembayaran
                        </a>
                    @endif
                @elseif ($order->canShip())
                    <p class="mt-3 text-xs leading-relaxed text-muted">
                        Pembayaran terverifikasi. Masukkan nomor resi untuk menandai pesanan dikirim.
                    </p>
                    <form method="POST" action="{{ route('admin.orders.ship', $order) }}" class="mt-4 space-y-3">
                        @csrf
                        <label for="tracking_number" class="block text-xs font-bold text-muted">Nomor resi</label>
                        <input id="tracking_number" name="tracking_number" type="text" maxlength="100" required
                               value="{{ old('tracking_number') }}"
                               placeholder="Contoh: JNE1234567890"
                               class="w-full rounded-xl border border-line bg-surface-raised px-3 py-2.5 text-sm text-ink outline-none placeholder:text-muted/60 focus-visible:ring-2 focus-visible:ring-accent">
                        @error('tracking_number')
                            <p class="text-xs text-danger" role="alert">{{ $message }}</p>
                        @enderror
                        <button type="submit"
                                class="w-full rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                            Kirim
                        </button>
                    </form>
                @elseif ($order->canComplete())
                    <dl class="mt-3 space-y-2 text-xs">
                        <div class="flex justify-between gap-2"><dt class="text-muted">No. resi</dt><dd class="font-bold text-ink">{{ $order->tracking_number }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-muted">Dikirim</dt><dd class="font-bold text-ink">{{ $order->shipped_at?->format('d M Y H:i') }}</dd></div>
                    </dl>
                    <p class="mt-4 text-xs leading-relaxed text-muted">Pesanan sedang dalam pengiriman dan dapat dinyatakan selesai.</p>
                    <form method="POST" action="{{ route('admin.orders.complete', $order) }}" class="mt-4">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                            Selesaikan pesanan
                        </button>
                    </form>
                @elseif ($order->status === \App\Models\Order::COMPLETED)
                    <p class="mt-3 text-xs leading-relaxed text-success">Pesanan telah selesai pada {{ $order->completed_at?->format('d M Y H:i') }}.</p>
                @else
                    <p class="mt-3 text-xs leading-relaxed text-muted">Tidak ada aksi yang tersedia untuk status ini.</p>
                @endif
            </section>

            <section class="rounded-panel border border-white/5 bg-surface p-6">
                <h2 class="text-sm font-bold text-ink">Penerima</h2>
                <p class="mt-3 text-sm font-semibold text-ink">{{ $order->customer_name }}</p>
                <p class="text-xs text-muted">{{ $order->phone }}</p>
                <p class="mt-2 text-xs leading-relaxed text-muted">{{ $order->address }}</p>
                @if ($order->notes)
                    <p class="mt-3 border-t border-line pt-3 text-xs italic text-muted">“{{ $order->notes }}”</p>
                @endif
                <p class="mt-3 text-[11px] text-muted">Akun: {{ $order->user->name ?? '-' }} ({{ $order->user->email ?? '-' }})</p>
            </section>
        </aside>
    </div>
@endsection
