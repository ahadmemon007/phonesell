<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingRule extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'percentage' => 'decimal:4',
            'minimum_price' => 'decimal:2',
            'maximum_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(PricingRuleVersion::class, 'pricing_rule_version_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ModelVariant::class, 'model_variant_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(ConditionQuestion::class, 'condition_question_id');
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(ConditionOption::class, 'condition_option_id');
    }
}
