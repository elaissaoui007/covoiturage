<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/trajets', function () {
    return 'Liste des trajets';
})->name('trajets.index');

Route::get('/trajets/nouveau', function () {
    return 'Formulaire de création d’un nouveau trajet';
})->name('trajets.create');

Route::get('/trajets/{trajet}', function ($trajet) {
    return "Détail du trajet {$trajet} : réservations et places restantes";
})->name('trajets.show')->whereNumber('trajet');



Route::get('/trajets/{trajet}/reserver', function (string $trajet) {
    return "Formulaire de réservation pour le trajet {$trajet}";
})->name('trajets.reservations.create')->whereNumber('trajet');
