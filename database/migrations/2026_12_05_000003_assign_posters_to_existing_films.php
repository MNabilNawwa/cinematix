<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $posters = [
            '/images/posters/avengers-endgame.jpg',
            '/images/posters/dune-part-three.jpg',
            '/images/posters/avengers-doomsday.webp',
        ];

        $films = DB::table('films')->orderBy('id')->get();

        foreach ($films as $index => $film) {
            DB::table('films')
                ->where('id', $film->id)
                ->update(['poster' => $posters[$index % count($posters)]]);
        }
    }

    public function down(): void
    {
        // Tidak menghapus poster pada rollback agar data tetap aman
    }
};
