@extends('layouts.admin')

@section('title', 'Dashboard Administrator — TOUCH')
@section('heading', 'Ringkasan')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['label' => 'Total produk', 'value' => $totalProducts, 'note' => $activeProducts.' aktif'],
            ['label' => 'Produk unggulan', 'value' => $featuredProducts, 'note' => 'tampil di homepage'],
            ['label' => 'Kategori', 'value' => $totalCategories, 'note' => 'terdaftar'],
            ['label' => 'Member', 'value' => $totalMembers, 'note' => 'akun member'],
        ] as $card)
            <div class="rounded-2xl border border-white/5 bg-surface p-5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-muted">{{ $card['label'] }}</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight">{{ $card['value'] }}</p>
                <p class="mt-1 text-xs text-muted">{{ $card['note'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-panel border border-white/5 bg-surface p-6" aria-labelledby="low-stock-heading">
            <div class="flex items-center justify-between gap-3">
                <h2 id="low-stock-heading" class="text-lg font-bold">Stok menipis</h2>
                <a href="{{ route('admin.stock.index') }}" class="text-xs font-bold text-accent hover:text-accent-hover">Kelola stok</a>
            </div>

            @if ($lowStockProducts->isEmpty())
                <p class="mt-6 text-sm text-muted">Tidak ada produk dengan stok menipis.</p>
            @else
                <ul class="mt-4 divide-y divide-white/5">
                    @foreach ($lowStockProducts as $product)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <span class="min-w-0 truncate text-sm text-ink">{{ $product->name }}</span>
                            <x-badge :label="$product->stock.' tersisa'" tone="danger" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="rounded-panel border border-white/5 bg-surface p-6" aria-labelledby="moderation-heading">
            <h2 id="moderation-heading" class="text-lg font-bold">Moderasi konten</h2>
            <p class="mt-2 text-sm text-muted">Testimoni yang menunggu persetujuan tampil di website setelah disetujui.</p>

            <div class="mt-5 flex items-center justify-between rounded-2xl bg-surface-raised p-4">
                <div>
                    <p class="text-2xl font-extrabold">{{ $pendingTestimonials }}</p>
                    <p class="text-xs text-muted">Menunggu moderasi</p>
                </div>
                <a href="{{ route('admin.testimonials.index') }}" class="rounded-full bg-accent px-4 py-2 text-xs font-bold text-panel-ink hover:bg-accent-hover">
                    Tinjau
                </a>
            </div>
            <p class="mt-3 text-xs text-muted">{{ $approvedTestimonials }} testimoni sedang tampil.</p>
        </section>
    </div>

    <section class="mt-6 rounded-panel border border-white/5 bg-surface p-6" aria-labelledby="activity-heading">
        <h2 id="activity-heading" class="text-lg font-bold">Pergerakan stok terakhir</h2>
        @if ($recentMovements->isEmpty())
            <p class="mt-4 text-sm text-muted">Belum ada perubahan stok yang dicatat.</p>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="text-[11px] uppercase tracking-wider text-muted">
                        <tr><th class="pb-3">Produk</th><th class="pb-3">Jenis</th><th class="pb-3">Perubahan</th><th class="pb-3">Waktu</th></tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($recentMovements as $movement)
                            <tr>
                                <td class="py-3 text-ink">{{ $movement->product?->name ?? '-' }}</td>
                                <td class="py-3 text-muted">{{ $movement->type }}</td>
                                <td class="py-3 {{ $movement->quantity < 0 ? 'text-danger' : 'text-success' }}">{{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}</td>
                                <td class="py-3 text-muted">{{ $movement->created_at->format('d M H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="mt-6 rounded-panel border border-dashed border-line bg-surface/50 p-6">
        <h2 class="text-sm font-bold text-ink">Modul penjualan</h2>
        <p class="mt-2 text-sm leading-relaxed text-muted">
            Ringkasan pesanan, antrean pembayaran, dan pendapatan terverifikasi akan tersedia setelah modul belanja member
            dan pembayaran manual dibangun. Tidak ada angka contoh yang ditampilkan di dashboard ini.
        </p>
    </section>
@endsection
