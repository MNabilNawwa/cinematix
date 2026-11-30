<?php

namespace Database\Seeders;

use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        $films = [
            ['judul' => 'Bumi Senja', 'genre' => 'Drama', 'durasi' => 118, 'sinopsis' => 'Kisah keluarga di pesisir selatan.'],
            ['judul' => 'Langit Merah', 'genre' => 'Aksi', 'durasi' => 126, 'sinopsis' => 'Misi penyelamatan di tengah kota.'],
            ['judul' => 'Rumah Kosong', 'genre' => 'Horor', 'durasi' => 98, 'sinopsis' => 'Tiga sahabat menginap di rumah tua.'],
            ['judul' => 'Hari Libur', 'genre' => 'Komedi', 'durasi' => 105, 'sinopsis' => 'Liburan kacau satu kantor.'],
        ];

        foreach ($films as $film) {
            Film::firstOrCreate(['judul' => $film['judul']], $film);
        }
    }
}