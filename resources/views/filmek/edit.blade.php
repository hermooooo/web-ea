@extends('layouts.app')

@section('title', 'Film szerkesztése')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0">Film szerkesztése (#{{ $film->id }})</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('filmek.update', $film->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="cim" class="form-label">Film címe</label>
                        <input type="text" name="cim" id="cim" class="form-control @error('cim') is-invalid @enderror" value="{{ old('cim', $film->cim) }}">
                        @error('cim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="ev" class="form-label">Bemutatás éve</label>
                        <input type="number" name="ev" id="ev" class="form-control @error('ev') is-invalid @enderror" value="{{ old('ev', $film->ev) }}">
                        @error('ev') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="hossz" class="form-label">Hossz (perc)</label>
                        <input type="number" name="hossz" id="hossz" class="form-control @error('hossz') is-invalid @enderror" value="{{ old('hossz', $film->hossz) }}">
                        @error('hossz') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Módosítások mentése</button>
                    <a href="{{ route('filmek.index') }}" class="btn btn-secondary">Vissza</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
