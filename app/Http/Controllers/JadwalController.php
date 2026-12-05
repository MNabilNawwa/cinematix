<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Jadwal;
use App\Models\Studio;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $jadwals = Jadwal::with(['film', 'studio'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->whereHas('film', function ($sub) use ($request) {
                    $sub->where('judul', 'like', '%' . $request->q . '%');
                });
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam')
            ->paginate(10)
            ->withQueryString();

        return view('jadwals.index', compact('jadwals'));
    }

    public function create()
    {
        $films = Film::orderBy('judul')->get();
        $studios = Studio::orderBy('nama')->get();

        return view('jadwals.create', compact('films', 'studios'));
    }

    public function store(Request $request)
    {
        Jadwal::create($this->validated($request));

        return redirect()->route('jadwals.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        $films = Film::orderBy('judul')->get();
        $studios = Studio::orderBy('nama')->get();

        return view('jadwals.edit', compact('jadwal', 'films', 'studios'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $jadwal->update($this->validated($request));

        return redirect()->route('jadwals.index')->with('success', 'Jadwal berhasil diubah.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwals.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    public function kursi(Jadwal $jadwal)
    {
        $jadwal->load(['film', 'studio']);
        $kursiTerjual = $jadwal->kursiTerjual();
        $pemesanansAktif = $jadwal->pemesanans()
            ->with('user')
            ->where('status', '!=', 'dibatalkan')
            ->whereNull('kursi_direset_at')
            ->latest()
            ->get();

        $baris = range('A', 'T');
        $kolom = range(1, 10);

        return view('jadwals.kursi', compact('jadwal', 'kursiTerjual', 'pemesanansAktif', 'baris', 'kolom'));
    }

    public function resetKursi(Jadwal $jadwal)
    {
        $jadwal->pemesanans()
            ->whereNull('kursi_direset_at')
            ->update(['kursi_direset_at' => now()]);

        return redirect()
            ->route('jadwals.kursi', $jadwal)
            ->with('success', 'Daftar kursi berhasil direset! Cinema siap untuk pemutaran berikutnya dan riwayat transaksi tetap tersimpan.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'film_id'   => 'required|exists:films,id',
            'studio_id' => 'required|exists:studios,id',
            'tanggal'   => 'required|date',
            'jam'       => 'required|date_format:H:i',
            'harga'     => 'required|integer|min:1000|max:10000000',
        ]);
    }
}
