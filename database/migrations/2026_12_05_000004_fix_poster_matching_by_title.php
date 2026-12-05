<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $films = DB::table('films')->get();

        foreach ($films as $film) {
            $judul = strtolower($film->judul);
            $poster = null;

            if (str_contains($judul, 'doomsday')) {
                $poster = '/images/posters/avengers-doomsday.webp';
            } elseif (str_contains($judul, 'endgame')) {
                $poster = '/images/posters/avengers-endgame.jpg';
            } elseif (str_contains($judul, 'dune')) {
                $poster = '/images/posters/dune-part-three.jpg';
            }

            if ($poster !== null) {
                DB::table('films')
                    ->where('id', $film->id)
                    ->update(['poster' => $poster]);
            }
        }
    }

    public function down(): void
    {
        //
    }
};
