@extends('layouts.app')

@section('title', 'Adatbázis - Vetítések')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h3 class="mb-0">Előadások, filmek és mozik adatai</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Dátum</th>
                        <th>Film címe</th>
                        <th>Bemutatás éve</th>
                        <th>Hossz (perc)</th>
                        <th>Mozi neve</th>
                        <th>Város</th>
                        <th>Férőhely</th>
                        <th>Nézőszám</th>
                        <th>Bevétel (Ft)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($eloadasok as $eloadas)
                        <tr>
                            <td>{{ $eloadas->datum }}</td>
                            <td><strong>{{ $eloadas->film->cim ?? '-' }}</strong></td>
                            <td>{{ $eloadas->film->ev ?? '-' }}</td>
                            <td>{{ $eloadas->film->hossz ?? '-' }} perc</td>
                            <td>{{ $eloadas->mozi->nev ?? '-' }}</td>
                            <td>{{ $eloadas->mozi->varos ?? '-' }}</td>
                            <td>{{ $eloadas->mozi->ferohely ?? '-' }} fő</td>
                            <td>{{ $eloadas->nezoszam }} fő</td>
                            <td>{{ number_format($eloadas->bevetel, 0, ',', ' ') }} Ft</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Nincs megjeleníthető adat az adatbázisban.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $eloadasok->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
