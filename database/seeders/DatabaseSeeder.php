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
        // Dummy Dosen
        User::create([
            'name' => 'Dosen Budi',
            'identifier' => '12345',
            'role' => 'Dosen',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        // Dummy Admin
        User::create([
            'name' => 'Admin Sistem',
            'identifier' => 'admin123',
            'role' => 'Admin',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);
    }
}
