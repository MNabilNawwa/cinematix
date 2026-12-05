<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@cinematix.test'],
            [
                'name' => 'Admin Cinematix',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@cinematix.test'],
            [
                'name' => 'Customer Cinematix',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        $this->call([
            FilmSeeder::class,
            StudioSeeder::class,
            JadwalSeeder::class,
        ]);
    }
}