<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quote extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'condition_deduction' => 'decimal:2',
            'accessory_bonus' => 'decimal:2',
            'processing_fee' => 'decimal:2',
            'imei_validation_fee' => 'decimal:2',
            'offer_discount' => 'decimal:2',
            'final_price' => 'decimal:2',
            'expires_at' => 'datetime',
            'converted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ModelVariant::class, 'model_variant_id');
    }

    public function pricingVersion(): BelongsTo
    {
        return $this->belongsTo(PricingRuleVersion::class, 'pricing_rule_version_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuoteAnswer::class);
    }

    public function priceBreakdowns(): HasMany
    {
        return $this->hasMany(QuotePriceBreakdown::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
