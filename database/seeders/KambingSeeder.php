<?php

namespace Database\Seeders;

use App\Models\Kambing;
use Illuminate\Database\Seeder;

class KambingSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Gibas Super',
                'category' => 'sedang',
                'weight' => '35-40kg',
                'age' => '2 Tahun',
                'price' => 3500000,
                'stock' => 4,
                'is_premium' => true,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDCtQ4yei74oEu_t-_Rs2zMYgHCJU8Zi1GlF5IYxJ9jfNmZKnRztvo0sgvRONX_mPg4yHA2RK6gKMjLLioIw6ZwZhPEQZhjquXF9G-nEUfRQkiWK3n4u4qqZ9YDak_MBZHkgTSQ_JY2Gc2V1KOOCckxOhexWmUKGCcTz5K-TXI3gNh1viQFBqRZ8QnybuTcxC3zASBFzEOMAeC9HYlMEnibxLLb_LegQIx_UV0a62-xQuH9eLkwbeqscQ',
                'description' => 'Domba Gibas super sehat, cocok untuk qurban dan aqiqah.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Etawa Grade A',
                'category' => 'besar',
                'weight' => '55-60kg',
                'age' => '2.5 Tahun',
                'price' => 5200000,
                'stock' => 3,
                'is_premium' => false,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD5WfGU-wrQeJ6UdGC8NZjuWydVX2Bs44YAA07yY8qCIXIjRHuWk8ulX7faYa6PbVM3OEM56Js8I0K9QbihCj1MjsFrgidETHs_-X9gytNx-qUnUaD_kmwOQam_nO6uXbw4XLgwrlDlJXX5LmyhQSONC8bdOj1nQfjYEB8xCZPx8fQ-y5N41d5v4gONEMnFuDpxEC7iekczH6EfgEt1rpvfDlEYMwxnOQegcvcDrhwiQcWT3XapAmaSEg',
                'description' => 'Kambing Etawa Grade A dengan postur tinggi dan bulu mengilap.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Boer Pedigree',
                'category' => 'besar',
                'weight' => '70-80kg',
                'age' => '3 Tahun',
                'price' => 7800000,
                'stock' => 2,
                'is_premium' => false,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD77EAvqIRPObqh9qmwFFWL3zid-X-VD8bxHbsNQTugJN_mdLt3KbQOUMQUUpahm4y8OE7WEKf-jY64H1arpbPXcl7kxTrkhOlmaTpqLqTGEMNjC5duBoGLX60CND30ynktVG3FMqIl6HVjRbsvSLlKs8Hhst4y4B_btHfR9xuAdDuT1dDU_96n2BGOipvVK7KB3Ad6MigKSTDPoTU7eX6-7YJTHeSIyEnt2wSsz54IVScYISYuTJR8Vg',
                'description' => 'Boer pedigree bobot besar, kualitas daging premium.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Kacang Lokal',
                'category' => 'kecil',
                'weight' => '25-30kg',
                'age' => '1.5 Tahun',
                'price' => 2400000,
                'stock' => 6,
                'is_premium' => false,
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAZg_m5qcfoucURO8_S2ODtImexrGCyCGTlppaKdVowbqX8S3PqhNY8PxUZH1G5I4Dr6DHwi3HEQQK1IsqybjdXcrihkNFLMq-X4BNYZTnEonLLROnKLfjYA1aJ8k-8J5gnMCAs3aOETdnrOS2j2_Rh0wYGPgO2KHWOuPhzS1p7i1cR4mbX2m4h_Gz1I_J_BTpT_aBns9vqoK6PoxOi0R7B7jJE4VT0RDB2N4vxw8YlkaUEzM3m4XPFzw',
                'description' => 'Kambing Kacang lokal, ukuran pas dan harga ekonomis.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Etawa Grade B',
                'category' => 'sedang',
                'weight' => '50-55kg',
                'age' => '2 Tahun',
                'price' => 4800000,
                'stock' => 3,
                'is_premium' => false,
                'image' => 'https://images.unsplash.com/photo-1524024973431-2ad916746881?auto=format&fit=crop&q=80&w=800',
                'description' => 'Etawa Grade B sehat dan aktif, pilihan tepat untuk qurban.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Gibas Lokal',
                'category' => 'kecil',
                'weight' => '30-35kg',
                'age' => '1.5 Tahun',
                'price' => 3100000,
                'stock' => 5,
                'is_premium' => false,
                'image' => 'https://lh3.googleusercontent.com/aida/AP1WRLtMtQR_JrdXjYeWIIXh3gkCiiUlHPWletA_iNE5vyiz_TYdQc_Igeak7eC6jrD8shXfz0twIti0-HZMkifu3_Lbwz1-8YGbOrYkV8GlRsIsoJech380OdekyaqX2moh2ET_f2RUrecRcTkUNIbj75I1ev1qh1PqKtQKfJ33RcEPB5a5vYbFnVsz6d7qIuc6PAKQAmek2d5jSMZpNO692lZO4xZckQyxNbOCP-XPg_iNmKOTKfRh35vzQATo',
                'description' => 'Domba Gibas lokal, sehat dan terawat.',
                'sort_order' => 6,
            ],
        ];

        foreach ($items as $item) {
            Kambing::updateOrCreate(
                ['name' => $item['name']],
                array_merge($item, ['is_active' => true]),
            );
        }
    }
}
