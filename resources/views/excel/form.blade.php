@extends('layouts.app')

@section('title', 'Excel Converter')

@section('content')

    <div class="container mt-5">
        <h2>Konwerter komórek Excela</h2>

        <form action="{{ route('excel.convert') }}" method="POST" class="mt-3">
            @csrf

            <div class="mb-3">
                <label for="cell" class="form-label">Wpisz komórkę (np. A1, B200, AA10)</label>
                <input type="text" name="cell" id="cell" class="form-control @error('cell') is-invalid @enderror"
                    value="{{ old('cell', session('input')) }}">

                @error('cell')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">Konwertuj</button>
        </form>

        @if(session('output'))
            <div class="alert alert-success mt-3">
                <strong>Wynik:</strong> {{ session('output') }}
            </div>
        @endif
    </div>
    

@endsection
