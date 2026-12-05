<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Jadwal;
use App\Models\Studio;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $films = Film::all();
        $studios = Studio::all();

        if ($films->isEmpty() || $studios->isEmpty()) {
            return;
        }

        $tanggal = now()->toDateString();
        $jamList = ['13:00:00', '16:00:00', '19:30:00'];

        foreach ($films as $index => $film) {
            $studio = $studios[$index % $studios->count()];

            foreach ($jamList as $jam) {
                Jadwal::firstOrCreate(
                    [
                        'film_id'   => $film->id,
                        'studio_id' => $studio->id,
                        'tanggal'   => $tanggal,
                        'jam'       => $jam,
                    ],
                    [
                        'harga' => 45000,
                    ]
                );
            }
        }
    }
}
