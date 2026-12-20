<?php

use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TrajetController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});



Route::resources([
    'trajets' => TrajetController::class,
], [
    'only' => ['create', 'store', 'index', 'show'],
]);


Route::controller(ReservationController::class)->group(function () {
    Route::get('/trajets/{trajet}/reserver', 'create')->name('trajets.reservations.create')->whereNumber('trajet');

    Route::post('/trajets/{trajet}/reserver', 'store')->name('trajets.reservations.store')->whereNumber('trajet');
});
