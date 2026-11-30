@extends('layouts.cinematix')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Film</h3>
    <a href="{{ route('films.create') }}" class="btn btn-primary">+ Tambah Film</a>
</div>

<div class="card shadow-sm">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-dark">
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
                            <img src="{{ $film->poster }}" alt="{{ $film->judul }}" height="60">
                        @endif
                    </td>
                    <td>{{ $film->judul }}</td>
                    <td>{{ $film->genre }}</td>
                    <td>{{ $film->durasi }} menit</td>
                    <td class="text-end">
                        <a href="{{ route('films.edit', $film) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('films.destroy', $film) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus film ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada film.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $films->links('pagination::bootstrap-5') }}</div>
@endsection