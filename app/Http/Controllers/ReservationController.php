<?php

namespace App\Http\Controllers;

class ReservationController extends Controller
{
    public function create(string $trajet)
    {
        return "Formulaire de réservation pour le trajet {$trajet}";
    }
}
