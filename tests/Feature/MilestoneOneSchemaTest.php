<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\ConditionQuestion;
use App\Models\MobileModel;
use App\Models\Order;
use App\Models\PickupAgent;
use App\Models\PricingRuleVersion;
use App\Models\Quote;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\MilestoneOneSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MilestoneOneSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_milestone_one_seeder_creates_complete_domain_data(): void
    {
        $this->seed(MilestoneOneSeeder::class);

        $customer = User::where('mobile', '9876543210')->firstOrFail();
        $admin = User::where('mobile', '9000000001')->firstOrFail();

        $this->assertNotNull($customer->customerProfile);
        $this->assertNotNull($customer->addresses()->first());
        $this->assertTrue($admin->is_admin);
        $this->assertTrue($admin->hasPermission('catalog.manage'));
    }

    public function test_catalog_and_pricing_relationships_are_connected(): void
    {
        $this->seed(MilestoneOneSeeder::class);

        $brand = Brand::where('slug', 'apple')->firstOrFail();
        $model = MobileModel::where('slug', 'iphone-13')->firstOrFail();
        $variant = $model->variants()->firstOrFail();
        $question = ConditionQuestion::where('code', 'calls_working')->firstOrFail();
        $pricingVersion = PricingRuleVersion::where('version_number', 1)->firstOrFail();

        $this->assertTrue($brand->is($model->brand));
        $this->assertTrue($model->is($variant->mobileModel));
        $this->assertCount(2, $question->options);
        $this->assertCount(4, $pricingVersion->rules);
    }

    public function test_quote_order_pickup_and_payment_relationships_are_connected(): void
    {
        $this->seed(MilestoneOneSeeder::class);

        $quote = Quote::where('quote_number', 'Q-LOCAL-001')->firstOrFail();
        $order = Order::where('service_number', 'MPMXA23229995')->firstOrFail();
        $agent = PickupAgent::where('employee_code', 'AGENT-001')->firstOrFail();

        $this->assertTrue($quote->is($order->quote));
        $this->assertCount(1, $quote->answers);
        $this->assertCount(1, $quote->priceBreakdowns);
        $this->assertCount(1, $order->statusHistory);
        $this->assertCount(1, $order->items);
        $this->assertCount(1, $order->payments);
        $this->assertCount(1, $agent->assignments);
    }

    public function test_roles_and_permissions_are_connected(): void
    {
        $this->seed(MilestoneOneSeeder::class);

        $role = Role::where('name', 'super_admin')->firstOrFail();

        $this->assertCount(1, $role->permissions);
        $this->assertCount(1, $role->users);
    }
}
