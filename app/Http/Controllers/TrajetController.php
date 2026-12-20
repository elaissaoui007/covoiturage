<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use Illuminate\Http\Request;

class TrajetController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'depart' => ['required', 'string', 'max:255'],
            'arrivee' => ['required', 'string', 'max:255'],
            'conducteur' => ['required', 'string', 'max:255'],
            'depart_le' => ['required', 'date'],
            'prix' => ['required', 'numeric', 'min:0'],
            'places' => ['required', 'integer', 'min:1'],
        ]);

        Trajet::create($validated);

        return to_route('trajets.index');
    }

    public function index()
    {
        $trajets = Trajet::latest()->get();

        return view('trajets.index', compact('trajets'));
    }

    public function create()
    {
        return view('trajets.create');
    }

    public function show(string $trajet)
    {
        $trajet = Trajet::findOrFail($trajet);
        $reservations = $trajet->reservations()->latest()->get();
        $placesRestantes = $trajet->placesRestantes();

        return view('trajets.show', compact('trajet', 'reservations', 'placesRestantes'));
    }
}
