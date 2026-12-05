@extends('layouts.cinematix')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title">Daftar Film</h3>
    <a href="{{ route('films.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Film</a>
</div>
    <form method="GET" action="{{ route('films.index') }}" class="mb-3">
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
               placeholder="Cari judul atau genre...">
        <button class="btn btn-primary">Cari</button>
        @if (request('q'))
            <a href="{{ route('films.index') }}" class="btn btn-outline-light">Reset</a>
        @endif
    </div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-cinema table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Poster</th>
                    <th>Judul</th>
                    <th>Genre</th>
                    <th>Durasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($films as $film)
                    <tr>
                        <td>{{ $films->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($film->poster)
                                <img src="{{ $film->poster }}" referrerpolicy="no-referrer" class="thumb" alt="{{ $film->judul }}">
                            @else
                                <div class="thumb-empty"><i class="bi bi-film"></i></div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $film->judul }}</td>
                        <td><span class="badge badge-cx">{{ $film->genre }}</span></td>
                        <td>{{ $film->durasi }} menit</td>
                        <td class="text-end">
                            <a href="{{ route('jadwals.create', ['film_id' => $film->id]) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-broadcast"></i> Rilis Tayang
                            </a>
                            <a href="{{ route('films.edit', $film) }}" class="btn btn-sm btn-outline-light">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('films.destroy', $film) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus film ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-5">Belum ada film.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $films->links('pagination::bootstrap-5') }}</div>
@endsection