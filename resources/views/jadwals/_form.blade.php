<div class="mb-3">
    <label class="form-label">Film</label>
    <select name="film_id" class="form-select @error('film_id') is-invalid @enderror">
        <option value="">-- Pilih Film --</option>
        @foreach ($films as $film)
            <option value="{{ $film->id }}" @selected((string) old('film_id', $jadwal->film_id ?? request('film_id')) === (string) $film->id)>
                {{ $film->judul }} ({{ $film->durasi }} mnt)
            </option>
        @endforeach
    </select>
    @error('film_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Studio</label>
    <select name="studio_id" class="form-select @error('studio_id') is-invalid @enderror">
        <option value="">-- Pilih Studio --</option>
        @foreach ($studios as $studio)
            <option value="{{ $studio->id }}" @selected((string) old('studio_id', $jadwal->studio_id ?? '') === (string) $studio->id)>
                {{ $studio->nama }} (Kapasitas: {{ $studio->kapasitas }})
            </option>
        @endforeach
    </select>
    @error('studio_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Tayang</label>
        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
               value="{{ old('tanggal', $jadwal->tanggal ?? '') }}">
        @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Jam Tayang</label>
        <input type="time" name="jam" class="form-control @error('jam') is-invalid @enderror"
               value="{{ old('jam', isset($jadwal) ? substr($jadwal->jam, 0, 5) : '') }}">
        @error('jam') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Harga Tiket (Rp)</label>
    <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
           value="{{ old('harga', $jadwal->harga ?? '') }}" min="1000" step="500">
    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('jadwals.index') }}" class="btn btn-secondary">Batal</a>
