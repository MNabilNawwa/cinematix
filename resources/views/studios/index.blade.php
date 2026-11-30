@extends('layouts.cinematix')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Daftar Studio</h3>
    <a href="{{ route('studios.create') }}" class="btn btn-primary">+ Tambah Studio</a>
</div>

<div class="card shadow-sm">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Kapasitas</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($studios as $studio)
                <tr>
                    <td>{{ $studios->firstItem() + $loop->index }}</td>
                    <td>{{ $studio->nama }}</td>
                    <td>{{ $studio->kapasitas }} kursi</td>
                    <td class="text-end">
                        <a href="{{ route('studios.edit', $studio) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('studios.destroy', $studio) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus studio ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada studio.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $studios->links('pagination::bootstrap-5') }}</div>
@endsection