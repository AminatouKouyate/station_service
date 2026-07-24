<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrateur',
            'email' => 'admin@station.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Gérant Test',
            'email' => 'gerant@station.com',
            'password' => bcrypt('password'),
            'role' => 'gerant',
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Pompiste Test',
            'email' => 'pompiste@station.com',
            'password' => bcrypt('password'),
            'role' => 'pompiste',
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Comptable Test',
            'email' => 'comptable@station.com',
            'password' => bcrypt('password'),
            'role' => 'comptable',
            'is_active' => true,
        ]);
    }
}
