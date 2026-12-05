@extends('layouts.cinematix')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title">Daftar Jadwal Tayang</h3>
    <a href="{{ route('jadwals.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Jadwal</a>
</div>

<form method="GET" action="{{ route('jadwals.index') }}" class="mb-3">
    <div class="input-group">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
               placeholder="Cari berdasarkan judul film...">
        <button class="btn btn-primary">Cari</button>
        @if (request('q'))
            <a href="{{ route('jadwals.index') }}" class="btn btn-outline-light">Reset</a>
        @endif
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-cinema table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Film</th>
                    <th>Studio</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Harga</th>
                    <th>Sisa Kursi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jadwals as $jadwal)
                    <tr>
                        <td>{{ $jadwals->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $jadwal->film->judul }}</td>
                        <td><span class="badge badge-cx">{{ $jadwal->studio->nama }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}</td>
                        <td>{{ substr($jadwal->jam, 0, 5) }} WIB</td>
                        <td>Rp {{ number_format($jadwal->harga, 0, ',', '.') }}</td>
                        <td>{{ $jadwal->sisa_kursi }} / {{ $jadwal->studio->kapasitas }}</td>
                        <td class="text-end">
                            <a href="{{ route('jadwals.kursi', $jadwal) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-grid-3x3-gap"></i> Pantau Kursi
                            </a>
                            <a href="{{ route('jadwals.edit', $jadwal) }}" class="btn btn-sm btn-outline-light">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('jadwals.destroy', $jadwal) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-secondary py-5">Belum ada jadwal tayang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $jadwals->links('pagination::bootstrap-5') }}</div>
@endsection
