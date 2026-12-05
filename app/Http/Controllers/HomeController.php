<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $films = Film::query()
            ->when($request->filled('q'), fn ($query) => $query->where('judul', 'like', '%' . $request->q . '%'))
            ->when($request->filled('genre'), fn ($query) => $query->where('genre', $request->genre))
            ->latest()
            ->get();

        $genres = Film::select('genre')->distinct()->orderBy('genre')->pluck('genre');
        $promoFilms = Film::latest()->get();

        return view('home', compact('films', 'genres', 'promoFilms'));
    }
}