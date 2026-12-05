<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $films = Film::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($sub) use ($request) {
                    $sub->where('judul', 'like', '%' . $request->q . '%')
                        ->orWhere('genre', 'like', '%' . $request->q . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('films.index', compact('films'));
    }

    public function create()
    {
        return view('films.create');
    }

    public function store(Request $request)
    {
        Film::create($this->validated($request));
        return redirect()->route('films.index')->with('success', 'Film berhasil ditambahkan.');
    }

    public function edit(Film $film)
    {
        return view('films.edit', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        $film->update($this->validated($request));
        return redirect()->route('films.index')->with('success', 'Film berhasil diubah.');
    }

    public function destroy(Film $film)
    {
        $film->delete();
        return redirect()->route('films.index')->with('success', 'Film berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'judul'    => 'required|string|max:255',
            'genre'    => 'required|string|max:100',
            'durasi'   => 'required|integer|min:1|max:600',
            'sinopsis' => 'nullable|string',
            'poster'   => 'nullable|string|max:500',
        ]);
    }
}