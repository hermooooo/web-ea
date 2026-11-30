@extends('layouts.app')

@section('title', 'Kapcsolat')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h3 class="mb-0">Kapcsolatfelvétel</h3>
            </div>
            <div class="card-body p-4">
                <p class="text-muted mb-4">Kérdése vagy észrevétele van vetítéseinkkel kapcsolatban? Írjon nekünk az alábbi űrlap segítségével.</p>

                <form action="{{ route('kapcsolat.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nev" class="form-label">Az Ön neve</label>
                        <input type="text" name="nev" id="nev" class="form-control @error('nev') is-invalid @enderror" value="{{ old('nev') }}">
                        @error('nev')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail cím</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="targy" class="form-label">Tárgy</label>
                        <input type="text" name="targy" id="targy" class="form-control @error('targy') is-invalid @enderror" value="{{ old('targy') }}">
                        @error('targy')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="uzenet" class="form-label">Üzenet</label>
                        <textarea name="uzenet" id="uzenet" rows="5" class="form-control @error('uzenet') is-invalid @enderror">{{ old('uzenet') }}</textarea>
                        @error('uzenet')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Üzenet küldése</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
