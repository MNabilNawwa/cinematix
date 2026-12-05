@extends('layouts.cinematix')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title">Daftar Studio</h3>
    <a href="{{ route('studios.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Studio</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-cinema table-hover align-middle">
            <thead>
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
                        <td class="fw-semibold">{{ $studio->nama }}</td>
                        <td><span class="badge badge-cx"><i class="bi bi-people me-1"></i>{{ $studio->kapasitas }} kursi</span></td>
                        <td class="text-end">
                            <a href="{{ route('studios.edit', $studio) }}" class="btn btn-sm btn-outline-light">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('studios.destroy', $studio) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus studio ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada studio.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $studios->links('pagination::bootstrap-5') }}</div>
@endsection