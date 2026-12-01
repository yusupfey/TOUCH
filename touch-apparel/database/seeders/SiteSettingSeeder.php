<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'label' => 'Nama website', 'value' => 'TOUCH'],
            ['key' => 'site_description', 'label' => 'Deskripsi singkat', 'value' => 'Fashion & konveksi dengan gaya editorial.'],
            ['key' => 'contact_email', 'label' => 'Email kontak', 'value' => 'halo@touch.test'],
            ['key' => 'bank_name', 'label' => 'Bank tujuan', 'value' => 'Contoh Bank'],
            ['key' => 'bank_account_number', 'label' => 'Nomor rekening', 'value' => '0000000000'],
            ['key' => 'bank_account_name', 'label' => 'Atas nama', 'value' => 'TOUCH'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
