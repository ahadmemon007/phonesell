<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminProfile extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'two_factor_enabled' => 'boolean',
            'force_password_change' => 'boolean',
            'last_password_change_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
