@extends('layouts.admin')

@section('title', 'Stok — Administrator TOUCH')
@section('heading', 'Stok')

@section('content')
    <section class="rounded-panel border border-white/5 bg-surface p-6" aria-labelledby="adjust-heading">
        <h2 id="adjust-heading" class="text-lg font-bold">Penyesuaian stok</h2>
        <p class="mt-1 text-sm text-muted">Setiap perubahan dicatat sebagai riwayat stok.</p>

        <form method="POST" action="{{ route('admin.stock.adjust') }}" class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @csrf
            <div class="sm:col-span-2">
                <label for="product_id" class="block text-xs font-bold uppercase tracking-wider text-muted">Produk</label>
                <select id="product_id" name="product_id" required
                        class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->stock }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="type" class="block text-xs font-bold uppercase tracking-wider text-muted">Jenis</label>
                <select id="type" name="type" required
                        class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                    <option value="in">Stok masuk</option>
                    <option value="out">Stok keluar</option>
                    <option value="adjustment">Penyesuaian</option>
                </select>
            </div>
            <div>
                <label for="quantity" class="block text-xs font-bold uppercase tracking-wider text-muted">Jumlah</label>
                <input id="quantity" name="quantity" type="number" min="1" required
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div class="sm:col-span-3">
                <label for="reason" class="block text-xs font-bold uppercase tracking-wider text-muted">Alasan</label>
                <input id="reason" name="reason" type="text" required maxlength="255" placeholder="Contoh: penerimaan barang"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full rounded-full bg-accent px-5 py-3 text-xs font-bold text-panel-ink hover:bg-accent-hover">Simpan perubahan</button>
            </div>
        </form>
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-panel border border-white/5 bg-surface p-6" aria-labelledby="stock-list-heading">
            <h2 id="stock-list-heading" class="text-lg font-bold">Stok saat ini</h2>
            <div class="mt-4 max-h-[420px] overflow-y-auto">
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-white/5">
                        @foreach ($products as $product)
                            <tr>
                                <td class="py-3 pr-3 text-ink">{{ $product->name }}</td>
                                <td class="py-3 text-right {{ $product->stock <= 5 ? 'font-bold text-danger' : 'text-muted' }}">{{ $product->stock }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-panel border border-white/5 bg-surface p-6" aria-labelledby="movement-heading">
            <h2 id="movement-heading" class="text-lg font-bold">Riwayat perubahan</h2>
            @if ($movements->isEmpty())
                <p class="mt-4 text-sm text-muted">Belum ada riwayat stok.</p>
            @else
                <ul class="mt-4 divide-y divide-white/5">
                    @foreach ($movements as $movement)
                        <li class="py-3 text-sm">
                            <div class="flex items-center justify-between gap-2">
                                <span class="truncate font-semibold text-ink">{{ $movement->product?->name ?? '-' }}</span>
                                <span class="{{ $movement->quantity < 0 ? 'text-danger' : 'text-success' }}">{{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}</span>
                            </div>
                            <p class="mt-1 text-xs text-muted">{{ $movement->reason }} &middot; {{ $movement->created_at->format('d M H:i') }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
