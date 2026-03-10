<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat User default (opsional)
        User::factory()->create([
            'name' => 'Admin BMKG',
            'email' => 'admin@bmkg.go.id',
            'password' => bcrypt('password123'),
        ]);

        // 2. Memanggil IklimSeeder untuk mengimport data CSV
        $this->call([
            IklimSeeder::class,
        ]);
    }
}
