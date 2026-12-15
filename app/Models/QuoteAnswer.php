<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteAnswer extends Model
{
    protected $guarded = [];

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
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
