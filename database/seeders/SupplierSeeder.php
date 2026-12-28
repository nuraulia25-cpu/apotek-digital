<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'code' => 'SUP-001',
                'name' => 'PT Kimia Farma Trading & Distribution',
                'contact_person' => 'Budi Santoso',
                'phone' => '081234567801',
                'email' => 'distribusi@kimiafarma.co.id',
                'address' => 'Jl. Veteran No. 12, Makassar',
                'is_active' => true,
            ],
            [
                'code' => 'SUP-002',
                'name' => 'PT Enseval Putera Megatrading Tbk',
                'contact_person' => 'Siti Rahmawati',
                'phone' => '081234567802',
                'email' => 'sales.mks@enseval.com',
                'address' => 'Jl. Perintis Kemerdekaan KM 10, Makassar',
                'is_active' => true,
            ],
            [
                'code' => 'SUP-003',
                'name' => 'PT Anugrah Argon Medica',
                'contact_person' => 'Hendra Wijaya',
                'phone' => '081234567803',
                'email' => 'order@anugrahargon.com',
                'address' => 'Jl. AP Pettarani No. 45, Makassar',
                'is_active' => true,
            ],
            [
                'code' => 'SUP-004',
                'name' => 'PT Bina San Prima',
                'contact_person' => 'Dewi Lestari',
                'phone' => '081234567804',
                'email' => 'cs@binasanprima.com',
                'address' => 'Jl. Sultan Alauddin No. 88, Makassar',
                'is_active' => true,
            ],
            [
                'code' => 'SUP-005',
                'name' => 'PT Mensa Bina Sukses',
                'contact_person' => 'Rizky Pratama',
                'phone' => '081234567805',
                'email' => 'info@mensabinasukses.co.id',
                'address' => 'Jl. Urip Sumoharjo No. 102, Makassar',
                'is_active' => true,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(
                ['code' => $supplier['code']],
                $supplier
            );
        }
    }
}
