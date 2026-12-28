<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'code' => 'PLG-001',
                'name' => 'Ahmad Fauzi',
                'phone' => '081355110001',
                'address' => 'Jl. Pengayoman No. 15, Makassar',
                'birth_date' => '1988-04-12',
                'notes' => 'Pelanggan tetap resep rutin.',
            ],
            [
                'code' => 'PLG-002',
                'name' => 'Nurul Hidayah',
                'phone' => '081355110002',
                'address' => 'Jl. Hertasning Baru No. 27, Makassar',
                'birth_date' => '1995-08-21',
                'notes' => 'Alergi antibiotik golongan penisilin.',
            ],
            [
                'code' => 'PLG-003',
                'name' => 'Andi Tenri',
                'phone' => '081355110003',
                'address' => 'Jl. Toddopuli Raya No. 9, Makassar',
                'birth_date' => '1979-11-05',
                'notes' => null,
            ],
            [
                'code' => 'PLG-004',
                'name' => 'Muhammad Akbar',
                'phone' => '081355110004',
                'address' => 'Jl. Rappocini Raya No. 34, Makassar',
                'birth_date' => '1992-01-19',
                'notes' => null,
            ],
            [
                'code' => 'PLG-005',
                'name' => 'Syarifah Amina',
                'phone' => '081355110005',
                'address' => 'Jl. Cendrawasih No. 50, Makassar',
                'birth_date' => '1984-06-30',
                'notes' => 'Pelanggan suplemen keluarga.',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['code' => $customer['code']],
                $customer
            );
        }
    }
}
