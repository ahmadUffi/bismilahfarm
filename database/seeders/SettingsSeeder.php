<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_name' => 'bismilahfarm',
            'hero_title' => 'Kambing Segar Langsung dari Kandang ke Meja Anda',
            'hero_subtitle' => 'Nikmati layanan qurban dan aqiqah premium dengan transparansi penuh, pemeliharaan organik, dan sistem pembayaran fleksibel untuk keberkahan keluarga Anda.',
            'whatsapp_number' => '6281234567890',
            'instagram_url' => 'https://instagram.com/kandangberkah',
            'facebook_url' => 'https://facebook.com/kandangberkah',
            'tiktok_url' => '',
            'contact_phone' => '+62 812-3456-7890',
            'contact_email' => 'info@kandangberkah.com',
            'footer_tagline' => 'Premium Agricultural Heritage. Kami berkomitmen menyediakan hewan ternak berkualitas tinggi untuk ritual suci dan konsumsi harian Anda.',
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        Setting::flushCache();
    }
}
