<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Memanggil Seeder Mobil
        $this->call([
            MobilSeeder::class,
        ]);

        // 2. Membuat Akun Admin Pertama
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Admin Utama',
                'password' => Hash::make('password123'),
                'role'     => '',
            ]
        );

        // 3. Membuat Akun Admin Kedua
        User::updateOrCreate(
            ['email' => 'dhentowulan@gmail.com'], 
            [
                'name'     => 'Toto Sunarto',       
                'password' => Hash::make('citeureup70'), 
                'role'     => 'admin',
            ]
        );
    }
}