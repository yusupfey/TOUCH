@extends('layouts.admin')

@section('title', 'Media sosial — Administrator TOUCH')
@section('heading', 'Media sosial')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted">Konten aktif tampil di galeri homepage. Pastikan URL mengarah ke akun resmi.</p>
        <a href="{{ route('admin.social-media.create') }}" class="inline-flex items-center gap-2 rounded-full bg-accent px-5 py-2.5 text-xs font-bold text-panel-ink hover:bg-accent-hover">
            <x-icon name="plus" class="h-4 w-4" /> Tambah konten
        </a>
    </div>

    <div class="overflow-x-auto rounded-panel border border-white/5 bg-surface">
        <table class="w-full min-w-[680px] text-left text-sm">
            <thead class="bg-surface-raised text-[11px] uppercase tracking-wider text-muted">
                <tr><th class="px-4 py-3">Platform</th><th class="px-4 py-3">Caption</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($items as $item)
                    <tr>
                        <td class="px-4 py-3 font-bold text-ink">{{ $item->platform }} @if ($item->is_video) <x-badge label="Video" tone="muted" /> @endif</td>
                        <td class="px-4 py-3 text-muted">{{ $item->caption ?? '-' }}</td>
                        <td class="px-4 py-3"><x-badge :label="$item->is_active ? 'Aktif' : 'Nonaktif'" :tone="$item->is_active ? 'accent' : 'muted'" /></td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1.5">
                                <x-icon-button href="{{ route('admin.social-media.edit', $item) }}" label="Edit konten">
                                    <x-icon name="arrow-up-right" class="h-4 w-4" />
                                </x-icon-button>
                                <form method="POST" action="{{ route('admin.social-media.destroy', $item) }}" onsubmit="return confirm('Hapus konten ini?')">
                                    @csrf @method('DELETE')
                                    <x-icon-button label="Hapus konten"><x-icon name="close" class="h-4 w-4" /></x-icon-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-12 text-center text-sm text-muted">Belum ada konten media sosial.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
