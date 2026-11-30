@extends('layouts.app')

@section('title', 'Filmek kezelése (CRUD)')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h1 class="mb-3">Filmek</h1>
        <p class="mb-4">
            <a href="{{ route('filmek.create') }}" class="btn btn-success btn-sm">Új filmet hozzáad</a>
        </p>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cím</th>
                        <th>Bemutatás éve</th>
                        <th>Hossz (perc)</th>
                        <th>Műveletek</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($filmek as $film)
                        <tr>
                            <td>{{ $film->id }}</td>
                            <td>{{ $film->cim }}</td>
                            <td>{{ $film->ev }}</td>
                            <td>{{ $film->hossz }}</td>
                            <td>
                                <a href="{{ route('filmek.edit', $film->id) }}" class="me-2">Edit</a>
                                <form action="{{ route('filmek.destroy', $film->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Biztosan törli ezt a filmet?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link p-0 text-danger align-baseline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $filmek->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
