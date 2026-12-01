<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Akun administrator untuk development.
     * Ganti password sebelum produksi.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'admin@touch.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin12345'),
            ]
        );

        // role sengaja tidak mass-assignable.
        $user->forceFill([
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ])->save();
    }
}
