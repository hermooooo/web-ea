<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DiagramController extends Controller
{
    public function index()
    {
        $statisztika = DB::table('eloadas')
            ->join('mozi', 'eloadas.moziid', '=', 'mozi.id')
            ->select(
                'mozi.varos',
                DB::raw('SUM(eloadas.nezoszam) as ossz_nezoszam'),
                DB::raw('SUM(eloadas.bevetel) as ossz_bevetel')
            )
            ->groupBy('mozi.varos')
            ->orderByDesc('ossz_nezoszam')
            ->limit(10)
            ->get();

        $varosok = $statisztika->pluck('varos');
        $nezoszamok = $statisztika->pluck('ossz_nezoszam');
        $bevetelek = $statisztika->pluck('ossz_bevetel');

        return view('diagram', compact('varosok', 'nezoszamok', 'bevetelek'));
    }
}
