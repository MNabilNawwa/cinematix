<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $fillable = [
        'user_id',
        'jadwal_id',
        'jumlah_tiket',
        'kursi',
        'total_harga',
        'metode_pembayaran',
        'status',
        'kode_tiket',
        'dibayar_at',
        'kursi_direset_at',
    ];

    protected $casts = [
        'kursi' => 'array',
        'dibayar_at' => 'datetime',
        'kursi_direset_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    /**
     * Customer hanya dapat mengajukan pembatalan maksimal 1 jam sebelum cinema dimulai.
     */
    public function bisaAjukanPembatalan(): bool
    {
        if ($this->status !== 'dibayar' || ! $this->jadwal) {
            return false;
        }

        $waktuTayang = Carbon::parse($this->jadwal->tanggal . ' ' . $this->jadwal->jam);

        return now()->lte($waktuTayang->copy()->subHour());
    }
}