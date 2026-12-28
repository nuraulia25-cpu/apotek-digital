<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Analgesik & Antipiretik',
                'description' => 'Obat pereda nyeri dan penurun demam seperti parasetamol dan ibuprofen.',
            ],
            [
                'name' => 'Antibiotik',
                'description' => 'Obat golongan antibiotik untuk infeksi bakteri (penggunaan dengan resep dokter).',
            ],
            [
                'name' => 'Vitamin & Suplemen',
                'description' => 'Suplemen daya tahan tubuh, multivitamin, dan mineral.',
            ],
            [
                'name' => 'Obat Saluran Cerna',
                'description' => 'Antasida, obat maag, antidiare, dan pelancar pencernaan.',
            ],
            [
                'name' => 'Obat Pernapasan & Alergi',
                'description' => 'Obat batuk, pilek, dekongestan, dan antihistamin.',
            ],
            [
                'name' => 'Alat Kesehatan & P3K',
                'description' => 'Perlengkapan pertolongan pertama, antiseptik, dan alat kesehatan ringan.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
