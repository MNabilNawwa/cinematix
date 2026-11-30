<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudioController extends Controller
{
    public function index()
    {
        $studios = Studio::latest()->paginate(10);
        return view('studios.index', compact('studios'));
    }

    public function create()
    {
        return view('studios.create');
    }

    public function store(Request $request)
    {
        Studio::create($this->validated($request));
        return redirect()->route('studios.index')->with('success', 'Studio berhasil ditambahkan.');
    }

    public function edit(Studio $studio)
    {
        return view('studios.edit', compact('studio'));
    }

    public function update(Request $request, Studio $studio)
    {
        $studio->update($this->validated($request, $studio));
        return redirect()->route('studios.index')->with('success', 'Studio berhasil diubah.');
    }

    public function destroy(Studio $studio)
    {
        $studio->delete();
        return redirect()->route('studios.index')->with('success', 'Studio berhasil dihapus.');
    }

    private function validated(Request $request, ?Studio $studio = null): array
    {
        return $request->validate([
            'nama' => [
                'required', 'string', 'max:100',
                Rule::unique('studios', 'nama')->ignore($studio?->id),
            ],
            'kapasitas' => 'required|integer|min:1|max:500',
        ]);
    }
}