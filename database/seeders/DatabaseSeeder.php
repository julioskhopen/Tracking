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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::create([
            'name' => 'Admin Ekspedisi',
            'email' => 'admin@exptrack.local',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'no_telepon' => '081200000000',
            'alamat' => 'Medan',
        ]);

        User::create([
            'name' => 'Kepala Gudang',
            'email' => 'gudang@exptrack.local',
            'password' => bcrypt('gudang123'),
            'role' => 'kepala_gudang',
            'no_telepon' => '081300000000',
            'alamat' => 'Gudang Medan',
        ]);
    }
}
