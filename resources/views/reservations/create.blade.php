@extends('layouts.app')

@section('title', 'Réserver un trajet')

@section('content')
    <h1>Réserver un trajet</h1>

    <p>
        Trajet : {{ $trajet->depart }} → {{ $trajet->arrivee }}
        ({{ $trajet->depart_le->format('d/m/Y H:i') }}, {{ $trajet->prix }} DH)
    </p>

    <form method="POST" action="{{ route('trajets.reservations.store', $trajet) }}">
        @csrf

        <p>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required>
        </p>

        <p>
            <label for="telephone">Téléphone</label>
            <input type="text" id="telephone" name="telephone" required>
        </p>

        <button type="submit">Réserver</button>
    </form>
@endsection
