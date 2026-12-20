<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['nom', 'telephone'])]
class Reservation extends Model
    {
    /** @use HasFactory<\Database\Factories\ReservationFactory> */
    use HasFactory;

    /**
     * Get the trajet that owns the reservation.
     *
     * @return BelongsTo<Trajet, $this>
     */
    public function trajet(): BelongsTo
    {
        return $this->belongsTo(Trajet::class);
    }
}
