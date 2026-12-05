@extends('layouts.cinematix')

@section('content')
<style>
    .ticket-certificate {
        background: linear-gradient(145deg, #141414, #0b0b0b);
        border: 2px solid var(--cx-orange);
        border-radius: 18px;
        position: relative;
        overflow: hidden;
    }
    .ticket-certificate::before {
        content: '';
        position: absolute;
        inset: 8px;
        border: 1px dashed rgba(255, 122, 0, .45);
        border-radius: 12px;
        pointer-events: none;
    }
    .ticket-stamp {
        display: inline-block;
        border: 2px solid #22c55e;
        color: #22c55e;
        padding: 4px 14px;
        border-radius: 8px;
        font-weight: 800;
        letter-spacing: .12em;
        font-size: .8rem;
        transform: rotate(-3deg);
    }
    @media print {
        nav, footer, .no-print, .alert {
            display: none !important;
        }
        body {
            background: #fff !important;
            color: #111 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        main.container {
            max-width: 100% !important;
            padding: 0 !important;
        }
        .ticket-certificate {
            background: #fff !important;
            color: #111 !important;
            border: 2px solid #ff7a00 !important;
            box-shadow: none !important;
        }
        .ticket-certificate .text-secondary {
            color: #555 !important;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <h3 class="page-title mb-0">Sertifikat Tiket Resmi</h3>
    <div class="d-flex gap-2">
        <button type="button" onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-file-earmark-pdf me-1"></i>Cetak / Download PDF
        </button>
        <a href="{{ route('pemesanans.index') }}" class="btn btn-outline-light">
            Daftar Pemesanan
        </a>
    </div>
</div>

<div class="ticket-certificate p-4 p-md-5 mx-auto" style="max-width: 780px;">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 pb-4 border-bottom">
        <div>
            <div class="brand d-flex align-items-center fs-3 mb-1">
                <img src="{{ asset('images/logo-cinematix.png') }}" alt="Cinematix" width="32" height="32" class="me-2">CINEMA<span>TIX</span>
            </div>
            <p class="text-secondary small mb-0">SERTIFIKAT TIKET BIOSKOP RESMI</p>
        </div>
        <div class="text-md-end">
            <span class="ticket-stamp mb-2">TERVERIFIKASI &bull; LUNAS</span>
            <div class="small text-secondary mt-1">Kode Tiket</div>
            <div class="fs-5 fw-bold text-orange">{{ $pemesanan->kode_tiket ?? 'CMX-' . str_pad($pemesanan->id, 6, '0', STR_PAD_LEFT) }}</div>
        </div>
    </div>

    <div class="row g-4 py-4">
        <div class="col-md-6">
            <small class="text-secondary d-block">Nama Pemesan</small>
            <div class="fw-bold fs-5 mb-3">{{ $pemesanan->user->name }}</div>

            <small class="text-secondary d-block">Judul Film</small>
            <div class="fw-bold fs-5 text-orange mb-3">{{ $pemesanan->jadwal->film->judul }}</div>

            <small class="text-secondary d-block">Studio</small>
            <div class="fw-semibold">{{ $pemesanan->jadwal->studio->nama }}</div>
        </div>

        <div class="col-md-6">
            <small class="text-secondary d-block">Tanggal &amp; Jam Tayang</small>
            <div class="fw-semibold mb-3">
                {{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal)->format('d M Y') }} &bull;
                {{ substr($pemesanan->jadwal->jam, 0, 5) }} WIB
            </div>

            <small class="text-secondary d-block">Nomor Kursi ({{ $pemesanan->jumlah_tiket }} Tiket)</small>
            <div class="fw-bold fs-5 mb-3">
                @if (! empty($pemesanan->kursi))
                    {{ implode(', ', $pemesanan->kursi) }}
                @else
                    {{ $pemesanan->jumlah_tiket }} Kursi
                @endif
            </div>

            <small class="text-secondary d-block">Metode Pembayaran</small>
            <div class="fw-semibold text-uppercase">
                {{ $pemesanan->metode_pembayaran ?? 'cashless' }}
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center pt-4 border-top flex-wrap gap-2">
        <div>
            <small class="text-secondary d-block">Waktu Pembayaran</small>
            <span>{{ ($pemesanan->dibayar_at ?? $pemesanan->created_at)->format('d M Y, H:i') }} WIB</span>
        </div>
        <div class="text-md-end">
            <small class="text-secondary d-block">Total Pembayaran</small>
            <span class="fs-4 fw-bold text-orange">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
        </div>
    </div>
</div>
@endsection
