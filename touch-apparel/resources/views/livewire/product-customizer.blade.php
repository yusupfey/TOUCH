<div>
    <div class="flex flex-wrap items-center gap-4 rounded-2xl border border-line bg-surface-raised p-4">
        <div>
            <label for="custom-qty" class="block text-xs font-bold uppercase tracking-wider text-muted">Jumlah unit</label>
            <input id="custom-qty" type="number" min="1" max="20" wire:model.live="quantity"
                   class="mt-1.5 w-24 rounded-xl border border-line bg-surface px-4 py-2.5 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
        </div>
        <p class="flex-1 text-xs leading-relaxed text-muted">
            Unit setelah yang pertama otomatis menyalin isian unit 1. Anda bisa mengubah bagian yang berbeda,
            misalnya nama punggung tiap pemain.
        </p>
    </div>

    @if ($errors->any())
        <div class="mt-4 rounded-2xl border border-danger/40 bg-danger/10 px-4 py-3 text-sm text-danger" role="alert">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-5 space-y-4">
        @foreach ($units as $index => $unit)
            <div class="rounded-2xl border border-white/5 bg-surface p-5">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="text-sm font-bold text-ink">Unit {{ $index + 1 }}</h3>
                    @if ($index === 0)
                        <x-badge label="Template" tone="muted" />
                    @endif
                </div>

                @if (! empty($product->sizes))
                    <div class="mt-4">
                        <label for="size-{{ $index }}" class="block text-xs font-bold uppercase tracking-wider text-muted">Ukuran</label>
                        <select id="size-{{ $index }}" wire:model="units.{{ $index }}.size"
                                class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent sm:w-56">
                            @foreach ($product->sizes as $size)
                                <option value="{{ $size }}">{{ $size }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @foreach ($definitions as $key => $definition)
                    <div class="mt-5 border-t border-line pt-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-bold text-ink">{{ $definition['label'] }}</p>
                            <span class="rounded-full bg-surface-raised px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-muted">
                                {{ $definition['position'] }} &middot; {{ $definition['kind'] === 'image' ? 'Gambar' : 'Teks' }}
                            </span>
                        </div>

                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            @for ($slot = 0; $slot < $definition['count']; $slot++)
                                <div>
                                    <label class="block text-[11px] text-muted">{{ $definition['label'] }} {{ $slot + 1 }}</label>

                                    @if ($definition['kind'] === 'image')
                                        <input type="file" accept="image/jpeg,image/png,image/webp"
                                               wire:model="units.{{ $index }}.values.{{ $key }}.{{ $slot }}"
                                               class="mt-1 w-full text-xs text-muted file:mr-2 file:rounded-full file:bg-accent file:px-3 file:py-1 file:text-[11px] file:font-bold file:text-panel-ink">
                                        @if (is_object($unit['values'][$key][$slot] ?? null))
                                            <img src="{{ $unit['values'][$key][$slot]->temporaryUrl() }}" alt="Pratinjau"
                                                 class="mt-2 h-16 w-16 rounded-xl object-cover">
                                        @endif
                                    @else
                                        <input type="text" maxlength="100"
                                               wire:model="units.{{ $index }}.values.{{ $key }}.{{ $slot }}"
                                               placeholder="Isi {{ $definition['label'] }}"
                                               class="mt-1 w-full rounded-xl border border-line bg-surface-raised px-4 py-2.5 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                                    @endif
                                </div>
                            @endfor
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    <button type="button" wire:click="addToCart" wire:loading.attr="disabled"
            class="mt-6 inline-flex items-center gap-2 rounded-full bg-accent px-6 py-3 text-xs font-bold text-panel-ink transition hover:bg-accent-hover disabled:opacity-60">
        <span wire:loading.remove>Tambah {{ $quantity }} unit ke keranjang</span>
        <span wire:loading>Menyimpan...</span>
        <x-icon name="arrow-right" class="h-4 w-4" />
    </button>
</div>
