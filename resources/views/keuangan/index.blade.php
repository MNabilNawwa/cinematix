@extends('layouts.cinematix')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title mb-0">Pemasukan Keuangan &amp; Riwayat Transaksi</h3>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <small class="text-secondary d-block">Total Pemasukan</small>
                <h4 class="fw-bold text-orange mb-0 mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <small class="text-secondary d-block">Pemasukan Cash</small>
                <h4 class="fw-bold text-success mb-0 mt-1">Rp {{ number_format($pemasukanCash, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <small class="text-secondary d-block">Pemasukan Cashless</small>
                <h4 class="fw-bold text-info mb-0 mt-1">Rp {{ number_format($pemasukanCashless, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <small class="text-secondary d-block">Total Tiket Terjual</small>
                <h4 class="fw-bold mb-0 mt-1">{{ number_format($totalTiketTerjual, 0, ',', '.') }} tiket</h4>
            </div>
        </div>
    </div>
</div>

<form method="GET" action="{{ route('keuangan.index') }}" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control">
    </div>
    <div class="col-md-4">
        <select name="metode" class="form-select">
            <option value="">Semua Metode Pembayaran</option>
            <option value="cash" @selected(request('metode') === 'cash')>Cash</option>
            <option value="cashless" @selected(request('metode') === 'cashless')>Cashless</option>
        </select>
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-primary flex-fill">Filter</button>
        @if (request()->filled('tanggal') || request()->filled('metode'))
            <a href="{{ route('keuangan.index') }}" class="btn btn-outline-light">Reset</a>
        @endif
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-cinema table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Waktu Transaksi (Tgl, Bln, Thn, Jam:Mnt:Dtk)</th>
                    <th>Kode Tiket</th>
                    <th>Customer</th>
                    <th>Film &amp; Studio</th>
                    <th>Kursi</th>
                    <th>Metode</th>
                    <th class="text-end">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksis as $trx)
                    @php $waktu = $trx->dibayar_at ?? $trx->created_at; @endphp
                    <tr>
                        <td>{{ $transaksis->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $waktu->format('d F Y') }}</div>
                            <small class="text-orange">{{ $waktu->format('H:i:s') }} WIB</small>
                        </td>
                        <td><span class="badge badge-cx">{{ $trx->kode_tiket ?? 'CMX-' . $trx->id }}</span></td>
                        <td>{{ $trx->user->name }}</td>
                        <td>
                            <div class="fw-semibold">{{ $trx->jadwal->film->judul }}</div>
                            <small class="text-secondary">{{ $trx->jadwal->studio->nama }}</small>
                        </td>
                        <td>
                            {{ $trx->jumlah_tiket }} tiket
                            @if (! empty($trx->kursi))
                                <div class="small text-secondary">{{ implode(', ', $trx->kursi) }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $trx->metode_pembayaran === 'cash' ? 'bg-success' : 'bg-info text-dark' }}">
                                {{ strtoupper($trx->metode_pembayaran ?? 'cashless') }}
                            </span>
                        </td>
                        <td class="text-end fw-bold text-orange">
                            Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-5">Belum ada transaksi pemasukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $transaksis->links('pagination::bootstrap-5') }}</div>
@endsection
