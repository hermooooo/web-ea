<?php

namespace Database\Seeders;

use App\Models\Eloadas;
use App\Models\Film;
use App\Models\Mozi;
use App\Models\User;
use App\Models\Uzenet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Adminisztrátor',
            'email' => 'admin@muveszfilm.hu',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Teszt Látogató',
            'email' => 'latogato@muveszfilm.hu',
            'password' => Hash::make('jelszo123'),
            'role' => 'user',
        ]);

        $filmPath = database_path('data/film.txt');
        $moziPath = database_path('data/mozi.txt');
        $eloadasPath = database_path('data/eloadas.txt');

        if (file_exists($filmPath) && file_exists($moziPath) && file_exists($eloadasPath)) {
            $this->importTxt($filmPath, function ($sor) {
                Film::create([
                    'id' => (int) $sor[0],
                    'cim' => trim($sor[1]),
                    'ev' => (int) $sor[2],
                    'hossz' => (int) $sor[3],
                ]);
            });

            $this->importTxt($moziPath, function ($sor) {
                Mozi::create([
                    'id' => (int) $sor[0],
                    'nev' => trim($sor[1]),
                    'varos' => trim($sor[2]),
                    'ferohely' => (int) $sor[3],
                ]);
            });

            $this->importTxt($eloadasPath, function ($sor) {
                $datum = str_replace('.', '-', trim($sor[2], " \t\n\r\0\x0B."));
                Eloadas::create([
                    'filmid' => (int) $sor[0],
                    'moziid' => (int) $sor[1],
                    'datum' => $datum,
                    'nezoszam' => (int) $sor[3],
                    'bevetel' => (int) $sor[4],
                ]);
            });
        } else {
            Film::insert([
                ['id' => 1, 'cim' => 'Csókolj meg, édes!', 'ev' => 1932, 'hossz' => 67],
                ['id' => 2, 'cim' => 'Repülő arany', 'ev' => 1932, 'hossz' => 48],
                ['id' => 3, 'cim' => 'Piri mindent tud', 'ev' => 1932, 'hossz' => 75],
                ['id' => 4, 'cim' => 'Hyppolit, a lakáj', 'ev' => 1931, 'hossz' => 76],
            ]);

            Mozi::insert([
                ['id' => 1, 'nev' => 'Uránia Nemzeti Filmszínház', 'varos' => 'Budapest', 'ferohely' => 420],
                ['id' => 2, 'nev' => 'Apolló Mozi', 'varos' => 'Debrecen', 'ferohely' => 180],
                ['id' => 3, 'nev' => 'Belvárosi Mozi', 'varos' => 'Szeged', 'ferohely' => 260],
            ]);

            Eloadas::insert([
                ['filmid' => 1, 'moziid' => 1, 'datum' => '2024-10-12', 'nezoszam' => 145, 'bevetel' => 217500],
                ['filmid' => 2, 'moziid' => 2, 'datum' => '2024-10-14', 'nezoszam' => 98, 'bevetel' => 127400],
                ['filmid' => 3, 'moziid' => 3, 'datum' => '2024-10-15', 'nezoszam' => 112, 'bevetel' => 156800],
                ['filmid' => 4, 'moziid' => 1, 'datum' => '2024-10-18', 'nezoszam' => 310, 'bevetel' => 465000],
            ]);
        }

        Uzenet::create([
            'nev' => 'Kovács Anna',
            'email' => 'anna@pelda.hu',
            'targy' => 'Jegyfoglalás érdeklődés',
            'uzenet' => 'Érdeklődni szeretnék, hogy a hétvégi vetítésekre lehet-e csoportos kedvezményt igényelni.',
        ]);
    }

    private function importTxt(string $path, callable $callback): void
    {
        $tartalom = file_get_contents($path);
        if (!mb_check_encoding($tartalom, 'UTF-8')) {
            $tartalom = mb_convert_encoding($tartalom, 'UTF-8', 'ISO-8859-2');
        }

        $sorok = preg_split('/\r\n|\r|\n/', trim($tartalom));
        array_shift($sorok);

        foreach ($sorok as $sor) {
            if (trim($sor) === '') {
                continue;
            }
            $adatok = explode("\t", $sor);
            $callback($adatok);
        }
    }
}
