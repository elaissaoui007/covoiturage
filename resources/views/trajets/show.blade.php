@extends('layouts.app')

@section('title', 'Détail du trajet')

@section('content')
    <h1>{{ $trajet->depart }} → {{ $trajet->arrivee }}</h1>

    <p>Conducteur : {{ $trajet->conducteur }}</p>
    <p>Départ : {{ $trajet->depart_le->format('d/m/Y H:i') }}</p>
    <p>Prix : {{ $trajet->prix }} DH</p>
    <p>Places : {{ $trajet->places }}</p>
    <p>Places restantes : {{ $placesRestantes }}</p>

    <h2>Réservations</h2>

    @forelse ($reservations as $reservation)
        <ul>
            <li>{{ $reservation->nom }} — {{ $reservation->telephone }}</li>
        </ul>
    @empty
        <p>Aucune réservation.</p>
    @endforelse

    <p>
        <a href="{{ route('trajets.reservations.create', $trajet) }}">Réserver une place</a>
    </p>
@endsection
