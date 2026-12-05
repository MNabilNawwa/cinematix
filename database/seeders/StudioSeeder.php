<?php

namespace Database\Seeders;

use App\Models\Studio;
use Illuminate\Database\Seeder;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        $studios = [
            ['nama' => 'Studio 1', 'kapasitas' => 100],
            ['nama' => 'Studio 2', 'kapasitas' => 80],
            ['nama' => 'Studio 3 (Premiere)', 'kapasitas' => 40],
        ];

        foreach ($studios as $studio) {
            Studio::firstOrCreate(['nama' => $studio['nama']], $studio);
        }
    }
}