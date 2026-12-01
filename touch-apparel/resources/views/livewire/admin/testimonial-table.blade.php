<div>
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <label for="testimonial-status" class="text-xs font-bold uppercase tracking-wider text-muted">Filter status</label>
        <select id="testimonial-status" wire:model.live="status"
                class="rounded-xl border border-line bg-surface px-4 py-2.5 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            <option value="">Semua</option>
            <option value="pending">Menunggu</option>
            <option value="approved">Disetujui</option>
            <option value="rejected">Ditolak</option>
        </select>
    </div>

    <div class="space-y-3">
        @forelse ($testimonials as $testimonial)
            <article class="rounded-2xl border border-white/5 bg-surface p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="font-bold text-ink">{{ $testimonial->name }} <span class="font-normal text-muted">&middot; {{ $testimonial->role ?? 'Member' }}</span></p>
                        <p class="mt-2 text-sm leading-relaxed text-muted">“{{ $testimonial->quote }}”</p>
                    </div>
                    <x-badge :label="$testimonial->status" :tone="$testimonial->status === 'approved' ? 'accent' : ($testimonial->status === 'rejected' ? 'danger' : 'muted')" />
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <button type="button" wire:click="approve({{ $testimonial->id }})"
                            class="rounded-full bg-accent px-4 py-2 text-xs font-bold text-panel-ink hover:bg-accent-hover">Setujui</button>
                    <button type="button" wire:click="reject({{ $testimonial->id }})"
                            class="rounded-full border border-danger/50 px-4 py-2 text-xs font-bold text-danger hover:bg-danger hover:text-white">Tolak</button>
                    <button type="button" wire:click="toggle({{ $testimonial->id }})"
                            class="rounded-full border border-line px-4 py-2 text-xs font-bold text-ink hover:border-accent">
                        {{ $testimonial->is_active ? 'Sembunyikan' : 'Tampilkan' }}
                    </button>
                    <button type="button" wire:click="remove({{ $testimonial->id }})" wire:confirm="Hapus testimoni ini?"
                            class="rounded-full border border-line px-4 py-2 text-xs font-bold text-muted hover:border-danger hover:text-danger">Hapus</button>
                </div>
            </article>
        @empty
            <div class="rounded-panel border border-dashed border-line bg-surface px-6 py-14 text-center">
                <p class="font-bold text-ink">Tidak ada testimoni</p>
                <p class="mt-1 text-sm text-muted">Coba ubah filter status.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $testimonials->links() }}</div>
</div>
