<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Jalankan: php artisan db:seed
     * Atau dari kosong: php artisan migrate --seed
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            LandingPageSeeder::class,
            SocialMediaSeeder::class,
            TestimonialSeeder::class,
            SiteSettingSeeder::class,
            AdminUserSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        )->forceFill(['email_verified_at' => now()])->save();
    }
}
