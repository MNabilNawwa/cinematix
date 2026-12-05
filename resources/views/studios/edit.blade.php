@extends('layouts.cinematix')

@section('content')
<h3 class="mb-3">Ubah Studio</h3>
<div class="card shadow-sm"><div class="card-body">
    <form action="{{ route('studios.update', $studio) }}" method="POST">
        @csrf
        @method('PUT')
        @include('studios._form')
    </form>
</div></div>
@endsection