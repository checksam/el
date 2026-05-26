<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat user untuk testing
        User::factory()->create([
            'name' => 'Admin Rumah Sakit',
            'email' => 'admin@rumahsakit.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        ]);

        User::factory()->create([
            'name' => 'Dokter Budi',
            'email' => 'dokter@rumahsakit.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        ]);

        User::factory()->create([
            'name' => 'Perawat Siti',
            'email' => 'perawat@rumahsakit.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        ]);

        // Buat 5 user random tambahan
        User::factory(5)->create();
    }
}
