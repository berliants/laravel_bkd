<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // 1 Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'), // password terenkripsi
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 5 Operator
        for ($i = 0; $i < 5; $i++) {
            User::create([
                'name' => $faker->name,
                'email' => "operator{$i}@example.com", // pastikan unik
                'password' => Hash::make('password123'),
                'role' => 'operator',
                'is_active' => true,
            ]);
        }

        // 20 User biasa
        for ($i = 0; $i < 20; $i++) {
            User::create([
                'name' => $faker->name,
                'email' => "user{$i}@example.com",
                'password' => Hash::make('password123'),
                'role' => 'user',
                'is_active' => true,
            ]);
        }
    }
}