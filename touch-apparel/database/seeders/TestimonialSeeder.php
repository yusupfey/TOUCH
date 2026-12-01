<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya testimoni dengan status approved yang tampil di landing page.
        $testimonials = [
            ['Nadia P.', 'Member', 'Bahannya nyaman dan detail jahitannya rapi. Pengiriman juga cepat.', 5],
            ['Rizky A.', 'Member', 'Potongannya pas di badan. Jadi pilihan untuk pemakaian sehari-hari.', 5],
            ['Sarah M.', 'Member', 'Pelayanan responsif dan harga sesuai kualitas. Pasti pesan lagi.', 5],
        ];

        foreach ($testimonials as $index => $item) {
            [$name, $role, $quote, $rating] = $item;

            Testimonial::updateOrCreate(['name' => $name, 'quote' => $quote], [
                'role' => $role,
                'rating' => $rating,
                'status' => 'approved',
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
