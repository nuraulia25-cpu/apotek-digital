<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'app_name' => 'Apotek Digital',
                'copyright' => '© 2026 Apotek Digital. All rights reserved.',
                'keywords' => 'Apotek Digital, manajemen apotek, stok obat, FEFO, penjualan, pembelian, laravel 13',
                'description' => 'Apotek Digital — Sistem manajemen apotek terintegrasi untuk pengelolaan obat, stok, pembelian, penjualan FEFO, dan pemantauan kedaluwarsa.',
                'logo' => null,
            ]
        );
    }
}
