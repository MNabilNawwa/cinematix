<?php

namespace Database\Seeders;

use App\Models\Film;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        $films = [
            [
                'judul' => 'Bumi Senja',
                'genre' => 'Drama',
                'durasi' => 118,
                'sinopsis' => 'Kisah keluarga di pesisir selatan.',
                'poster' => '/images/posters/avengers-endgame.jpg',
            ],
            [
                'judul' => 'Dune Part Three',
                'genre' => 'Petualangan',
                'durasi' => 165,
                'sinopsis' => 'Petualangan diluar angkasa di planet asing.',
                'poster' => '/images/posters/dune-part-three.jpg',
            ],
            [
                'judul' => 'Rumah Kosong',
                'genre' => 'Horor',
                'durasi' => 98,
                'sinopsis' => 'Tiga sahabat menginap di rumah tua.',
                'poster' => '/images/posters/avengers-doomsday.webp',
            ],
            [
                'judul' => 'Hari Libur',
                'genre' => 'Komedi',
                'durasi' => 105,
                'sinopsis' => 'Liburan kacau satu kantor.',
                'poster' => '/images/posters/avengers-endgame.jpg',
            ],
        ];

        foreach ($films as $film) {
            Film::updateOrCreate(['judul' => $film['judul']], $film);
        }
    }
}