@extends('layouts.admin')

@section('title', 'Edit Pengguna — TOUCH')
@section('heading', 'Edit pengguna')

@section('content')
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="max-w-xl rounded-panel border border-white/5 bg-surface p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div class="rounded-2xl bg-surface-raised p-4">
            <p class="font-bold text-ink">{{ $user->name }}</p>
            <p class="text-sm text-muted">{{ $user->email }}</p>
            <p class="mt-1 text-xs text-muted">Terdaftar {{ $user->created_at->format('d M Y') }}</p>
        </div>

        <div class="mt-6">
            <label for="role" class="block text-xs font-bold uppercase tracking-wider text-muted">Role</label>
            <select id="role" name="role" required
                    class="mt-1.5 w-full rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
                <option value="member" @selected(old('role', $user->role) === 'member')>Member</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator</option>
            </select>
        </div>

        <label class="mt-5 flex items-center gap-2 text-sm text-ink">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="h-4 w-4 accent-accent">
            Akun aktif
        </label>

        <p class="mt-5 text-xs leading-relaxed text-muted">Perubahan role dan status dicatat oleh sistem. Administrator terakhir tidak dapat diturunkan atau dinonaktifkan.</p>

        <div class="mt-8 flex gap-3">
            <button type="submit" class="rounded-full bg-accent px-6 py-3 text-xs font-bold text-panel-ink hover:bg-accent-hover">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="rounded-full border border-line px-6 py-3 text-xs font-bold text-muted hover:text-ink">Batal</a>
        </div>
    </form>
@endsection
