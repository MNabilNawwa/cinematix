@extends('layouts.cinematix')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title">{{ auth()->user()->isAdmin() ? 'Kelola Pemesanan &amp; Persetujuan Batal' : 'Tiket &amp; Pemesanan Saya' }}</h3>
    @if (auth()->user()->isCustomer())
        <a href="{{ route('home') }}#film-list" class="btn btn-primary"><i class="bi bi-ticket-perforated me-1"></i>Pesan Tiket</a>
    @endif
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-cinema table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    @if (auth()->user()->isAdmin())
                        <th>Pemesan</th>
                    @endif
                    <th>Film</th>
                    <th>Studio</th>
                    <th>Jadwal</th>
                    <th>Tiket</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pemesanans as $pemesanan)
                    <tr>
                        <td>{{ $pemesanans->firstItem() + $loop->index }}</td>
                        @if (auth()->user()->isAdmin())
                            <td>{{ $pemesanan->user->name }}</td>
                        @endif
                        <td class="fw-semibold">{{ $pemesanan->jadwal->film->judul }}</td>
                        <td><span class="badge badge-cx">{{ $pemesanan->jadwal->studio->nama }}</span></td>
                        <td>
                            {{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal)->format('d M Y') }}
                            &bull; {{ substr($pemesanan->jadwal->jam, 0, 5) }} WIB
                        </td>
                        <td>
                            {{ $pemesanan->jumlah_tiket }} kursi
                            @if (! empty($pemesanan->kursi))
                                <div class="small text-orange">{{ implode(', ', $pemesanan->kursi) }}</div>
                            @endif
                        </td>
                        <td>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @if ($pemesanan->status === 'dibayar')
                                <span class="badge bg-success">Dibayar</span>
                            @elseif ($pemesanan->status === 'menunggu_batal')
                                <span class="badge bg-warning text-dark">Menunggu Persetujuan Batal</span>
                            @elseif ($pemesanan->status === 'dibatalkan')
                                <span class="badge bg-danger">Dibatalkan</span>
                            @else
                                <span class="badge bg-secondary">Pending</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if ($pemesanan->status === 'dibayar')
                                <a href="{{ route('checkout.tiket', $pemesanan) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-award"></i> Tiket
                                </a>
                            @endif

                            @if (auth()->user()->isCustomer())
                                @if ($pemesanan->status === 'dibayar')
                                    @if ($pemesanan->bisaAjukanPembatalan())
                                        <form action="{{ route('pemesanans.ajukan-batal', $pemesanan) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Ajukan pembatalan tiket ini ke Admin?')">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-x-circle"></i> Ajukan Batal
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge bg-secondary ms-1" title="Pembatalan maksimal 1 jam sebelum film dimulai">
                                            Batas Batal Lewat
                                        </span>
                                    @endif
                                @endif
                            @else
                                @if ($pemesanan->status === 'menunggu_batal')
                                    <form action="{{ route('pemesanans.setujui-batal', $pemesanan) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Setujui pembatalan dan kembalikan kursi?')">
                                        @csrf
                                        <button class="btn btn-sm btn-success">
                                            <i class="bi bi-check-lg"></i> Setujui Batal
                                        </button>
                                    </form>
                                    <form action="{{ route('pemesanans.tolak-batal', $pemesanan) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Tolak permintaan pembatalan ini?')">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 9 : 8 }}" class="text-center text-secondary py-5">
                            Belum ada pemesanan tiket.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $pemesanans->links('pagination::bootstrap-5') }}</div>
@endsection
