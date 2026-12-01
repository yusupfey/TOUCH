@extends('layouts.admin')

@section('title', ($category->exists ? 'Edit' : 'Tambah').' Kategori — TOUCH')
@section('heading', $category->exists ? 'Edit kategori' : 'Tambah kategori')

@section('content')
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          class="max-w-2xl rounded-panel border border-white/5 bg-surface p-6 sm:p-8">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-muted">Nama kategori</label>
            <input id="name" name="name" type="text" required maxlength="100" value="{{ old('name', $category->name) }}"
                   class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
        </div>

        <div class="mt-5">
            <label for="description" class="block text-xs font-bold uppercase tracking-wider text-muted">Deskripsi</label>
            <textarea id="description" name="description" rows="3" maxlength="500"
                      class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="sort_order" class="block text-xs font-bold uppercase tracking-wider text-muted">Urutan tampil</label>
                <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order) }}"
                       class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            </div>
            <label class="flex items-end gap-2 pb-3 text-sm text-ink">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->exists ? $category->is_active : true)) class="h-4 w-4 accent-accent">
                Kategori aktif
            </label>
        </div>

        <div class="mt-8 flex gap-3">
            <button type="submit" class="rounded-full bg-accent px-6 py-3 text-xs font-bold text-panel-ink hover:bg-accent-hover">Simpan</button>
            <a href="{{ route('admin.categories.index') }}" class="rounded-full border border-line px-6 py-3 text-xs font-bold text-muted hover:text-ink">Batal</a>
        </div>
    </form>
@endsection
