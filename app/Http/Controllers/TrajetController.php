<?php

namespace App\Http\Controllers;

class TrajetController extends Controller
{
    public function index()
    {
        return 'Liste des trajets';
    }

    public function create()
    {
        return 'Formulaire de création d’un nouveau trajet';
    }

    public function show(string $trajet)
    {
        return "Détail du trajet {$trajet} : réservations et places restantes";
    }
}
