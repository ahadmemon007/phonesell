<?php

namespace App\Services;

use App\Models\ConditionOption;
use App\Models\ModelVariant;
use App\Models\PricingRuleVersion;
use App\Models\Quote;
use App\Models\QuoteAnswer;
use App\Models\QuotePriceBreakdown;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QuoteCalculator
{
    public function calculate(int $variantId, array $answers): Quote
    {
        return DB::transaction(function () use ($variantId, $answers) {
            $variant = ModelVariant::query()->with('mobileModel.brand')->findOrFail($variantId);
            $version = PricingRuleVersion::query()
                ->where('status', 'published')
                ->orderByDesc('version_number')
                ->firstOrFail();

            $optionIds = array_values($answers);
            $options = ConditionOption::query()
                ->whereIn('id', $optionIds)
                ->where('is_active', true)
                ->get()
                ->keyBy('id');

            if ($options->count() !== count(array_unique($optionIds))) {
                throw new \InvalidArgumentException('One or more selected answers are invalid.');
            }

            $rules = $version->rules()
                ->where('model_variant_id', $variant->id)
                ->where('is_active', true)
                ->orderBy('priority')
                ->get();

            $deduction = 0;
            $bonus = 0;

            foreach ($rules as $rule) {
                if ($rule->condition_option_id && ! in_array($rule->condition_option_id, $optionIds, true)) {
                    continue;
                }

                $amount = (float) $rule->amount;

                if ($rule->rule_type === 'percentage') {
                    $amount = (float) $variant->maximum_price * ((float) $rule->percentage / 100);
                }

                if ($rule->rule_type === 'deduction') {
                    $deduction += $amount;
                } elseif ($rule->rule_type === 'bonus') {
                    $bonus += $amount;
                }
            }

            $basePrice = (float) $variant->maximum_price;
            $processingFee = 100;
            $imeiFee = 20;
            $finalPrice = max(0, $basePrice - $deduction + $bonus - $processingFee - $imeiFee);

            $quote = Quote::create([
                'uuid' => (string) Str::uuid(),
                'quote_number' => 'Q-'.strtoupper(Str::random(10)),
                'user_id' => auth()->id(),
                'model_variant_id' => $variant->id,
                'pricing_rule_version_id' => $version->id,
                'base_price' => $basePrice,
                'condition_deduction' => $deduction,
                'accessory_bonus' => $bonus,
                'processing_fee' => $processingFee,
                'imei_validation_fee' => $imeiFee,
                'offer_discount' => 0,
                'final_price' => $finalPrice,
                'status' => 'active',
                'expires_at' => now()->addDays(7),
            ]);

            foreach ($answers as $questionId => $optionId) {
                QuoteAnswer::create([
                    'quote_id' => $quote->id,
                    'condition_question_id' => (int) $questionId,
                    'condition_option_id' => (int) $optionId,
                    'answer_value' => (string) $options[(int) $optionId]->code,
                ]);
            }

            QuotePriceBreakdown::create([
                'quote_id' => $quote->id,
                'label' => 'Base Price',
                'rule_code' => 'base_price',
                'amount' => $basePrice,
                'entry_type' => 'add',
            ]);

            if ($deduction > 0) {
                QuotePriceBreakdown::create([
                    'quote_id' => $quote->id,
                    'label' => 'Condition Deduction',
                    'rule_code' => 'condition_deduction',
                    'amount' => $deduction,
                    'entry_type' => 'deduct',
                ]);
            }

            if ($bonus > 0) {
                QuotePriceBreakdown::create([
                    'quote_id' => $quote->id,
                    'label' => 'Accessory Bonus',
                    'rule_code' => 'accessory_bonus',
                    'amount' => $bonus,
                    'entry_type' => 'add',
                ]);
            }

            return $quote;
        });
    }
}
