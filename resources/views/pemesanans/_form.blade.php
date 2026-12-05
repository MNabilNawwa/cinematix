<div class="mb-3">
    <label class="form-label">Jadwal Tayang</label>
    <select name="jadwal_id" class="form-select @error('jadwal_id') is-invalid @enderror">
        <option value="">-- Pilih Jadwal --</option>
        @foreach ($jadwals as $jadwal)
            <option value="{{ $jadwal->id }}" @selected((string) old('jadwal_id', $pemesanan->jadwal_id ?? '') === (string) $jadwal->id)>
                {{ $jadwal->film->judul }} | {{ $jadwal->studio->nama }} |
                {{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }} {{ substr($jadwal->jam, 0, 5) }} |
                Rp {{ number_format($jadwal->harga, 0, ',', '.') }} (Sisa: {{ $jadwal->sisa_kursi }} kursi)
            </option>
        @endforeach
    </select>
    @error('jadwal_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Jumlah Tiket</label>
    <input type="number" name="jumlah_tiket" class="form-control @error('jumlah_tiket') is-invalid @enderror"
           value="{{ old('jumlah_tiket', $pemesanan->jumlah_tiket ?? 1) }}" min="1" max="20">
    @error('jumlah_tiket') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

@if (isset($pemesanan) || auth()->user()->isAdmin())
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @php $currentStatus = old('status', $pemesanan->status ?? 'pending'); @endphp
            <option value="pending" @selected($currentStatus === 'pending')>Pending</option>
            @if (auth()->user()->isAdmin())
                <option value="dibayar" @selected($currentStatus === 'dibayar')>Dibayar</option>
            @endif
            <option value="dibatalkan" @selected($currentStatus === 'dibatalkan')>Dibatalkan</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
@endif

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('pemesanans.index') }}" class="btn btn-secondary">Batal</a>
