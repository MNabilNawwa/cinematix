@extends('layouts.cinematix')

@section('content')
<h3 class="mb-3">Tambah Studio</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('studios.store') }}" method="POST">
        @csrf
        @include('studios._form')
    </form>
</div></div>
@endsection