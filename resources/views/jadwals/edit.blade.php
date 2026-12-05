@extends('layouts.cinematix')

@section('content')
<h3 class="mb-3">Ubah Jadwal</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('jadwals.update', $jadwal) }}" method="POST">
        @csrf
        @method('PUT')
        @include('jadwals._form')
    </form>
</div></div>
@endsection
