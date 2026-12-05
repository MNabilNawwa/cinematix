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
        box-shadow: 0 -10px 24px rgba(255, 122, 0, .18);
    }
    .seat-grid-wrap {
        overflow-x: auto;
        padding-bottom: 8px;
    }
    .seat-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-bottom: 6px;
        min-width: 480px;
    }
    .seat-row-label {
        width: 24px;
        text-align: center;
        font-size: .78rem;
        font-weight: 700;
        color: #9a9a9a;
    }
    .seat-aisle {
        width: 18px;
    }
    .seat-btn {
        width: 36px;
        height: 32px;
        border-radius: 6px 6px 3px 3px;
        border: 1px solid #383838;
        background: #1c1c1c;
        color: #dcdcdc;
        font-size: .72rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .15s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }
    .seat-btn:hover:not(:disabled) {
        border-color: var(--cx-orange);
        color: var(--cx-orange);
    }
    .seat-btn.selected {
        background: var(--cx-orange);
        border-color: var(--cx-orange);
        color: #111;
        font-weight: 700;
    }
    .seat-btn:disabled,
    .seat-btn.booked {
        background: #4b1d1d;
        border-color: #7f2929;
        color: #e29595;
        cursor: not-allowed;
        opacity: .85;
    }
    .legend-box {
        width: 18px;
        height: 18px;
        border-radius: 4px;
        display: inline-block;
        vertical-align: middle;
        margin-right: 6px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="page-title mb-1">Checkout &amp; Pemilihan Kursi</h3>
        <p class="text-secondary mb-0">
            {{ $jadwal->film->judul }} &bull;
            <span class="badge badge-cx">{{ $jadwal->studio->nama }}</span> &bull;
            {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }} {{ substr($jadwal->jam, 0, 5) }} WIB
        </p>
    </div>
    <a href="{{ route('checkout.jadwals', $jadwal->film) }}" class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Ganti Jadwal
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('checkout.store', $jadwal) }}" method="POST" id="checkout-form">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">
                    <div class="cinema-screen">SCREEN</div>

                    <div class="d-flex justify-content-center gap-4 mb-4 small text-secondary flex-wrap">
                        <span><span class="legend-box" style="background:#1c1c1c;border:1px solid #383838;"></span>Tersedia</span>
                        <span><span class="legend-box" style="background:var(--cx-orange);"></span>Dipilih</span>
                        <span><span class="legend-box" style="background:#4b1d1d;border:1px solid #7f2929;"></span>Terjual / Dibooking</span>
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
                                        $isOld = in_array($kode, old('kursi', []), true);
                                    @endphp
                                    <button type="button"
                                            class="seat-btn {{ $isBooked ? 'booked' : ($isOld ? 'selected' : '') }}"
                                            data-seat="{{ $kode }}"
                                            {{ $isBooked ? 'disabled' : '' }}
                                            title="Kursi {{ $kode }} {{ $isBooked ? '(Sudah Terjual)' : '(Tersedia)' }}">
                                        {{ $kode }}
                                    </button>
                                @endforeach
                                <span class="seat-row-label">{{ $huruf }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 85px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-receipt me-2 text-orange"></i>Ringkasan Pembayaran</h5>

                    <div class="mb-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary">Film</span>
                            <span class="fw-semibold text-end">{{ $jadwal->film->judul }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary">Studio</span>
                            <span>{{ $jadwal->studio->nama }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary">Harga / Kursi</span>
                            <span>Rp {{ number_format($jadwal->harga, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label small text-secondary mb-1">Kursi Dipilih (<span id="seat-count">0</span>)</label>
                        <div id="selected-seats-display" class="fw-semibold text-orange">Belum ada kursi dipilih</div>
                        <div id="selected-seats-inputs"></div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded" style="background:#0f0f0f;border:1px solid #2a2a2a;">
                        <span class="text-secondary">Total Bayar</span>
                        <span class="fs-5 fw-bold text-orange" id="total-price">Rp 0</span>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Metode Pembayaran</label>
                        <div class="form-check p-3 rounded mb-2" style="background:#0f0f0f;border:1px solid #2a2a2a;">
                            <input class="form-check-input ms-0 me-2" type="radio" name="metode_pembayaran" id="pay-cash" value="cash"
                                   @checked(old('metode_pembayaran', 'cashless') === 'cash')>
                            <label class="form-check-label fw-semibold" for="pay-cash">
                                <i class="bi bi-cash-stack text-success me-1"></i> Cash (Tunai di Loket)
                            </label>
                        </div>
                        <div class="form-check p-3 rounded" style="background:#0f0f0f;border:1px solid #2a2a2a;">
                            <input class="form-check-input ms-0 me-2" type="radio" name="metode_pembayaran" id="pay-cashless" value="cashless"
                                   @checked(old('metode_pembayaran', 'cashless') === 'cashless')>
                            <label class="form-check-label fw-semibold" for="pay-cashless">
                                <i class="bi bi-qr-code-scan text-orange me-1"></i> Cashless (QRIS / Transfer / E-Wallet)
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2" id="submit-btn" disabled>
                        <i class="bi bi-check-circle me-1"></i>Bayar &amp; Terbitkan Tiket
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const hargaPerKursi = {{ (int) $jadwal->harga }};
    const seatButtons = document.querySelectorAll('.seat-btn:not(:disabled)');
    const selectedSeats = new Set(@json(old('kursi', [])));
    const countEl = document.getElementById('seat-count');
    const displayEl = document.getElementById('selected-seats-display');
    const inputsEl = document.getElementById('selected-seats-inputs');
    const totalEl = document.getElementById('total-price');
    const submitBtn = document.getElementById('submit-btn');

    function renderSummary() {
        const list = Array.from(selectedSeats);
        countEl.textContent = list.length;
        displayEl.textContent = list.length ? list.join(', ') : 'Belum ada kursi dipilih';
        totalEl.textContent = 'Rp ' + (list.length * hargaPerKursi).toLocaleString('id-ID');
        submitBtn.disabled = list.length === 0;

        inputsEl.innerHTML = '';
        list.forEach(seat => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'kursi[]';
            input.value = seat;
            inputsEl.appendChild(input);
        });
    }

    seatButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const seat = btn.dataset.seat;
            if (selectedSeats.has(seat)) {
                selectedSeats.delete(seat);
                btn.classList.remove('selected');
            } else {
                if (selectedSeats.size >= 20) {
                    alert('Maksimal 20 kursi dalam satu kali pemesanan.');
                    return;
                }
                selectedSeats.add(seat);
                btn.classList.add('selected');
            }
            renderSummary();
        });
    });

    renderSummary();
});
</script>
@endsection
