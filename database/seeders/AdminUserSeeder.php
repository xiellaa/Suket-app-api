<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\User::firstOrCreate(
        ['email' => 'admin@gmail.com'], // Email admin Anda
        [
            'name' => 'Admin',
            'password' => \Illuminate\Support\Facades\Hash::make('12345678'), // Ganti dengan password yang kuat
            'role' => 'admin',
        ]
    );
}
}
