<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = Pemesanan::where('status', 'dibayar');

        $totalPemasukan = (clone $baseQuery)->sum('total_harga');
        $pemasukanCash = (clone $baseQuery)->where('metode_pembayaran', 'cash')->sum('total_harga');
        $pemasukanCashless = (clone $baseQuery)->where('metode_pembayaran', 'cashless')->sum('total_harga');
        $totalTiketTerjual = (clone $baseQuery)->sum('jumlah_tiket');

        $transaksis = Pemesanan::with(['user', 'jadwal.film', 'jadwal.studio'])
            ->where('status', 'dibayar')
            ->when($request->filled('tanggal'), function ($q) use ($request) {
                $q->whereDate('dibayar_at', $request->tanggal);
            })
            ->when($request->filled('metode'), function ($q) use ($request) {
                $q->where('metode_pembayaran', $request->metode);
            })
            ->orderByDesc('dibayar_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('keuangan.index', compact(
            'transaksis',
            'totalPemasukan',
            'pemasukanCash',
            'pemasukanCashless',
            'totalTiketTerjual'
        ));
    }
}
