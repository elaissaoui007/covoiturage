@extends('layouts.app')

@section('title', 'Liste des trajets')

@section('content')
    <h1>Liste des trajets</h1>

    @forelse ($trajets as $trajet)
        <ul>
            <li>
                <a href="{{ route('trajets.show', $trajet) }}">
                    {{ $trajet->depart }} → {{ $trajet->arrivee }}
                </a>
                | {{ $trajet->conducteur }}
                | {{ $trajet->depart_le->format('d/m/Y H:i') }}
                | {{ $trajet->prix }} DH
                | {{ $trajet->places }} places
                | {{ $trajet->placesRestantes() }} places restantes
                @if (!$trajet->isCompete())
                    | <a href="{{ route('trajets.reservations.create', $trajet) }}">Réserver</a>
                @endif
            </li>
        </ul>
    @empty
        <p>Aucun trajet disponible.</p>
    @endforelse
@endsection
