<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Juan',
            'email' => 'juan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'divisi' => 'staff',
        ]);

        // Supplier user
        User::create([
            'nama' => 'Matthew',
            'email' => 'matthew@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'divisi' => 'admin',
        ]);

        User::create([
            'nama' => 'Adrian',
            'email' => 'adrian@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'divisi' => 'admin',
        ]);
    }
}
