@extends('layouts.cinematix')

@section('content')
<h3 class="mb-3">Ubah Film</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('films.update', $film) }}" method="POST">
        @csrf
        @method('PUT')
        @include('films._form')
    </form>
</div></div>
@endsection