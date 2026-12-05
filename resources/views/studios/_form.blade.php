<div class="mb-3">
    <label class="form-label">Nama Studio</label>
    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $studio->nama ?? '') }}">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kapasitas (kursi)</label>
    <input type="number" name="kapasitas" class="form-control @error('kapasitas') is-invalid @enderror"
           value="{{ old('kapasitas', $studio->kapasitas ?? '') }}">
    @error('kapasitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('studios.index') }}" class="btn btn-secondary">Batal</a>