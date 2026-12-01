<?php

namespace Database\Seeders;

use App\Models\LandingPageSection;
use Illuminate\Database\Seeder;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        // Konten contoh agar seluruh section landing page dapat direview.
        // TODO Phase 7: pindahkan ke modul CMS/admin.
        $sections = [
            [
                'key' => 'brand_banner',
                'sort_order' => 1,
                'eyebrow' => 'New season · 2026',
                'title' => 'Temukan gaya',
                'highlight' => 'terbaikmu.',
                'description' => 'Koleksi pakaian sederhana, nyaman, dan dibuat dengan perhatian pada setiap detail.',
                'image_path' => '/images/hero/hero-fashion.svg',
                'image_alt' => 'Ilustrasi model mengenakan koleksi fashion TOUCH',
            ],
            [
                'key' => 'campaign',
                'sort_order' => 2,
                'title' => 'Koleksi Pilihan Musim Ini',
                'image_path' => '/images/campaigns/featured-collection.svg',
                'image_alt' => 'Ilustrasi koleksi pilihan TOUCH',
                'cta_url' => '/products',
                'data' => ['items' => 8, 'label' => 'Edisi terbatas'],
            ],
            [
                'key' => 'about',
                'sort_order' => 3,
                'eyebrow' => 'Tentang kami',
                'title' => 'Pakaian untuk keseharian yang lebih percaya diri.',
                'description' => 'TOUCH menghadirkan pilihan pakaian dengan potongan sederhana dan detail yang diperhatikan. Kami percaya gaya yang baik dimulai dari kenyamanan.',
                'image_path' => '/images/editorial/brand-story.svg',
                'image_alt' => 'Ilustrasi tentang brand TOUCH',
                'cta_label' => 'Lihat koleksi',
                'cta_url' => '/products',
            ],
            [
                'key' => 'editorial',
                'sort_order' => 4,
                'eyebrow' => 'Our story',
                'title' => 'Dibuat dengan niat, dipakai dengan percaya diri.',
                'description' => 'Kami percaya pakaian bukan sekadar tampilan. Setiap potongan dirancang agar terasa pas, nyaman, dan relevan untuk keseharian Anda.',
                'image_path' => '/images/editorial/brand-story.svg',
                'image_alt' => 'Ilustrasi proses pembuatan pakaian TOUCH',
                'cta_label' => 'Jelajahi produk',
                'cta_url' => '/products',
                'data' => [
                    'values' => [
                        ['title' => 'Perhatian pada detail', 'body' => 'Jahitan, potongan, dan finishing diperiksa satu per satu.'],
                        ['title' => 'Bahan yang dipilih', 'body' => 'Material dipilih berdasarkan kenyamanan dan daya pakai.'],
                    ],
                ],
            ],
            [
                'key' => 'promo',
                'sort_order' => 5,
                'title' => 'Desain sesuai cerita Anda',
                'description' => 'Wujudkan pakaian yang benar-benar merepresentasikan brand dan komunitas Anda.',
                'image_path' => '/images/banners/custom-design.svg',
                'image_alt' => 'Ilustrasi banner koleksi custom design TOUCH',
                'cta_label' => 'Jelajahi produk',
                'cta_url' => '/products',
            ],
            [
                'key' => 'ceo',
                'sort_order' => 6,
                'eyebrow' => 'A note from us',
                'title' => 'Pesan dari TOUCH',
                'description' => 'Kami ingin pakaian yang dipakai orang merasa dekat dengan mereka — bukan sekadar mengikuti tren, tetapi benar-benar nyaman dan bermakna.',
                'image_path' => '/images/editorial/brand-story.svg',
                'image_alt' => 'Foto perwakilan brand TOUCH',
                'data' => ['name' => 'Tim TOUCH', 'role' => 'Brand'],
            ],
            [
                'key' => 'brands',
                'sort_order' => 7,
                'data' => ['items' => ['TOUCH', 'STUDIO', 'LOCAL', 'COLLECTIVE']],
            ],
        ];

        foreach ($sections as $section) {
            LandingPageSection::updateOrCreate(['key' => $section['key']], $section);
        }
    }
}
