<?php

namespace App\Http\Controllers;

use App\Models\Uzenet;
use Illuminate\Http\Request;

class KapcsolatController extends Controller
{
    public function index()
    {
        return view('kapcsolat');
    }

    public function store(Request $request)
    {
        $validalt = $request->validate([
            'nev' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:150',
            'targy' => 'required|string|min:3|max:200',
            'uzenet' => 'required|string|min:10|max:2000',
        ], [
            'nev.required' => 'A név megadása kötelező.',
            'nev.min' => 'A név legalább 3 karakter legyen.',
            'email.required' => 'Az e-mail cím megadása kötelező.',
            'email.email' => 'Érvényes e-mail címet adjon meg.',
            'targy.required' => 'A tárgy megadása kötelező.',
            'uzenet.required' => 'Az üzenet szövegét kötelező kitölteni.',
            'uzenet.min' => 'Az üzenet legalább 10 karakter hosszú legyen.',
        ]);

        Uzenet::create($validalt);

        return redirect()->route('kapcsolat')->with('siker', 'Üzenetét sikeresen elküldtük!');
    }
}
