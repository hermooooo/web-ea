<?php

namespace App\Http\Controllers;

use App\Models\Eloadas;

class AdatbazisController extends Controller
{
    public function index()
    {
        $eloadasok = Eloadas::with(['film', 'mozi'])
            ->orderBy('datum', 'desc')
            ->paginate(20);

        return view('adatbazis', compact('eloadasok'));
    }
}
