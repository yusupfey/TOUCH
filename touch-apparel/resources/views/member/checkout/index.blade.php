@extends('layouts.app')

@section('title', 'Checkout — TOUCH')
@section('content')
    <x-site-header />

    <main id="main-content" class="container-shell pb-16 pt-10 sm:pt-14">
        <nav aria-label="Breadcrumb" class="text-xs text-muted">
            <a href="{{ route('member.cart.index') }}" class="hover:text-accent">Keranjang</a>
            <span class="mx-2">/</span>
            <span class="text-ink">Checkout</span>
        </nav>

        <h1 class="mt-6 text-2xl font-extrabold tracking-tight sm:text-3xl">Checkout</h1>

        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_340px]">
            <form method="POST" action="{{ route('member.checkout.store') }}" class="space-y-5 rounded-panel border border-white/5 bg-surface p-6 sm:p-8">
                @csrf

                <div>
                    <label for="customer_name" class="block text-xs font-bold uppercase tracking-wider text-muted">Nama penerima</label>
                    <input id="customer_name" name="customer_name" type="text" required maxlength="100" value="{{ old('customer_name', auth()->user()->name) }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-muted">Nomor telepon / WhatsApp</label>
                    <input id="phone" name="phone" type="text" required maxlength="30" value="{{ old('phone') }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>

                <div>
                    <label for="address" class="block text-xs font-bold uppercase tracking-wider text-muted">Alamat pengiriman</label>
                    <textarea id="address" name="address" rows="3" required maxlength="500"
                              class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">{{ old('address') }}</textarea>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-muted">Catatan (opsional)</label>
                    <textarea id="notes" name="notes" rows="2" maxlength="500"
                              class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="w-full rounded-full bg-accent px-6 py-3 text-xs font-bold text-panel-ink hover:bg-accent-hover">
                    Buat order
                </button>
            </form>

            <aside class="space-y-4">
                <div class="rounded-panel border border-white/5 bg-surface p-6">
                    <h2 class="text-lg font-bold">Ringkasan pesanan</h2>
                    <ul class="mt-4 space-y-3">
                        @foreach ($cart->items as $item)
                            <li class="py-1">
                                <div class="flex justify-between gap-3 text-sm">
                                    <span class="truncate text-muted">{{ $item->product?->name }} × {{ $item->quantity }}</span>
                                    <span class="shrink-0 text-ink">Rp {{ number_format(($item->product?->price ?? 0) * $item->quantity, 0, ',', '.') }}</span>
                                </div>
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
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-5 flex items-center justify-between border-t border-line pt-4">
                        <span class="text-sm text-muted">Total</span>
                        <span class="text-xl font-extrabold text-ink">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="rounded-panel border border-white/5 bg-surface p-6">
                    <h2 class="text-sm font-bold">Instruksi pembayaran</h2>
                    <p class="mt-3 text-xs leading-relaxed text-muted">
                        Setelah order dibuat, transfer ke rekening berikut lalu simpan bukti transfer pada halaman order.
                    </p>
                    <dl class="mt-4 space-y-2 text-sm">
                        <div><dt class="text-muted">Bank</dt><dd class="font-bold">{{ $bank['name'] ?? '-' }}</dd></div>
                        <div><dt class="text-muted">No. rekening</dt><dd class="font-bold">{{ $bank['number'] ?? '-' }}</dd></div>
                        <div><dt class="text-muted">Atas nama</dt><dd class="font-bold">{{ $bank['account'] ?? '-' }}</dd></div>
                    </dl>
                </div>
            </aside>
        </div>
    </main>
@endsection
