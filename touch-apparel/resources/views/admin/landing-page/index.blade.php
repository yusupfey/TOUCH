@extends('layouts.admin')

@section('title', 'Landing page — Administrator TOUCH')
@section('heading', 'Landing page')

@section('content')
    <p class="mb-6 text-sm text-muted">Konten ini langsung tampil di halaman utama website. Perubahan dapat dilihat setelah disimpan.</p>

    <div class="overflow-x-auto rounded-panel border border-white/5 bg-surface">
        <table class="w-full min-w-[620px] text-left text-sm">
            <thead class="bg-surface-raised text-[11px] uppercase tracking-wider text-muted">
                <tr><th class="px-4 py-3">Section</th><th class="px-4 py-3">Judul</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($sections as $section)
                    <tr>
                        <td class="px-4 py-3 font-bold text-ink">{{ $labels[$section->key] ?? $section->key }}</td>
                        <td class="px-4 py-3 text-muted">{{ $section->title ?? '—' }}</td>
                        <td class="px-4 py-3"><x-badge :label="$section->is_active ? 'Tampil' : 'Sembunyi'" :tone="$section->is_active ? 'accent' : 'muted'" /></td>
                        <td class="px-4 py-3 text-right">
                            <x-icon-button href="{{ route('admin.landing-page.edit', $section->key) }}" label="Edit {{ $labels[$section->key] ?? $section->key }}">
                                <x-icon name="arrow-up-right" class="h-4 w-4" />
                            </x-icon-button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
