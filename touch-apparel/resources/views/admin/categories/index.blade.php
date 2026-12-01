@extends('layouts.admin')

@section('title', 'Kategori — Administrator TOUCH')
@section('heading', 'Kategori')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted">Kategori dipakai filter katalog dan navigasi website.</p>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink hover:bg-accent-hover">
            <x-icon name="plus" class="h-4 w-4" /> Tambah kategori
        </a>
    </div>

    <div class="overflow-x-auto rounded-panel border border-white/5 bg-surface">
        <table class="w-full min-w-[560px] text-left text-sm">
            <thead class="bg-surface-raised text-[11px] uppercase tracking-wider text-muted">
                <tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Slug</th><th class="px-4 py-3">Produk</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-4 py-3 font-bold text-ink">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-muted">{{ $category->slug }}</td>
                        <td class="px-4 py-3 text-ink">{{ $category->products_count }}</td>
                        <td class="px-4 py-3"><x-badge :label="$category->is_active ? 'Aktif' : 'Nonaktif'" :tone="$category->is_active ? 'accent' : 'muted'" /></td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1.5">
                                <x-icon-button href="{{ route('admin.categories.edit', $category) }}" label="Edit {{ $category->name }}">
                                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                                </x-icon-button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <x-icon-button label="Hapus {{ $category->name }}">
                                        <x-icon name="close" class="h-4 w-4" />
                                    </x-icon-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-12 text-center text-sm text-muted">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
