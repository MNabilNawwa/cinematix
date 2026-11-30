@extends('layouts.cinematix')

@section('content')
<div class="p-5 mb-4 bg-dark text-white rounded-3">
    <h1 class="display-5 fw-bold">Cinematix</h1>
    <p class="lead mb-0">Pesan tiket bioskop favoritmu dengan mudah.</p>
</div>

<h4 class="mb-3">Sedang Tayang</h4>

<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
    @forelse ($films as $film)
        <div class="col">
            <div class="card h-100 shadow-sm">
                @if ($film->poster)
                    <img src="{{ $film->poster }}" class="card-img-top" alt="{{ $film->judul }}">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                         style="height: 220px;">Tanpa Poster</div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $film->judul }}</h5>
                    <span class="badge text-bg-dark">{{ $film->genre }}</span>
                    <span class="badge text-bg-secondary">{{ $film->durasi }} menit</span>
                    <p class="card-text mt-2 text-muted">{{ \Illuminate\Support\Str::limit($film->sinopsis, 80) }}</p>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada film.</p>
    @endforelse
</div>
@endsection