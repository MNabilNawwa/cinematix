@extends('layouts.cinematix')

@section('content')
<section class="hero mb-5">
    <span class="badge badge-cx rounded-pill px-3 py-2 mb-3">
        <i class="bi bi-ticket-perforated me-1"></i>Tiket Bioskop Online
    </span>
    <h1 class="display-4 fw-bold">Nonton seru,<br>mulai dari <span class="text-orange">Cinematix</span>.</h1>
    <p class="lead text-secondary mb-4" style="max-width: 560px;">
        Temukan film yang sedang tayang dan nikmati pengalaman menonton terbaikmu.
    </p>
    @guest
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-2">Daftar Sekarang</a>
        <a href="{{ route('login') }}" class="btn btn-outline-orange btn-lg">Masuk</a>
    @else
        @if (auth()->user()->isAdmin())
            <a href="{{ route('films.index') }}" class="btn btn-primary btn-lg">Kelola Film</a>
        @endif
    @endguest
</section>

<div id="film-list"></div>

<form method="GET" action="{{ route('home') }}#film-list" class="row g-2 mb-4">
    <div class="col-md-6">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul film...">
        </div>
    </div>
    <div class="col-md-3">
        <select name="genre" class="form-select">
            <option value="">Semua genre</option>
            @foreach ($genres as $g)
                <option value="{{ $g }}" @selected(request('genre') === $g)>{{ $g }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill">Cari</button>
        @if (request()->filled('q') || request()->filled('genre'))
            <a href="{{ route('home') }}#film-list" class="btn btn-outline-light">Reset</a>
        @endif
    </div>
</form>

<h4 class="page-title mb-4">
    {{ request()->filled('q') || request()->filled('genre') ? 'Hasil Pencarian' : 'Sedang Tayang' }}
</h4>

<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
    @forelse ($films as $film)
        <div class="col">
            <div class="card film-card h-100">
                @if ($film->poster)
                    <img src="{{ $film->poster }}" class="poster" alt="{{ $film->judul }}">
                @else
                    <div class="poster-empty"><i class="bi bi-film"></i></div>
                @endif
                <div class="card-body">
                    <h6 class="card-title fw-bold mb-2">{{ $film->judul }}</h6>
                    <span class="badge badge-cx">{{ $film->genre }}</span>
                    <span class="text-secondary small ms-1"><i class="bi bi-clock me-1"></i>{{ $film->durasi }} mnt</span>
                    <p class="small text-secondary mt-2 mb-0">{{ \Illuminate\Support\Str::limit($film->sinopsis, 70) }}</p>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p class="text-secondary">
                {{ request()->filled('q') || request()->filled('genre') ? 'Film tidak ditemukan.' : 'Belum ada film.' }}
            </p>
        </div>
    @endforelse
</div>
@endsection