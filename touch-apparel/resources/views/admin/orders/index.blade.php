@extends('layouts.admin')

@section('title', 'Pesanan — Administrator TOUCH')
@section('heading', 'Pesanan')

@section('content')
    <form method="GET" action="{{ route('admin.orders.index') }}" class="mb-5 flex flex-wrap items-end gap-3">
        <div class="min-w-[220px] flex-1 sm:max-w-xs">
            <label for="order-search" class="mb-1 block text-xs font-bold uppercase tracking-wider text-muted">Cari pesanan</label>
            <input id="order-search" type="search" name="search" value="{{ $search }}"
                   placeholder="No. order, nama, atau email"
                   class="w-full rounded-xl border border-line bg-surface px-4 py-2.5 text-sm outline-none placeholder:text-muted/60 focus-visible:ring-2 focus-visible:ring-accent">
        </div>
        <div>
            <label for="order-status" class="mb-1 block text-xs font-bold uppercase tracking-wider text-muted">Status</label>
            <select id="order-status" name="status"
                    class="rounded-xl border border-line bg-surface px-4 py-2.5 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                <option value="">Semua status</option>
                <option value="{{ \App\Models\Order::PENDING_PAYMENT }}" @selected($status === \App\Models\Order::PENDING_PAYMENT)>Menunggu pembayaran</option>
                <option value="{{ \App\Models\Order::WAITING_VERIFICATION }}" @selected($status === \App\Models\Order::WAITING_VERIFICATION)>Menunggu verifikasi</option>
                <option value="{{ \App\Models\Order::PAID }}" @selected($status === \App\Models\Order::PAID)>Lunas</option>
                <option value="{{ \App\Models\Order::SHIPPED }}" @selected($status === \App\Models\Order::SHIPPED)>Dalam pengiriman</option>
                <option value="{{ \App\Models\Order::COMPLETED }}" @selected($status === \App\Models\Order::COMPLETED)>Selesai</option>
                <option value="{{ \App\Models\Order::REJECTED_PAYMENT }}" @selected($status === \App\Models\Order::REJECTED_PAYMENT)>Pembayaran ditolak</option>
                <option value="{{ \App\Models\Order::CANCELLED }}" @selected($status === \App\Models\Order::CANCELLED)>Dibatalkan</option>
            </select>
        </div>
        <button type="submit" class="rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink transition hover:bg-accent-hover">Terapkan</button>
    </form>

    <p class="mb-3 text-xs text-muted">
        Menampilkan {{ $orders->count() }} dari {{ $orders->total() }} pesanan &middot; {{ $orders->perPage() }} per halaman.
    </p>

    <div class="overflow-x-auto rounded-panel border border-white/5 bg-surface">
        <table class="w-full min-w-[880px] text-left text-sm">
            <thead class="border-b border-white/5 text-[11px] uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-5 py-4 font-bold">No. pesanan</th>
                    <th class="px-5 py-4 font-bold">Pelanggan</th>
                    <th class="px-5 py-4 font-bold">Total</th>
                    <th class="px-5 py-4 font-bold">Status order</th>
                    <th class="px-5 py-4 font-bold">Pembayaran</th>
                    <th class="px-5 py-4 font-bold">Tanggal</th>
                    <th class="px-5 py-4 font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($orders as $order)
                    @php
                        $tone = match ($order->status) {
                            \App\Models\Order::COMPLETED, \App\Models\Order::PAID, \App\Models\Order::SHIPPED => 'accent',
                            \App\Models\Order::REJECTED_PAYMENT, \App\Models\Order::CANCELLED => 'danger',
                            default => 'muted',
                        };
                        $paymentTone = match ($order->payment?->status) {
                            \App\Models\Payment::VERIFIED => 'accent',
                            \App\Models\Payment::REJECTED => 'danger',
                            default => 'muted',
                        };
                    @endphp
                    <tr>
                        <td class="px-5 py-4">
                            <span class="block font-bold text-ink">{{ $order->order_number }}</span>
                            @if ($order->tracking_number)
                                <span class="block text-[11px] text-muted">Resi: {{ $order->tracking_number }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <span class="block">{{ $order->customer_name }}</span>
                            <span class="block text-[11px] text-muted">{{ $order->user->email ?? '-' }}</span>
                        </td>
                        <td class="px-5 py-4 font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-5 py-4"><x-badge :label="$order->status" :tone="$tone" /></td>
                        <td class="px-5 py-4">
                            @if ($order->payment)
                                <x-badge :label="$order->payment->status" :tone="$paymentTone" />
                            @else
                                <span class="text-xs text-muted">Belum ada</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-xs text-muted">{{ $order->created_at?->format('d M Y H:i') }}</td>
                        <td class="px-5 py-4">
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="inline-flex rounded-full border border-line px-4 py-2 text-xs font-bold text-ink transition hover:border-accent hover:text-accent">
                                Lihat pesanan
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-14 text-center">
                            <p class="font-bold text-ink">Tidak ada pesanan</p>
                            <p class="mt-1 text-sm text-muted">Coba ubah kata kunci atau filter status.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $orders->links() }}</div>
@endsection
