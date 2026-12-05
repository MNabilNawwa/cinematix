@extends('layouts.cinematix')

@section('content')
<h3 class="mb-3">Pesan Tiket</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('pemesanans.store') }}" method="POST">
        @csrf
        @include('pemesanans._form')
    </form>
</div></div>
@endsection
