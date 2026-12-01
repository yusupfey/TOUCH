<?php

namespace Database\Seeders;

use App\Models\SocialMedia;
use Illuminate\Database\Seeder;

class SocialMediaSeeder extends Seeder
{
    public function run(): void
    {
        // URL contoh: ganti dengan akun resmi brand sebelum produksi.
        $items = [
            ['Instagram', 'https://instagram.com/', 'social-01.svg', 'Koleksi harian', false],
            ['Instagram', 'https://instagram.com/', 'social-02.svg', 'Detail jahitan', false],
            ['TikTok', 'https://www.tiktok.com/', 'social-03.svg', 'Di balik layar', true],
            ['Instagram', 'https://instagram.com/', 'social-04.svg', 'Outfit of the day', false],
            ['TikTok', 'https://www.tiktok.com/', 'social-05.svg', 'Proses produksi', true],
            ['Instagram', 'https://instagram.com/', 'social-06.svg', 'Koleksi baru', false],
        ];

        foreach ($items as $index => $item) {
            [$platform, $url, $image, $caption, $isVideo] = $item;

            SocialMedia::updateOrCreate(['url' => $url, 'caption' => $caption], [
                'platform' => $platform,
                'image_path' => '/images/social/'.$image,
                'is_video' => $isVideo,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
