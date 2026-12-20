<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create(string $trajet)
    {
        $trajet = Trajet::findOrFail($trajet);

        return view('reservations.create', compact('trajet'));
    }

    public function store(Request $request, Trajet $trajet)
    {
       
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'telephone' => ['required', 'string', 'max:255'],
        ]);

        $trajet->reservations()->create($validated);

        return to_route('trajets.show', $trajet);
    }
}
