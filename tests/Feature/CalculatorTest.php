<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\ConditionOption;
use App\Models\ConditionQuestion;
use App\Models\MobileModel;
use App\Models\ModelVariant;
use App\Models\PricingRule;
use App\Models\PricingRuleVersion;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_calculator_flow_creates_quote(): void
    {
        $variant = $this->createCalculatorData();

        $this->post('/sell/calculator/variant/'.$variant->id)
            ->assertRedirect('/sell/calculator/page?pageId=0');

        foreach (range(0, 3) as $step) {
            $question = ConditionQuestion::where('step_number', $step + 1)->firstOrFail();
            $option = $question->options()->firstOrFail();

            $response = $this->post('/sell/calculator/page/'.$step, [
                'answers' => [$question->id => $option->id],
            ]);

            if ($step < 3) {
                $response->assertRedirect('/sell/calculator/page?pageId='.($step + 1));
            } else {
                $response->assertRedirect('/sell/calculator/calculate');
            }
        }

        $response = $this->get('/sell/calculator/calculate');
        $quote = Quote::firstOrFail();

        $response->assertRedirect('/sell/quote/details/'.$quote->uuid);
        $this->assertDatabaseCount('quote_answers', 4);
        $this->assertSame('24280.00', $quote->final_price);
    }

    public function test_calculator_preserves_answers_when_back_navigating(): void
    {
        $variant = $this->createCalculatorData();
        $this->post('/sell/calculator/variant/'.$variant->id);

        $question = ConditionQuestion::where('step_number', 1)->firstOrFail();
        $option = $question->options()->firstOrFail();

        $this->post('/sell/calculator/page/0', [
            'answers' => [$question->id => $option->id],
        ]);

        $this->get('/sell/calculator/page?pageId=0')
            ->assertOk()
            ->assertSee('checked', false);
    }

    public function test_invalid_answer_is_rejected(): void
    {
        $variant = $this->createCalculatorData();
        $this->post('/sell/calculator/variant/'.$variant->id);

        $this->post('/sell/calculator/page/0', [
            'answers' => [999999 => 999999],
        ])->assertSessionHasErrors('answers.999999');
    }

    public function test_quote_result_and_expired_state(): void
    {
        $variant = $this->createCalculatorData();
        $quote = Quote::create([
            'uuid' => (string) Str::uuid(),
            'quote_number' => 'Q-TEST-001',
            'model_variant_id' => $variant->id,
            'pricing_rule_version_id' => PricingRuleVersion::firstOrFail()->id,
            'base_price' => 24400,
            'condition_deduction' => 0,
            'accessory_bonus' => 0,
            'processing_fee' => 100,
            'imei_validation_fee' => 20,
            'offer_discount' => 0,
            'final_price' => 23281,
            'status' => 'active',
            'expires_at' => now()->addDay(),
        ]);

        $this->get('/sell/quote/details/'.$quote->uuid)
            ->assertOk()
            ->assertSee('23,281');

        $quote->update(['expires_at' => now()->subMinute()]);

        $this->get('/sell/quote/details/'.$quote->uuid)
            ->assertOk()
            ->assertSee('no longer valid');
    }

    private function createCalculatorData(): ModelVariant
    {
        $admin = User::create([
            'uuid' => (string) Str::uuid(),
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'mobile' => '9000000001',
            'password' => 'password',
            'is_admin' => true,
            'status' => 'active',
        ]);

        $brand = Brand::create([
            'uuid' => (string) Str::uuid(),
            'name' => 'Apple',
            'slug' => 'apple',
            'is_active' => true,
            'is_popular' => true,
        ]);

        $model = MobileModel::create([
            'uuid' => (string) Str::uuid(),
            'brand_id' => $brand->id,
            'name' => 'iPhone 13',
            'slug' => 'iphone-13',
            'is_active' => true,
        ]);

        $variant = ModelVariant::create([
            'uuid' => (string) Str::uuid(),
            'model_id' => $model->id,
            'name' => '4 GB / 128 GB',
            'ram_gb' => '4 GB',
            'storage_gb' => '128 GB',
            'base_price' => 24400,
            'maximum_price' => 24400,
            'is_active' => true,
        ]);

        $version = PricingRuleVersion::create([
            'uuid' => (string) Str::uuid(),
            'version_number' => 1,
            'name' => 'Test Rules',
            'status' => 'published',
            'effective_from' => now(),
            'created_by' => $admin->id,
            'published_by' => $admin->id,
            'published_at' => now(),
        ]);

        foreach (range(1, 4) as $step) {
            $question = ConditionQuestion::create([
                'code' => 'test_question_'.$step,
                'step_number' => $step,
                'title' => 'Test question '.$step,
                'question_type' => 'single',
                'is_required' => true,
                'is_active' => true,
                'sort_order' => $step,
            ]);

            $yes = ConditionOption::create([
                'question_id' => $question->id,
                'code' => 'yes',
                'label' => 'Yes',
                'is_active' => true,
                'sort_order' => 1,
            ]);

            ConditionOption::create([
                'question_id' => $question->id,
                'code' => 'no',
                'label' => 'No',
                'is_active' => true,
                'sort_order' => 2,
            ]);

            PricingRule::create([
                'pricing_rule_version_id' => $version->id,
                'model_variant_id' => $variant->id,
                'condition_question_id' => $question->id,
                'condition_option_id' => $yes->id,
                'rule_type' => 'fixed_price',
                'amount' => 0,
                'priority' => $step,
                'is_active' => true,
            ]);
        }

        return $variant;
    }
}
