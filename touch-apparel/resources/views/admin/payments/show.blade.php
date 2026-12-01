@extends('layouts.admin')

@section('title', 'Periksa pembayaran '.$payment->order->order_number.' — Administrator TOUCH')
@section('heading', 'Periksa pembayaran')

@section('content')
    <nav aria-label="Breadcrumb" class="mb-5 text-xs text-muted">
        <a href="{{ route('admin.payments.index') }}" class="hover:text-accent">Antrean pembayaran</a>
        <span class="mx-2">/</span>
        <span class="text-ink">{{ $payment->order->order_number }}</span>
    </nav>

    <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="space-y-6">
            <section class="rounded-panel border border-white/5 bg-surface p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-ink">{{ $payment->order->order_number }}</h2>
                        <p class="mt-1 text-xs text-muted">Order: {{ $payment->order->status }}</p>
                    </div>
                    @php
                        $tone = match ($payment->status) {
                            \App\Models\Payment::VERIFIED => 'accent',
                            \App\Models\Payment::REJECTED => 'danger',
                            default => 'muted',
                        };
                    @endphp
                    <x-badge :label="$payment->status" :tone="$tone" />
                </div>

                <h3 class="mt-6 text-sm font-bold text-ink">Item pesanan</h3>
                <ul class="mt-3 divide-y divide-white/5">
                    @foreach ($payment->order->items as $item)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-ink">{{ $item->name_snapshot }}</p>
                                <p class="text-xs text-muted">{{ $item->quantity }} × Rp {{ number_format($item->price_snapshot, 0, ',', '.') }}</p>
                            </div>
                            <p class="shrink-0 font-bold">Rp {{ number_format($item->price_snapshot * $item->quantity, 0, ',', '.') }}</p>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-3 flex items-center justify-between border-t border-line pt-4">
                    <span class="text-sm text-muted">Total pembayaran</span>
                    <span class="text-lg font-extrabold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                </div>
            </section>

            <section class="rounded-panel border border-white/5 bg-surface p-6">
                <h2 class="text-sm font-bold text-ink">Bukti transfer</h2>
                @if ($payment->latestProof)
                    <dl class="mt-3 grid gap-2 text-xs text-muted sm:grid-cols-2">
                        <div><dt class="inline font-bold text-ink">Nama file:</dt> {{ $payment->latestProof->original_name }}</div>
                        <div><dt class="inline font-bold text-ink">Ukuran:</dt> {{ number_format($payment->latestProof->size / 1024, 0) }} KB</div>
                        <div><dt class="inline font-bold text-ink">Jenis:</dt> {{ $payment->latestProof->mime_type }}</div>
                        <div><dt class="inline font-bold text-ink">Diunggah:</dt> {{ $payment->latestProof->created_at?->format('d M Y H:i') }}</div>
                    </dl>
                    <a href="{{ route('admin.payments.proof', $payment) }}" target="_blank" rel="noopener"
                       class="mt-4 inline-flex rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                        Lihat bukti transfer
                    </a>
                    <p class="mt-3 text-[11px] leading-relaxed text-muted">
                        File disimpan di private storage dan hanya dapat diakses administrator serta pemilik order.
                    </p>
                @else
                    <p class="mt-3 text-sm text-muted">Member belum mengunggah bukti transfer.</p>
                @endif
            </section>

            <section class="rounded-panel border border-white/5 bg-surface p-6">
                <h2 class="text-sm font-bold text-ink">Riwayat status order</h2>
                @forelse ($payment->order->statusHistories as $history)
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
                <h2 class="text-sm font-bold text-ink">Pembayaran</h2>
                <dl class="mt-3 space-y-2 text-xs">
                    <div class="flex justify-between gap-2"><dt class="text-muted">Status</dt><dd class="font-bold text-ink">{{ $payment->status }}</dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-muted">Diperiksa oleh</dt><dd class="font-bold text-ink">{{ $payment->verifier->name ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-muted">Waktu</dt><dd class="font-bold text-ink">{{ $payment->verified_at?->format('d M Y H:i') ?? '-' }}</dd></div>
                </dl>

                @if ($payment->rejection_reason)
                    <p class="mt-4 rounded-xl border border-danger/40 bg-danger/10 px-3 py-2.5 text-xs leading-relaxed text-danger" role="alert">
                        Alasan penolakan: {{ $payment->rejection_reason }}
                    </p>
                @endif

                @if ($payment->status === \App\Models\Payment::PROOF_UPLOADED)
                    <div class="mt-5 space-y-4 border-t border-line pt-5">
                        <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">
                                Setujui pembayaran
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="space-y-3">
                            @csrf
                            <label for="rejection_reason" class="block text-xs font-bold text-muted">Alasan penolakan</label>
                            <textarea id="rejection_reason" name="rejection_reason" rows="3" maxlength="500" required
                                      placeholder="Contoh: nominal transfer tidak sesuai"
                                      class="w-full rounded-xl border border-line bg-surface-raised px-3 py-2.5 text-sm text-ink outline-none focus-visible:ring-2 focus-visible:ring-accent"></textarea>
                            @error('rejection_reason')
                                <p class="text-xs text-danger" role="alert">{{ $message }}</p>
                            @enderror
                            <button type="submit"
                                    class="w-full rounded-full border border-danger/50 px-5 py-2.5 text-xs font-bold text-danger transition hover:bg-danger hover:text-white">
                                Tolak bukti
                            </button>
                        </form>
                    </div>
                @else
                    <p class="mt-5 border-t border-line pt-4 text-xs leading-relaxed text-muted">
                        Pembayaran sudah diproses. Status tidak dapat diubah melalui aksi biasa.
                    </p>
                @endif
            </section>

            <section class="rounded-panel border border-white/5 bg-surface p-6">
                <h2 class="text-sm font-bold text-ink">Penerima</h2>
                <p class="mt-3 text-sm font-semibold text-ink">{{ $payment->order->customer_name }}</p>
                <p class="text-xs text-muted">{{ $payment->order->phone }}</p>
                <p class="mt-2 text-xs leading-relaxed text-muted">{{ $payment->order->address }}</p>
            </section>
        </aside>
    </div>
@endsection
