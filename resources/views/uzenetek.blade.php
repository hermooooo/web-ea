@extends('layouts.app')

@section('title', 'Beérkezett üzenetek')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h3 class="mb-0">Beérkezett üzenetek (fordított időrendben)</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Küldés ideje</th>
                        <th>Küldő neve</th>
                        <th>E-mail cím</th>
                        <th>Tárgy</th>
                        <th>Üzenet szövege</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($uzenetek as $uzenet)
                        <tr>
                            <td class="text-nowrap">{{ $uzenet->created_at->format('Y. m. d. H:i:s') }}</td>
                            <td>{{ $uzenet->nev }}</td>
                            <td>{{ $uzenet->email }}</td>
                            <td><strong>{{ $uzenet->targy }}</strong></td>
                            <td>{{ $uzenet->uzenet }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Még nem érkezett üzenet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
