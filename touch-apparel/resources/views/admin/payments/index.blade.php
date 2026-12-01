@extends('layouts.admin')

@section('title', 'Pembayaran — Administrator TOUCH')
@section('heading', 'Pembayaran')

@section('content')
    <form method="GET" action="{{ route('admin.payments.index') }}" class="mb-5 flex flex-wrap items-end gap-3">
        <div>
            <label for="payment-status" class="mb-1 block text-xs font-bold uppercase tracking-wider text-muted">Status pembayaran</label>
            <select id="payment-status" name="status"
                    class="rounded-xl border border-line bg-surface px-4 py-2.5 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                <option value="">Semua status</option>
                <option value="{{ \App\Models\Payment::PROOF_UPLOADED }}" @selected($status === \App\Models\Payment::PROOF_UPLOADED)>Menunggu verifikasi</option>
                <option value="{{ \App\Models\Payment::UNPAID }}" @selected($status === \App\Models\Payment::UNPAID)>Belum bayar</option>
                <option value="{{ \App\Models\Payment::VERIFIED }}" @selected($status === \App\Models\Payment::VERIFIED)>Terverifikasi</option>
                <option value="{{ \App\Models\Payment::REJECTED }}" @selected($status === \App\Models\Payment::REJECTED)>Ditolak</option>
            </select>
        </div>
        <button type="submit" class="rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">Terapkan</button>
    </form>

    <div class="overflow-x-auto rounded-panel border border-white/5 bg-surface">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="border-b border-white/5 text-[11px] uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-5 py-4 font-bold">Order</th>
                    <th class="px-5 py-4 font-bold">Member</th>
                    <th class="px-5 py-4 font-bold">Nominal</th>
                    <th class="px-5 py-4 font-bold">Status</th>
                    <th class="px-5 py-4 font-bold">Bukti</th>
                    <th class="px-5 py-4 font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($payments as $payment)
                    @php
                        $tone = match ($payment->status) {
                            \App\Models\Payment::VERIFIED => 'accent',
                            \App\Models\Payment::REJECTED => 'danger',
                            default => 'muted',
                        };
                    @endphp
                    <tr class="text-ink">
                        <td class="px-5 py-4">
                            <span class="block font-bold">{{ $payment->order->order_number }}</span>
                            <span class="block text-[11px] text-muted">Order: {{ $payment->order->status }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="block">{{ $payment->order->user->name ?? '-' }}</span>
                            <span class="block text-[11px] text-muted">{{ $payment->order->user->email ?? '-' }}</span>
                        </td>
                        <td class="px-5 py-4 font-semibold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td class="px-5 py-4"><x-badge :label="$payment->status" :tone="$tone" /></td>
                        <td class="px-5 py-4">
                            @if ($payment->latestProof)
                                <a href="{{ route('admin.payments.proof', $payment) }}" target="_blank" rel="noopener"
                                   class="text-xs font-bold text-accent hover:underline">Lihat bukti</a>
                            @else
                                <span class="text-xs text-muted">Belum ada</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <a href="{{ route('admin.payments.show', $payment) }}"
                               class="inline-flex rounded-full border border-line px-4 py-2 text-xs font-bold transition hover:border-accent hover:text-accent">
                                Periksa
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-14 text-center">
                            <p class="font-bold text-ink">Belum ada pembayaran</p>
                            <p class="mt-1 text-sm text-muted">Bukti transfer dari member akan muncul di antrean ini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $payments->links() }}</div>
@endsection
