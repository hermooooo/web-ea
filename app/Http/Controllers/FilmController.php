<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index()
    {
        $filmek = Film::orderBy('id', 'desc')->paginate(20);
        return view('filmek.index', compact('filmek'));
    }

    public function create()
    {
        return view('filmek.create');
    }

    public function store(Request $request)
    {
        $adatok = $request->validate([
            'cim' => 'required|string|max:255',
            'ev' => 'required|integer|min:1900|max:2030',
            'hossz' => 'required|integer|min:1|max:500',
        ], [
            'cim.required' => 'A film címét kötelező megadni.',
            'ev.required' => 'A bemutatás évét kötelező megadni.',
            'hossz.required' => 'A film hosszát kötelező megadni.',
        ]);

        $kovetkezoId = (Film::max('id') ?? 0) + 1;
        $adatok['id'] = $kovetkezoId;

        Film::create($adatok);

        return redirect()->route('filmek.index')->with('siker', 'Új film sikeresen hozzáadva.');
    }

    public function edit($id)
    {
        $film = Film::findOrFail($id);
        return view('filmek.edit', compact('film'));
    }

    public function update(Request $request, $id)
    {
        $film = Film::findOrFail($id);

        $adatok = $request->validate([
            'cim' => 'required|string|max:255',
            'ev' => 'required|integer|min:1900|max:2030',
            'hossz' => 'required|integer|min:1|max:500',
        ]);

        $film->update($adatok);

        return redirect()->route('filmek.index')->with('siker', 'A film adatai módosítva lettek.');
    }

    public function destroy($id)
    {
        $film = Film::findOrFail($id);
        $film->delete();

        return redirect()->route('filmek.index')->with('siker', 'A film törölve lett.');
    }
}
