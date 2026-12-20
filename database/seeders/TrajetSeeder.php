<?php

namespace Database\Seeders;

use App\Models\Trajet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TrajetSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed two example trips between Moroccan cities.
     */
    public function run(): void
    {
        Trajet::firstOrCreate([
            'depart' => 'Casablanca',
            'arrivee' => 'Rabat',
            'depart_le' => '2026-12-22 08:00:00',
            'conducteur' => 'Med',
            'prix' => 120,
            'places' => 4,
        ]);

        Trajet::firstOrCreate([
            'depart' => 'Marrakech',
            'arrivee' => 'Agadir',
            'depart_le' => '2026-12-24 14:00:00',
            'conducteur' => 'Sarah',
            'prix' => 180,
            'places' => 3,
        ]);
    }
}
