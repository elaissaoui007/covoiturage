<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Trajet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestRequetesSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Prepare a dataset covering the Eloquent query examples.
     */
    public function run(): void
    {
        Trajet::updateOrCreate(['id' => 1], [
            'depart' => 'Casablanca',
            'arrivee' => 'Rabat',
            'conducteur' => 'Karim',
            'depart_le' => '2026-12-22 08:00:00',
            'prix' => 120,
            'places' => 4,
        ]);

        Trajet::updateOrCreate(['id' => 2], [
            'depart' => 'Rabat',
            'arrivee' => 'Fès',
            'conducteur' => 'Sarah',
            'depart_le' => '2026-12-24 14:00:00',
            'prix' => 90,
            'places' => 3,
        ]);

        Reservation::updateOrCreate(['id' => 1], [
            'trajet_id' => 1,
            'nom' => 'Sara',
            'telephone' => '0612345678',
        ]);

        Reservation::updateOrCreate(['id' => 2], [
            'trajet_id' => 1,
            'nom' => 'Jallal',
            'telephone' => '0623456789',
        ]);
    }
}
