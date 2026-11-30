<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = ['film_id', 'studio_id', 'tanggal', 'jam', 'harga'];

    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }

    // Pemakaian di view: $jadwal->sisa_kursi
    public function getSisaKursiAttribute(): int
    {
        $terpesan = $this->pemesanans()
            ->where('status', '!=', 'dibatalkan')
            ->sum('jumlah_tiket');

        return max(0, $this->studio->kapasitas - $terpesan);
    }
}