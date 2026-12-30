<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Petugas Andi',
            'email' => 'petugas@puskesmas.com',
            'password' => Hash::make('password123'), // Password: password123
            'role' => 'petugas',
        ]);
    }
}
