@extends('layouts.cinematix')

@section('content')
@if ($promoFilms->isNotEmpty())
<div id="promoCarousel" class="carousel slide mb-5" data-bs-ride="carousel" data-bs-interval="4000">
    <div class="carousel-indicators">
        @foreach ($promoFilms as $index => $promo)
            <button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="{{ $index }}"
                    class="{{ $index === 0 ? 'active' : '' }}" aria-label="Slide {{ $index + 1 }}"></button>
        @endforeach
    </div>

    <div class="carousel-inner rounded-4 border" style="border-color: var(--cx-border) !important;">
        @foreach ($promoFilms as $index => $promo)
            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                <section class="hero mb-0 border-0 rounded-0 position-relative overflow-hidden" style="min-height: 360px;">
                    <div class="row align-items-center g-4">
                        <div class="col-md-8">
                            <span class="badge badge-cx rounded-pill px-3 py-2 mb-3">
                                <i class="bi bi-stars me-1"></i>PROMOSI FILM &bull; SEDANG TAYANG
                            </span>
                            <h1 class="display-5 fw-bold mb-2">{{ $promo->judul }}</h1>
                            <div class="mb-3">
                                <span class="badge badge-cx me-2">{{ $promo->genre }}</span>
                                <span class="text-secondary small"><i class="bi bi-clock me-1"></i>{{ $promo->durasi }} menit</span>
                            </div>
                            <p class="lead text-secondary mb-4" style="max-width: 580px;">
                                {{ \Illuminate\Support\Str::limit($promo->sinopsis ?: 'Saksikan penayangan spesial di layar bioskop terbaik Cinematix.', 140) }}
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                @if (! auth()->check() || auth()->user()->isCustomer())
                                    <a href="{{ route('checkout.jadwals', $promo) }}" class="btn btn-primary btn-lg">
                                        <i class="bi bi-ticket-perforated me-1"></i>Pesan Tiket Sekarang
                                    </a>
                                @else
                                    <a href="{{ route('jadwals.create', ['film_id' => $promo->id]) }}" class="btn btn-primary btn-lg">
                                        <i class="bi bi-broadcast me-1"></i>Rilis Jadwal Tayang
                                    </a>
                                @endif
                                @guest
                                    <a href="{{ route('login') }}" class="btn btn-outline-orange btn-lg">Masuk</a>
                                @endguest
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            @if ($promo->poster)
                                <img src="{{ $promo->poster }}" referrerpolicy="no-referrer"
                                     alt="{{ $promo->judul }}"
                                     class="img-fluid rounded-3 shadow-lg"
                                     style="max-height: 290px; object-fit: cover; border: 2px solid var(--cx-orange);">
                            @else
                                <div class="poster-empty rounded-3 mx-auto" style="max-width: 200px; max-height: 280px;">
                                    <i class="bi bi-film"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
            </div>
        @endforeach
    </div>

    @if ($promoFilms->count() > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev" style="width: 48px;">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next" style="width: 48px;">
            <span class="carousel-control-next-icon"></span>
        </button>
    @endif
</div>
@else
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
@endif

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
                    <img src="{{ $film->poster }}" referrerpolicy="no-referrer" class="poster" alt="{{ $film->judul }}">
                @else
                    <div class="poster-empty"><i class="bi bi-film"></i></div>
                @endif
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title fw-bold mb-2">{{ $film->judul }}</h6>
                    <div>
                        <span class="badge badge-cx">{{ $film->genre }}</span>
                        <span class="text-secondary small ms-1"><i class="bi bi-clock me-1"></i>{{ $film->durasi }} mnt</span>
                    </div>
                    <p class="small text-secondary mt-2 mb-3 flex-grow-1">{{ \Illuminate\Support\Str::limit($film->sinopsis, 70) }}</p>
                    @if (! auth()->check() || auth()->user()->isCustomer())
                        <a href="{{ route('checkout.jadwals', $film) }}" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-ticket-perforated me-1"></i>Pesan Tiket
                        </a>
                    @else
                        <a href="{{ route('jadwals.create', ['film_id' => $film->id]) }}" class="btn btn-outline-orange btn-sm w-100">
                            <i class="bi bi-broadcast me-1"></i>Rilis Jadwal Tayang
                        </a>
                    @endif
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