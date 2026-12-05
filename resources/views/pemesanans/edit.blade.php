@extends('layouts.cinematix')

@section('content')
<h3 class="mb-3">Ubah Pemesanan</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('pemesanans.update', $pemesanan) }}" method="POST">
        @csrf
        @method('PUT')
        @include('pemesanans._form')
    </form>
</div></div>
@endsection
