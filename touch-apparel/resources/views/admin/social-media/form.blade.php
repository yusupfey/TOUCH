@extends('layouts.admin')

@section('title', ($item->exists ? 'Edit' : 'Tambah').' Media Sosial — TOUCH')
@section('heading', $item->exists ? 'Edit konten' : 'Tambah konten')

@section('content')
    <form method="POST" action="{{ $item->exists ? route('admin.social-media.update', $item) : route('admin.social-media.store') }}"
          class="max-w-2xl rounded-panel border border-white/5 bg-surface p-6 sm:p-8">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="platform" class="block text-xs font-bold uppercase tracking-wider text-muted">Platform</label>
                <input id="platform" name="platform" type="text" required maxlength="50" value="{{ old('platform', $item->platform) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div>
                <label for="sort_order" class="block text-xs font-bold uppercase tracking-wider text-muted">Urutan</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $item->sort_order) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div class="sm:col-span-2">
                <label for="url" class="block text-xs font-bold uppercase tracking-wider text-muted">URL konten</label>
                <input id="url" name="url" type="url" required maxlength="255" value="{{ old('url', $item->url) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div class="sm:col-span-2">
                <label for="image_path" class="block text-xs font-bold uppercase tracking-wider text-muted">Path thumbnail</label>
                <input id="image_path" name="image_path" type="text" required maxlength="255" value="{{ old('image_path', $item->image_path) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <div class="sm:col-span-2">
                <label for="caption" class="block text-xs font-bold uppercase tracking-wider text-muted">Caption</label>
                <input id="caption" name="caption" type="text" maxlength="150" value="{{ old('caption', $item->caption) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-5">
            <label class="flex items-center gap-2 text-sm text-ink">
                <input type="checkbox" name="is_video" value="1" @checked(old('is_video', $item->is_video)) class="h-4 w-4 accent-accent"> Konten video
            </label>
            <label class="flex items-center gap-2 text-sm text-ink">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->exists ? $item->is_active : true)) class="h-4 w-4 accent-accent"> Aktif
            </label>
        </div>

        <div class="mt-8 flex gap-3">
            <button type="submit" class="rounded-full bg-accent px-6 py-3 text-xs font-bold text-panel-ink hover:bg-accent-hover">Simpan</button>
            <a href="{{ route('admin.social-media.index') }}" class="rounded-full border border-line px-6 py-3 text-xs font-bold text-muted hover:text-ink">Batal</a>
        </div>
    </form>
@endsection
