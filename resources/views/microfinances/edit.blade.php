@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier la Microfinance</h2>

    <form action="{{ route('microfinances.update', $microfinance->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" value="{{ $microfinance->nom }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="adresse" class="form-label">Adresse</label>
            <input type="text" name="adresse" id="adresse" value="{{ $microfinance->adresse }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="contact" class="form-label">Contact</label>
            <input type="text" name="contact" id="contact" value="{{ $microfinance->contact }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('microfinances.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
