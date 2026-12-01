<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:member,admin'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        // Cegah Administrator terakhir diturunkan atau dinonaktifkan.
        $isLeavingAdmin = $user->role === 'admin'
            && ($data['role'] !== 'admin' || ! $request->boolean('is_active'));

        if ($isLeavingAdmin) {
            $otherAdmins = User::query()
                ->where('role', 'admin')
                ->where('is_active', true)
                ->where('id', '!=', $user->id)
                ->count();

            abort_if($otherAdmins === 0, 422, 'Harus ada minimal satu administrator aktif.');
        }

        $user->forceFill([
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active'),
        ])->save();

        return redirect()->route('admin.users.index')->with('status', 'Data pengguna diperbarui.');
    }
}
