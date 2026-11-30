<?php

namespace App\Http\Controllers;

use App\Models\Film;

class HomeController extends Controller
{
    public function index()
    {
        $films = Film::latest()->get();
        return view('home', compact('films'));
    }
}