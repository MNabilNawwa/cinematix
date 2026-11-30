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

        $this->call([
            FilmSeeder::class,
            StudioSeeder::class,
        ]);
    }
}