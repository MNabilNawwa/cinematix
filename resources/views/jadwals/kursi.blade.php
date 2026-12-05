@extends('layouts.cinematix')

@section('content')
<style>
    .cinema-screen {
        background: linear-gradient(180deg, rgba(255, 122, 0, 0.35), rgba(255, 122, 0, 0.05));
        border-top: 4px solid var(--cx-orange);
        border-radius: 50% 50% 0 0 / 18px 18px 0 0;
        color: var(--cx-orange);
        font-weight: 800;
        letter-spacing: .35em;
        padding: 10px 0;
        text-align: center;
        margin: 0 auto 24px;
        max-width: 520px;
    }
    .seat-grid-wrap { overflow-x: auto; padding-bottom: 8px; }
    .seat-row { display: flex; align-items: center; justify-content: center; gap: 6px; margin-bottom: 6px; min-width: 480px; }
    .seat-row-label { width: 24px; text-align: center; font-size: .78rem; font-weight: 700; color: #9a9a9a; }
    .seat-aisle { width: 18px; }
    .seat-box {
        width: 36px; height: 32px; border-radius: 6px 6px 3px 3px;
        border: 1px solid #383838; background: #1c1c1c; color: #9a9a9a;
        font-size: .72rem; font-weight: 600; display: inline-flex; align-items: center; justify-content: center;
    }
    .seat-box.booked {
        background: #4b1d1d; border-color: #7f2929; color: #f5b5b5; font-weight: 700;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="page-title mb-1">Pantau &amp; Reset Kursi (Admin)</h3>
        <p class="text-secondary mb-0">
            {{ $jadwal->film->judul }} &bull;
            <span class="badge badge-cx">{{ $jadwal->studio->nama }}</span> &bull;
            {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }} {{ substr($jadwal->jam, 0, 5) }} WIB
        </p>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('jadwals.reset-kursi', $jadwal) }}" method="POST"
              onsubmit="return confirm('Reset semua kursi pada jadwal ini karena cinema telah selesai? Riwayat pemasukan keuangan tetap tersimpan.')">
            @csrf
            <button class="btn btn-danger" {{ count($kursiTerjual) === 0 ? 'disabled' : '' }}>
                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Kursi (Cinema Selesai)
            </button>
        </form>
        <a href="{{ route('jadwals.index') }}" class="btn btn-outline-light">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <div class="cinema-screen">SCREEN</div>
                <div class="d-flex justify-content-center gap-4 mb-4 small text-secondary">
                    <span>Terisi: <strong class="text-danger">{{ count($kursiTerjual) }}</strong></span>
                    <span>Kosong: <strong class="text-success">{{ 200 - count($kursiTerjual) }}</strong></span>
                    <span>Total: <strong>200 kursi</strong></span>
                </div>

                <div class="seat-grid-wrap">
                    @foreach ($baris as $huruf)
                        <div class="seat-row">
                            <span class="seat-row-label">{{ $huruf }}</span>
                            @foreach ($kolom as $angka)
                                @if ($angka === 6)
                                    <span class="seat-aisle"></span>
                                @endif
                                @php
                                    $kode = $huruf . $angka;
                                    $isBooked = in_array($kode, $kursiTerjual, true);
                                @endphp
                                <span class="seat-box {{ $isBooked ? 'booked' : '' }}" title="Kursi {{ $kode }}">
                                    {{ $kode }}
                                </span>
                            @endforeach
                            <span class="seat-row-label">{{ $huruf }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold mb-3"><i class="bi bi-people me-2 text-orange"></i>Daftar Pemesan Sesi Ini</h5>
                @forelse ($pemesanansAktif as $item)
                    <div class="p-3 rounded mb-2" style="background:#0f0f0f;border:1px solid #2a2a2a;">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold">{{ $item->user->name }}</span>
                            <span class="badge bg-success">{{ strtoupper($item->status) }}</span>
                        </div>
                        <div class="small text-orange mt-1">
                            Kursi: {{ ! empty($item->kursi) ? implode(', ', $item->kursi) : $item->jumlah_tiket . ' tiket' }}
                        </div>
                        <div class="small text-secondary mt-1">
                            {{ $item->kode_tiket ?? '-' }} &bull; {{ ($item->dibayar_at ?? $item->created_at)->format('d/m/Y H:i:s') }}
                        </div>
                    </div>
                @empty
                    <p class="text-secondary small mb-0">Belum ada kursi yang terisi pada sesi ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
