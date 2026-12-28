<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Superadmin',
                'email' => 'superadmin@gmail.com',
                'password' => '123',
                'role' => 'Superadmin',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Apoteker Penanggung Jawab',
                'email' => 'apoteker@apotekdigital.id',
                'password' => '123',
                'role' => 'Superadmin',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => '123',
                'role' => 'Admin',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Kasir Apotek',
                'email' => 'kasir@apotekdigital.id',
                'password' => '123',
                'role' => 'Admin',
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
