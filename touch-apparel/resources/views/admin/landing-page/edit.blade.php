@extends('layouts.admin')

@section('title', 'Edit '.$label.' — TOUCH')
@section('heading', 'Edit '.$label)

@section('content')
    @php
        $data = $section->data ?? [];
    @endphp

    <form method="POST" action="{{ route('admin.landing-page.update', $section->key) }}"
          class="max-w-4xl rounded-panel border border-white/5 bg-surface p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="eyebrow" class="block text-xs font-bold uppercase tracking-wider text-muted">Label kecil</label>
                <input id="eyebrow" name="eyebrow" type="text" maxlength="120" value="{{ old('eyebrow', $section->eyebrow) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div>
                <label for="highlight" class="block text-xs font-bold uppercase tracking-wider text-muted">Highlight kuning</label>
                <input id="highlight" name="highlight" type="text" maxlength="80" value="{{ old('highlight', $section->highlight) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div class="sm:col-span-2">
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-muted">Judul</label>
                <input id="title" name="title" type="text" maxlength="150" value="{{ old('title', $section->title) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div class="sm:col-span-2">
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-muted">Deskripsi</label>
                <textarea id="description" name="description" rows="4" maxlength="2000"
                          class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">{{ old('description', $section->description) }}</textarea>
            </div>
            <div>
                <label for="image_path" class="block text-xs font-bold uppercase tracking-wider text-muted">Path gambar</label>
                <input id="image_path" name="image_path" type="text" maxlength="255" value="{{ old('image_path', $section->image_path) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div>
                <label for="image_alt" class="block text-xs font-bold uppercase tracking-wider text-muted">Alt gambar</label>
                <input id="image_alt" name="image_alt" type="text" maxlength="255" value="{{ old('image_alt', $section->image_alt) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div>
                <label for="cta_label" class="block text-xs font-bold uppercase tracking-wider text-muted">Teks tombol</label>
                <input id="cta_label" name="cta_label" type="text" maxlength="80" value="{{ old('cta_label', $section->cta_label) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div>
                <label for="cta_url" class="block text-xs font-bold uppercase tracking-wider text-muted">Tujuan tombol</label>
                <input id="cta_url" name="cta_url" type="text" maxlength="255" value="{{ old('cta_url', $section->cta_url) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
        </div>

        @if ($section->key === 'campaign')
            <div class="mt-6 grid gap-5 sm:grid-cols-2 rounded-2xl bg-surface-raised p-4">
                <div>
                    <label for="item_count" class="block text-xs font-bold uppercase tracking-wider text-muted">Jumlah item</label>
                    <input id="item_count" name="item_count" type="number" min="0" value="{{ old('item_count', $data['items'] ?? 0) }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>
                <div>
                    <label for="item_label" class="block text-xs font-bold uppercase tracking-wider text-muted">Label item</label>
                    <input id="item_label" name="item_label" type="text" maxlength="100" value="{{ old('item_label', $data['label'] ?? '') }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>
            </div>
        @endif

        @if ($section->key === 'editorial')
            <div class="mt-6 rounded-2xl bg-surface-raised p-4">
                <p class="text-sm font-bold">Dua nilai brand</p>
                @for ($i = 1; $i <= 2; $i++)
                    @php $value = $data['values'][$i - 1] ?? ['title' => '', 'body' => '']; @endphp
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="value_{{ $i }}_title" class="block text-xs font-bold uppercase tracking-wider text-muted">Judul {{ $i }}</label>
                            <input id="value_{{ $i }}_title" name="value_{{ $i }}_title" type="text" maxlength="100"
                                   value="{{ old('value_'.$i.'_title', $value['title']) }}"
                                   class="mt-1.5 w-full rounded-xl border border-line bg-surface px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                        </div>
                        <div>
                            <label for="value_{{ $i }}_body" class="block text-xs font-bold uppercase tracking-wider text-muted">Isi {{ $i }}</label>
                            <input id="value_{{ $i }}_body" name="value_{{ $i }}_body" type="text" maxlength="300"
                                   value="{{ old('value_'.$i.'_body', $value['body']) }}"
                                   class="mt-1.5 w-full rounded-xl border border-line bg-surface px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                        </div>
                    </div>
                @endfor
            </div>
        @endif

        @if ($section->key === 'ceo')
            <div class="mt-6 grid gap-5 sm:grid-cols-2 rounded-2xl bg-surface-raised p-4">
                <div>
                    <label for="person_name" class="block text-xs font-bold uppercase tracking-wider text-muted">Nama</label>
                    <input id="person_name" name="person_name" type="text" maxlength="100" value="{{ old('person_name', $data['name'] ?? '') }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>
                <div>
                    <label for="person_role" class="block text-xs font-bold uppercase tracking-wider text-muted">Jabatan</label>
                    <input id="person_role" name="person_role" type="text" maxlength="100" value="{{ old('person_role', $data['role'] ?? '') }}"
                           class="mt-1.5 w-full rounded-xl border border-line bg-surface px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                </div>
            </div>
        @endif

        @if ($section->key === 'brands')
            <div class="mt-6 rounded-2xl bg-surface-raised p-4">
                <label for="items" class="block text-xs font-bold uppercase tracking-wider text-muted">Nama brand (pisahkan dengan koma)</label>
                <input id="items" name="items" type="text" maxlength="500"
                       value="{{ old('items', implode(', ', $data['items'] ?? [])) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                <p class="mt-1.5 text-[11px] text-muted">Hanya tampilkan brand yang benar-benar memiliki izin.</p>
            </div>
        @endif

        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="sort_order" class="block text-xs font-bold uppercase tracking-wider text-muted">Urutan</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $section->sort_order) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <label class="flex items-end gap-2 pb-3 text-sm text-ink">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $section->is_active)) class="h-4 w-4 accent-accent">
                Tampilkan section ini
            </label>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit" class="rounded-full bg-accent px-6 py-3 text-xs font-bold text-panel-ink hover:bg-accent-hover">Simpan konten</button>
            <a href="{{ route('home') }}#{{ $section->key === 'brand_banner' ? 'top' : $section->key }}" target="_blank" rel="noopener"
               class="rounded-full border border-line px-6 py-3 text-xs font-bold text-muted hover:border-accent hover:text-ink">Lihat di website</a>
            <a href="{{ route('admin.landing-page.index') }}" class="rounded-full border border-line px-6 py-3 text-xs font-bold text-muted hover:text-ink">Kembali</a>
        </div>
    </form>
@endsection
