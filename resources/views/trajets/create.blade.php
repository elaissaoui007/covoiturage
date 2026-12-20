@extends('layouts.app')

@section('title', 'Nouveau trajet')

@section('content')
    <h1>Nouveau trajet</h1>

    <form method="POST" action="{{ route('trajets.store') }}">
        @csrf

        <p>
            <label for="depart">Départ</label>
            <input type="text" id="depart" name="depart" required>
        </p>

        <p>
            <label for="arrivee">Arrivée</label>
            <input type="text" id="arrivee" name="arrivee" required>
        </p>

        <p>
            <label for="conducteur">Conducteur</label>
            <input type="text" id="conducteur" name="conducteur" required>
        </p>

        <p>
            <label for="depart_le">Date et heure de départ</label>
            <input type="datetime-local" id="depart_le" name="depart_le" required>
        </p>

        <p>
            <label for="prix">Prix</label>
            <input type="number" id="prix" name="prix" step="0.01" min="0" required>
        </p>

        <p>
            <label for="places">Places</label>
            <input type="number" id="places" name="places" min="1" required>
        </p>

        <button type="submit">Créer le trajet</button>
    </form>
@endsection
