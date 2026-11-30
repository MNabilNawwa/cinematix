@extends('layouts.cinematix')

@section('content')
<h3 class="mb-3">Tambah Film</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('films.store') }}" method="POST">
        @csrf
        @include('films._form')
    </form>
</div></div>
@endsection