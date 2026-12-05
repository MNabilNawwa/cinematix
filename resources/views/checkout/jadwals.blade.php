@extends('layouts.cinematix')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="page-title mb-1">Pilih Jadwal Tayang</h3>
        <p class="text-secondary mb-0">{{ $film->judul }} &bull; <span class="badge badge-cx">{{ $film->genre }}</span> &bull; {{ $film->durasi }} menit</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

@if ($jadwals->isEmpty())
    <div class="card">
        <div class="card-body text-center py-5 text-secondary">
            <i class="bi bi-calendar-x fs-1 d-block mb-2 text-orange"></i>
            Belum ada jadwal tayang untuk film ini.
        </div>
    </div>
@else
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach ($jadwals as $jadwal)
            <div class="col">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge badge-cx">{{ $jadwal->studio->nama }}</span>
                                <span class="text-secondary small">
                                    <i class="bi bi-people me-1"></i>Tersedia {{ 200 - count($jadwal->kursiTerjual()) }} / 200 kursi
                                </span>
                            </div>
                            <h5 class="fw-bold mb-1">
                                {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}
                            </h5>
                            <p class="text-secondary mb-3">
                                <i class="bi bi-clock me-1 text-orange"></i>{{ substr($jadwal->jam, 0, 5) }} WIB
                            </p>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <div>
                                <small class="text-secondary d-block">Harga Tiket</small>
                                <span class="fw-bold text-orange">Rp {{ number_format($jadwal->harga, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('checkout.show', $jadwal) }}" class="btn btn-primary btn-sm">
                                Pilih Kursi <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
