<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Merchandise;

class WelcomeController extends Controller
{
    public function index()
    {
        // Ambil 4 foto terbaru untuk ditampilkan di landing
        $galleries = Gallery::latest()->take(4)->get();

        // Ambil 4 merchandise terbaru untuk landing
        $merchandises = Merchandise::latest()->take(4)->get();

        return view('welcome', compact('galleries', 'merchandises'));
    }
}
