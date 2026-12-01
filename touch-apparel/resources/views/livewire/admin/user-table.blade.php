<div>
    <div class="mb-5 flex flex-wrap gap-3">
        <input type="search" wire:model.live="search" placeholder="Cari nama atau email..."
               class="min-w-[220px] flex-1 rounded-xl border border-line bg-surface px-4 py-2.5 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
        <select wire:model.live="role"
                class="rounded-xl border border-line bg-surface px-4 py-2.5 text-sm outline-none focus-visible:ring-2 focus-visible:ring-accent">
            <option value="">Semua role</option>
            <option value="admin">Administrator</option>
            <option value="member">Member</option>
        </select>
    </div>

    <div class="overflow-x-auto rounded-panel border border-white/5 bg-surface">
        <table class="w-full min-w-[620px] text-left text-sm">
            <thead class="bg-surface-raised text-[11px] uppercase tracking-wider text-muted">
                <tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Role</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Terdaftar</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-bold text-ink">{{ $user->name }}</p>
                            <p class="text-xs text-muted">{{ $user->email }}</p>
                        </td>
                        <td class="px-4 py-3"><x-badge :label="$user->role === 'admin' ? 'Administrator' : 'Member'" :tone="$user->role === 'admin' ? 'accent' : 'muted'" /></td>
                        <td class="px-4 py-3"><x-badge :label="$user->is_active ? 'Aktif' : 'Nonaktif'" :tone="$user->is_active ? 'accent' : 'danger'" /></td>
                        <td class="px-4 py-3 text-muted">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <x-icon-button href="{{ route('admin.users.edit', $user) }}" label="Edit {{ $user->name }}">
                                <x-icon name="arrow-up-right" class="h-4 w-4" />
                            </x-icon-button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-12 text-center text-sm text-muted">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $users->links() }}</div>
</div>
