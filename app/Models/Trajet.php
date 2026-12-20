<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['depart', 'arrivee', 'conducteur', 'depart_le', 'prix', 'places'])]
class Trajet extends Model
{
    /** @use HasFactory<\Database\Factories\TrajetFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'depart_le' => 'datetime',
            'prix' => 'decimal:2',
        ];
    }

    /**
     * Get the reservations for the trajet.
     *
     * @return HasMany<Reservation, $this>
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Get the number of seats still available for the trajet.
     */
    public function placesRestantes(): int
    {
        return max(0, $this->places - $this->reservations()->count());
    }

    /**
     * Determine whether the trajet is full.
     */
    public function isCompete(): bool
    {
        return $this->placesRestantes() === 0;
    }
}
