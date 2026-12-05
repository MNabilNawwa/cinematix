<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $pemesanans = Pemesanan::with(['user', 'jadwal.film', 'jadwal.studio'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->paginate(10);

        return view('pemesanans.index', compact('pemesanans'));
    }

    public function create(Request $request)
    {
        abort_if($request->user()->isAdmin(), 403, 'Admin tidak diperbolehkan melakukan pembelian tiket.');

        $jadwals = Jadwal::with(['film', 'studio'])
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get();

        return view('pemesanans.create', compact('jadwals'));
    }

    public function store(Request $request)
    {
        abort_if($request->user()->isAdmin(), 403, 'Admin tidak diperbolehkan melakukan pembelian tiket.');

        $data = $request->validate([
            'jadwal_id'    => 'required|exists:jadwals,id',
            'jumlah_tiket' => 'required|integer|min:1|max:20',
            'status'       => 'nullable|in:pending,dibayar,dibatalkan',
        ]);

        $jadwal = Jadwal::with('studio')->findOrFail($data['jadwal_id']);

        if ($data['jumlah_tiket'] > $jadwal->sisa_kursi) {
            return back()
                ->withErrors(['jumlah_tiket' => "Sisa kursi tidak mencukupi (tersedia {$jadwal->sisa_kursi} kursi)."])
                ->withInput();
        }

        $status = $request->user()->isAdmin() && ! empty($data['status'])
            ? $data['status']
            : 'pending';

        Pemesanan::create([
            'user_id'      => $request->user()->id,
            'jadwal_id'    => $jadwal->id,
            'jumlah_tiket' => $data['jumlah_tiket'],
            'total_harga'  => $jadwal->harga * $data['jumlah_tiket'],
            'status'       => $status,
        ]);

        return redirect()->route('pemesanans.index')->with('success', 'Pemesanan tiket berhasil dibuat.');
    }

    public function edit(Request $request, Pemesanan $pemesanan)
    {
        abort_if(! $request->user()->isAdmin(), 403, 'Customer tidak dapat mengubah data tiket secara langsung.');

        $jadwals = Jadwal::with(['film', 'studio'])
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get();

        return view('pemesanans.edit', compact('pemesanan', 'jadwals'));
    }

    public function update(Request $request, Pemesanan $pemesanan)
    {
        abort_if(! $request->user()->isAdmin(), 403, 'Customer tidak dapat mengubah data tiket secara langsung.');

        $data = $request->validate([
            'jadwal_id'    => 'required|exists:jadwals,id',
            'jumlah_tiket' => 'required|integer|min:1|max:20',
            'status'       => 'required|in:pending,dibayar,dibatalkan',
        ]);

        $jadwal = Jadwal::with('studio')->findOrFail($data['jadwal_id']);

        // Hitung sisa kursi dengan mengembalikan kursi pemesanan saat ini jika jadwal sama & belum dibatalkan
        $kursiTersedia = $jadwal->sisa_kursi;
        if ($pemesanan->jadwal_id === $jadwal->id && $pemesanan->status !== 'dibatalkan') {
            $kursiTersedia += $pemesanan->jumlah_tiket;
        }

        if ($data['status'] !== 'dibatalkan' && $data['jumlah_tiket'] > $kursiTersedia) {
            return back()
                ->withErrors(['jumlah_tiket' => "Sisa kursi tidak mencukupi (tersedia {$kursiTersedia} kursi)."])
                ->withInput();
        }

        $pemesanan->update([
            'jadwal_id'    => $jadwal->id,
            'jumlah_tiket' => $data['jumlah_tiket'],
            'total_harga'  => $jadwal->harga * $data['jumlah_tiket'],
            'status'       => $request->user()->isAdmin() ? $data['status'] : ($data['status'] === 'dibatalkan' ? 'dibatalkan' : $pemesanan->status),
        ]);

        return redirect()->route('pemesanans.index')->with('success', 'Pemesanan berhasil diperbarui.');
    }

    public function destroy(Request $request, Pemesanan $pemesanan)
    {
        abort_if(! $request->user()->isAdmin(), 403, 'Customer tidak dapat menghapus tiket secara langsung.');

        $pemesanan->delete();

        return redirect()->route('pemesanans.index')->with('success', 'Pemesanan berhasil dihapus.');
    }

    public function ajukanBatal(Request $request, Pemesanan $pemesanan)
    {
        abort_if($request->user()->isAdmin() || $pemesanan->user_id !== $request->user()->id, 403);

        $pemesanan->load('jadwal');

        if (! $pemesanan->bisaAjukanPembatalan()) {
            return back()->withErrors([
                'batal' => 'Pembatalan hanya dapat diajukan maksimal 1 jam sebelum cinema dimulai untuk tiket berstatus dibayar.',
            ]);
        }

        $pemesanan->update(['status' => 'menunggu_batal']);

        return redirect()->route('pemesanans.index')
            ->with('success', 'Permintaan pembatalan berhasil dikirim dan menunggu persetujuan Admin.');
    }

    public function setujuiBatal(Request $request, Pemesanan $pemesanan)
    {
        abort_if(! $request->user()->isAdmin(), 403);

        if ($pemesanan->status !== 'menunggu_batal') {
            return back()->withErrors(['batal' => 'Pemesanan ini tidak dalam status menunggu pembatalan.']);
        }

        $pemesanan->update(['status' => 'dibatalkan']);

        return redirect()->route('pemesanans.index')
            ->with('success', 'Pembatalan disetujui. Kursi telah dikembalikan menjadi tersedia.');
    }

    public function tolakBatal(Request $request, Pemesanan $pemesanan)
    {
        abort_if(! $request->user()->isAdmin(), 403);

        if ($pemesanan->status !== 'menunggu_batal') {
            return back()->withErrors(['batal' => 'Pemesanan ini tidak dalam status menunggu pembatalan.']);
        }

        $pemesanan->update(['status' => 'dibayar']);

        return redirect()->route('pemesanans.index')
            ->with('success', 'Permintaan pembatalan ditolak. Tiket tetap aktif.');
    }

    private function authorizeOwnerOrAdmin(Request $request, Pemesanan $pemesanan): void
    {
        if (! $request->user()->isAdmin() && $pemesanan->user_id !== $request->user()->id) {
            abort(403);
        }
    }
}
