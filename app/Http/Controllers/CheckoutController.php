<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Jadwal;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function pilihJadwal(Request $request, Film $film)
    {
        abort_if($request->user()->isAdmin(), 403, 'Admin tidak diperbolehkan melakukan pembelian tiket.');

        $jadwals = $film->jadwals()
            ->with('studio')
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get();

        return view('checkout.jadwals', compact('film', 'jadwals'));
    }

    public function show(Request $request, Jadwal $jadwal)
    {
        abort_if($request->user()->isAdmin(), 403, 'Admin tidak diperbolehkan melakukan pembelian tiket.');

        $jadwal->load(['film', 'studio']);
        $kursiTerjual = $jadwal->kursiTerjual();
        $baris = range('A', 'T'); // 20 baris (A - T)
        $kolom = range(1, 10);    // 10 kolom (1 - 10)

        return view('checkout.index', compact('jadwal', 'kursiTerjual', 'baris', 'kolom'));
    }

    public function store(Request $request, Jadwal $jadwal)
    {
        abort_if($request->user()->isAdmin(), 403, 'Admin tidak diperbolehkan melakukan pembelian tiket.');

        $data = $request->validate([
            'kursi'             => 'required|array|min:1|max:20',
            'kursi.*'           => ['required', 'string', 'regex:/^[A-T](10|[1-9])$/'],
            'metode_pembayaran' => 'required|in:cash,cashless',
        ], [
            'kursi.required' => 'Silakan pilih minimal 1 kursi terlebih dahulu.',
            'kursi.min'      => 'Silakan pilih minimal 1 kursi terlebih dahulu.',
        ]);

        $selectedSeats = array_values(array_unique($data['kursi']));

        $pemesanan = DB::transaction(function () use ($request, $jadwal, $selectedSeats, $data) {
            $bookedSeats = $jadwal->pemesanans()
                ->where('status', '!=', 'dibatalkan')
                ->whereNull('kursi_direset_at')
                ->whereNotNull('kursi')
                ->lockForUpdate()
                ->pluck('kursi')
                ->flatten()
                ->filter()
                ->all();

            $bentrok = array_values(array_intersect($selectedSeats, $bookedSeats));
            if (! empty($bentrok)) {
                return $bentrok;
            }

            return Pemesanan::create([
                'user_id'           => $request->user()->id,
                'jadwal_id'         => $jadwal->id,
                'jumlah_tiket'      => count($selectedSeats),
                'kursi'             => $selectedSeats,
                'total_harga'       => $jadwal->harga * count($selectedSeats),
                'metode_pembayaran' => $data['metode_pembayaran'],
                'status'            => 'dibayar',
                'kode_tiket'        => 'CMX-' . strtoupper(Str::random(8)),
                'dibayar_at'        => now(),
            ]);
        });

        if (is_array($pemesanan)) {
            return back()
                ->withErrors(['kursi' => 'Kursi ' . implode(', ', $pemesanan) . ' sudah dibooking/terjual. Silakan pilih kursi lain.'])
                ->withInput();
        }

        return redirect()
            ->route('checkout.tiket', $pemesanan)
            ->with('success', 'Pembayaran berhasil! Sertifikat tiket Anda siap dicetak.');
    }

    public function tiket(Request $request, Pemesanan $pemesanan)
    {
        if (! $request->user()->isAdmin() && $pemesanan->user_id !== $request->user()->id) {
            abort(403);
        }

        $pemesanan->load(['user', 'jadwal.film', 'jadwal.studio']);

        return view('checkout.tiket', compact('pemesanan'));
    }
}
