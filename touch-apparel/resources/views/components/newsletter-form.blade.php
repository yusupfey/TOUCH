<div>
    <p class="text-sm font-bold text-ink">Berlangganan kabar terbaru</p>

    {{-- Belum terhubung ke backend; ditandai tidak aktif sampai integrasi newsletter tersedia. --}}
    <form class="mt-3 flex items-center gap-2" aria-disabled="true">
        <label for="newsletter-email" class="sr-only">Alamat email</label>
        <input id="newsletter-email" name="email" type="email" disabled
               placeholder="nama@email.com"
               class="min-w-0 flex-1 rounded-full border border-line bg-surface-raised px-4 py-2.5 text-sm text-ink outline-none placeholder:text-muted/60 disabled:opacity-60">
        <x-icon-button label="Kirim langganan (belum aktif)" variant="accent" disabled>
            <x-icon name="arrow-right" class="h-5 w-5" />
        </x-icon-button>
    </form>

    <p class="mt-2 text-[11px] text-muted">Formulir aktif setelah layanan newsletter tersedia.</p>
</div>
