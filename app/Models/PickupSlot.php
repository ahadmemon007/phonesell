<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PickupSlot extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'slot_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function pincode(): BelongsTo
    {
        return $this->belongsTo(Pincode::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(PickupSlotReservation::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(PickupAssignment::class);
    }
}
