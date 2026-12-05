<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
           value="{{ old('judul', $film->judul ?? '') }}">
    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Genre</label>
    <input type="text" name="genre" class="form-control @error('genre') is-invalid @enderror"
           value="{{ old('genre', $film->genre ?? '') }}">
    @error('genre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Durasi (menit)</label>
    <input type="number" name="durasi" class="form-control @error('durasi') is-invalid @enderror"
           value="{{ old('durasi', $film->durasi ?? '') }}">
    @error('durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Sinopsis</label>
    <textarea name="sinopsis" rows="4" class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis', $film->sinopsis ?? '') }}</textarea>
    @error('sinopsis') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">URL Poster (opsional)</label>
    <input type="text" name="poster" class="form-control @error('poster') is-invalid @enderror"
           value="{{ old('poster', $film->poster ?? '') }}">
    @error('poster') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('films.index') }}" class="btn btn-secondary">Batal</a>