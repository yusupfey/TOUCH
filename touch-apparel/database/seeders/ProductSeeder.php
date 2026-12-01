<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Data contoh untuk membuat katalog dapat direview. Bukan data produksi.
        $products = [
            ['Jaket Oversize Studio', 'jaket-oversize-studio', 'outerwear', 289000, 'New', 4.9, 128, true, 3],
            ['Kemeja Linen Santai', 'kemeja-linen-santai', 'kemeja', 219000, null, 4.8, 76, true, 6],
            ['Kaos Grafis Editorial', 'kaos-grafis-editorial', 'kaos', 149000, 'New', 4.7, 203, true, 1],
            ['Celana Kargo Utilitas', 'celana-kargo-utilitas', 'celana', 265000, null, 4.8, 91, true, 7],
            ['Jaket Denim Klasik', 'jaket-denim-klasik', 'outerwear', 345000, 'Sale', 4.9, 64, true, 4],
            ['Kemeja Oxford Putih', 'kemeja-oxford-putih', 'kemeja', 235000, null, 4.6, 52, false, null],
            ['Kaos Polos Premium', 'kaos-polos-premium', 'kaos', 119000, null, 4.7, 310, false, 2],
            ['Celana Chino Slim', 'celana-chino-slim', 'celana', 249000, 'New', 4.5, 47, false, null],
            ['Hoodie Heavyweight', 'hoodie-heavyweight', 'outerwear', 319000, null, 4.9, 156, true, 5],
            ['Seragam Konveksi Custom', 'seragam-konveksi-custom', 'konveksi', 199000, null, 4.8, 88, false, 8],
            ['Kemeja Flanel Kotak', 'kemeja-flanel-kotak', 'kemeja', 259000, null, 4.6, 39, false, null],
            ['Tote Kanvas TOUCH', 'tote-kanvas-touch', 'konveksi', 99000, 'New', 4.7, 121, true, 9],
        ];

        foreach ($products as $index => $item) {
            [$name, $slug, $categorySlug, $price, $badge, $rating, $reviews, $featured, $bestSellerRank] = $item;

            $category = Category::query()->where('slug', $categorySlug)->firstOrFail();

            Product::updateOrCreate(['slug' => $slug], [
                'category_id' => $category->id,
                'name' => $name,
                'description' => 'Detail lengkap produk akan dikelola melalui modul produk.',
                'price' => $price,
                'image_path' => sprintf('/images/products/product-%02d.svg', ($index % 6) + 1),
                'stock' => 25,
                'badge' => $badge,
                'rating' => $rating,
                'reviews_count' => $reviews,
                'is_active' => true,
                'is_featured' => $featured,
                'best_seller_rank' => $bestSellerRank,
                'sort_order' => $index + 1,
            ]);
        }

        // Contoh produk konveksi dengan ukuran & field kustom dinamis.
        $customization = [
            'back_number' => ['enabled' => true, 'label' => 'Nomor Punggung', 'position' => 'Punggung', 'kind' => 'text', 'count' => 1],
            'back_name' => ['enabled' => true, 'label' => 'Nama Punggung', 'position' => 'Punggung', 'kind' => 'text', 'count' => 1],
            'chest_right' => ['enabled' => true, 'label' => 'Logo Dada Kanan', 'position' => 'Dada kanan', 'kind' => 'image', 'count' => 1],
            'front_sponsor' => ['enabled' => true, 'label' => 'Teks Sponsor Depan', 'position' => 'Depan', 'kind' => 'text', 'count' => 2],
        ];

        foreach (['jaket-oversize-studio', 'kaos-grafis-editorial', 'seragam-konveksi-custom'] as $slug) {
            $product = Product::query()->where('slug', $slug)->first();

            if ($product) {
                // Pakai Eloquent agar cast 'array' diterapkan saat menyimpan JSON.
                $product->update([
                    'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                    'customization' => $customization,
                ]);
            }
        }
    }
}
