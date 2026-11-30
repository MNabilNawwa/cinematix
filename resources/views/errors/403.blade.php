@extends('layouts.cinematix')

@section('content')
<div class="text-center py-5">
    <h1 class="display-1 fw-bold text-orange">403</h1>
    <p class="lead mb-4">Kamu tidak punya akses ke halaman ini.</p>
    <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection