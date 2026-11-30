<?php

namespace App\Http\Controllers;

use App\Models\Eloadas;
use App\Models\Film;
use App\Models\Mozi;

class FooldalController extends Controller
{
    public function index()
    {
        $filmekSzama = Film::count();
        $mozikSzama = Mozi::count();
        $eloadasokSzama = Eloadas::count();

        return view('fooldal', compact('filmekSzama', 'mozikSzama', 'eloadasokSzama'));
    }
}
