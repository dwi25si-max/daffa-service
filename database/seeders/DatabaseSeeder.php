<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(LayananTeknisiSeeder::class);

        // Buat akun Admin default jika belum ada
        if (!User::where('email', 'admin@daffaservice.com')->exists()) {
            User::create([
                'name'     => 'Administrator',
                'email'    => 'admin@daffaservice.com',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]);
        }

        // Buat akun Pelanggan contoh jika belum ada
        if (!User::where('email', 'pelanggan@daffaservice.com')->exists()) {
            User::create([
                'name'     => 'Pelanggan Demo',
                'email'    => 'pelanggan@daffaservice.com',
                'password' => Hash::make('pelanggan123'),
                'role'     => 'pelanggan',
            ]);
        }
    }
}
