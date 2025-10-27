@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Créer une nouvelle Agence</h2>

    <form action="{{ route('agences.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="microfinance_id" class="form-label">Microfinance</label>
            <select name="microfinance_id" id="microfinance_id" class="form-select" required>
                <option value="">-- Sélectionnez une microfinance --</option>
                @foreach($microfinances as $microfinance)
                    <option value="{{ $microfinance->id }}">{{ $microfinance->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="nom" class="form-label">Nom de l'agence</label>
            <input type="text" name="nom" id="nom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="code" class="form-label">Code agence</label>
            <input type="text" name="code" id="code" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="adresse" class="form-label">Adresse</label>
            <input type="text" name="adresse" id="adresse" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="contact" class="form-label">Contact</label>
            <input type="text" name="contact" id="contact" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
