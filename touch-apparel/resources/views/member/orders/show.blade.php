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
            @php
                $orderTone = match ($order->status) {
                    \App\Models\Order::PAID, \App\Models\Order::SHIPPED, \App\Models\Order::COMPLETED, \App\Models\Order::PENDING_PAYMENT => 'accent',
                    \App\Models\Order::REJECTED_PAYMENT, \App\Models\Order::CANCELLED => 'danger',
                    default => 'muted',
                };
            @endphp
            <x-badge :label="$order->status" :tone="$orderTone" />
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
                        Transfer sesuai nominal order. Jangan menganggap order lunas sebelum verifikasi administrator.
                    </p>
                </div>

                <div class="rounded-panel border border-white/5 bg-surface p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-sm font-bold">Bukti transfer</h2>
                        @if ($order->payment)
                            @php
                                $paymentTone = match ($order->payment->status) {
                                    \App\Models\Payment::VERIFIED => 'accent',
                                    \App\Models\Payment::REJECTED => 'danger',
                                    default => 'muted',
                                };
                            @endphp
                            <x-badge :label="$order->payment->status" :tone="$paymentTone" />
                        @endif
                    </div>

                    @if ($order->canUploadProof())
                        @if ($order->payment?->status === \App\Models\Payment::REJECTED)
                            <p class="mt-3 rounded-xl border border-danger/40 bg-danger/10 px-3 py-2.5 text-xs leading-relaxed text-danger" role="alert">
                                Bukti sebelumnya ditolak: {{ $order->payment->rejection_reason }}<br>
                                Silakan unggah bukti transfer terbaru.
                            </p>
                        @else
                            <p class="mt-3 text-xs leading-relaxed text-muted">
                                Setelah melakukan transfer, unggah buktinya di sini. Format JPG, PNG, WebP, atau PDF, maksimal 5 MB.
                            </p>
                        @endif

                        <form method="POST" action="{{ route('member.orders.payment-proof.store', $order) }}"
                              enctype="multipart/form-data" class="mt-4 space-y-3">
                            @csrf
                            <label for="proof" class="block text-xs font-bold uppercase tracking-wider text-muted">File bukti transfer</label>
                            <input id="proof" name="proof" type="file"
                                   accept="image/jpeg,image/png,image/webp,application/pdf" required
                                   class="block w-full rounded-xl border border-line bg-surface-raised px-3 py-2.5 text-sm text-ink transition focus-visible:ring-2 focus-visible:ring-accent file:mr-3 file:rounded-full file:bg-accent file:px-4 file:py-1.5 file:text-xs file:font-bold file:text-panel-ink hover:file:bg-accent-hover">
                            @error('proof')
                                <p class="text-xs text-danger" role="alert">{{ $message }}</p>
                            @enderror
                            <button type="submit"
                                    class="rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                                Kirim bukti transfer
                            </button>
                        </form>
                    @elseif ($order->payment?->latestProof)
                        <p class="mt-3 text-xs leading-relaxed text-muted">
                            @if ($order->payment->status === \App\Models\Payment::VERIFIED)
                                Pembayaran terverifikasi. Bukti transfer disimpan privat.
                            @else
                                Bukti sudah dikirim dan menunggu verifikasi administrator. Jangan menganggap order lunas sebelum verifikasi.
                            @endif
                        </p>
                        <a href="{{ route('member.orders.payment-proof', $order) }}" target="_blank" rel="noopener"
                           class="mt-4 inline-flex rounded-full border border-line px-4 py-2 text-xs font-bold text-ink transition hover:border-accent hover:text-accent">
                            Lihat bukti transfer
                        </a>

                        @if ($order->payment->proofs->count() > 1)
                            <p class="mt-4 text-[11px] font-bold uppercase tracking-wider text-muted">Riwayat unggahan</p>
                            <ul class="mt-2 space-y-1">
                                @foreach ($order->payment->proofs->sortByDesc('id') as $historyProof)
                                    <li class="text-[11px] text-muted">
                                        {{ $historyProof->created_at?->format('d M Y H:i') }} &middot; {{ $historyProof->original_name }}
                                        @if ($historyProof->id === $order->payment->latestProof->id)
                                            &middot; <span class="font-bold text-accent">aktif</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @endif
                </div>

                @if ($order->shipped_at)
                    <div class="rounded-panel border border-white/5 bg-surface p-6">
                        <h2 class="text-sm font-bold">Pengiriman</h2>
                        <dl class="mt-3 space-y-2 text-xs">
                            <div class="flex justify-between gap-2"><dt class="text-muted">Status</dt><dd class="font-bold text-ink">{{ $order->status }}</dd></div>
                            <div class="flex justify-between gap-2"><dt class="text-muted">No. resi</dt><dd class="font-bold text-ink">{{ $order->tracking_number }}</dd></div>
                            <div class="flex justify-between gap-2"><dt class="text-muted">Dikirim</dt><dd class="font-bold text-ink">{{ $order->shipped_at?->format('d M Y H:i') }}</dd></div>
                            @if ($order->completed_at)
                                <div class="flex justify-between gap-2"><dt class="text-muted">Selesai</dt><dd class="font-bold text-ink">{{ $order->completed_at?->format('d M Y H:i') }}</dd></div>
                            @endif
                        </dl>

                        @if ($order->canComplete())
                            <p class="mt-4 text-xs leading-relaxed text-muted">
                                Pesanan sedang dalam pengiriman. Jika paket sudah diterima, nyatakan pesanan selesai.
                            </p>
                            <form method="POST" action="{{ route('member.orders.complete', $order) }}" class="mt-4">
                                @csrf
                                <button type="submit"
                                        class="w-full rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                                    Selesaikan pesanan
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </aside>
        </div>
    </main>
@endsection
