<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\AdminProfile;
use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\City;
use App\Models\ConditionOption;
use App\Models\ConditionQuestion;
use App\Models\CustomerProfile;
use App\Models\MobileModel;
use App\Models\ModelVariant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Permission;
use App\Models\PickupAgent;
use App\Models\PickupAssignment;
use App\Models\PickupSlot;
use App\Models\PickupSlotReservation;
use App\Models\Pincode;
use App\Models\PricingRule;
use App\Models\PricingRuleVersion;
use App\Models\Quote;
use App\Models\QuoteAnswer;
use App\Models\QuotePriceBreakdown;
use App\Models\Role;
use App\Models\ServiceArea;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MilestoneOneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['mobile' => '9000000001'],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'Milestone Admin',
                'email' => 'admin@example.test',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'status' => 'active',
                'email_verified_at' => now(),
                'mobile_verified_at' => now(),
            ]
        );

        $customer = User::updateOrCreate(
            ['mobile' => '9876543210'],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'Demo Customer',
                'email' => 'customer@example.test',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'status' => 'active',
                'email_verified_at' => now(),
                'mobile_verified_at' => now(),
            ]
        );

        CustomerProfile::updateOrCreate(
            ['user_id' => $customer->id],
            [
                'first_name' => 'Demo',
                'last_name' => 'Customer',
                'preferred_language' => 'en',
                'marketing_consent' => false,
            ]
        );

        AdminProfile::updateOrCreate(
            ['user_id' => $admin->id],
            [
                'employee_code' => 'ADM-001',
                'department' => 'Operations',
                'two_factor_enabled' => false,
                'force_password_change' => false,
            ]
        );

        $role = Role::updateOrCreate(
            ['name' => 'super_admin'],
            [
                'display_name' => 'Super Admin',
                'description' => 'Full administrative access',
                'is_system' => true,
            ]
        );

        $permission = Permission::updateOrCreate(
            ['name' => 'catalog.manage'],
            [
                'display_name' => 'Manage Catalog',
                'module' => 'catalog',
                'description' => 'Create, update, and deactivate catalog records',
            ]
        );

        $role->permissions()->syncWithoutDetaching([$permission->id]);
        $admin->roles()->syncWithoutDetaching([$role->id]);

        $city = City::updateOrCreate(
            ['name' => 'Ahmedabad', 'state' => 'Gujarat', 'country_code' => 'IN'],
            [
                'is_active' => true,
                'express_pickup_enabled' => true,
            ]
        );

        $pincode = Pincode::updateOrCreate(
            ['pincode' => '380055'],
            [
                'city_id' => $city->id,
                'area_name' => 'Sonal Chowkdi',
                'is_serviceable' => true,
                'pickup_enabled' => true,
                'express_pickup_enabled' => true,
            ]
        );

        ServiceArea::updateOrCreate(
            ['city_id' => $city->id, 'pincode_id' => $pincode->id],
            [
                'is_active' => true,
                'pickup_capacity' => 20,
            ]
        );

        $address = Address::updateOrCreate(
            ['uuid' => '11111111-1111-4111-8111-111111111111'],
            [
                'user_id' => $customer->id,
                'full_name' => 'Demo Customer',
                'mobile' => '9876543210',
                'address_line_1' => '403, Aamena Katun Hospital',
                'address_line_2' => 'Sonal Chowkdi',
                'landmark' => 'Near Main Road',
                'pincode' => '380055',
                'city' => 'Ahmedabad',
                'state' => 'Gujarat',
                'address_type' => 'other',
                'is_default' => true,
            ]
        );

        $brand = Brand::updateOrCreate(
            ['slug' => 'apple'],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'Apple',
                'is_active' => true,
                'is_popular' => true,
                'sort_order' => 1,
            ]
        );

        $model = MobileModel::updateOrCreate(
            ['brand_id' => $brand->id, 'slug' => 'iphone-13'],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'Apple iPhone 13',
                'is_active' => true,
                'is_top_selling' => true,
                'sort_order' => 1,
            ]
        );

        $variant = ModelVariant::updateOrCreate(
            ['model_id' => $model->id, 'name' => '4 GB / 128 GB'],
            [
                'uuid' => (string) Str::uuid(),
                'ram_gb' => '4 GB',
                'storage_gb' => '128 GB',
                'base_price' => 24400,
                'maximum_price' => 24400,
                'is_active' => true,
            ]
        );

        $question = ConditionQuestion::updateOrCreate(
            ['code' => 'calls_working'],
            [
                'step_number' => 1,
                'title' => 'Are you able to make and receive calls?',
                'description' => 'Check cellular network connectivity.',
                'question_type' => 'single',
                'is_required' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $yes = ConditionOption::updateOrCreate(
            ['question_id' => $question->id, 'code' => 'yes'],
            [
                'label' => 'Yes',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        ConditionOption::updateOrCreate(
            ['question_id' => $question->id, 'code' => 'no'],
            [
                'label' => 'No',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        $calculatorQuestions = [[$question, $yes]];

        $stepDefinitions = [
            2 => ['screen_body_defects', 'Select screen/body defects that are applicable'],
            3 => ['functional_physical_problems', 'Select functional or physical problems'],
            4 => ['accessories', 'Do you have the original box with the same IMEI?'],
        ];

        foreach ($stepDefinitions as $step => [$code, $title]) {
            $stepQuestion = ConditionQuestion::updateOrCreate(
                ['code' => $code],
                [
                    'step_number' => $step,
                    'title' => $title,
                    'question_type' => 'single',
                    'is_required' => true,
                    'is_active' => true,
                    'sort_order' => $step,
                ]
            );

            $stepYes = ConditionOption::updateOrCreate(
                ['question_id' => $stepQuestion->id, 'code' => 'yes'],
                [
                    'label' => 'Yes',
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );

            ConditionOption::updateOrCreate(
                ['question_id' => $stepQuestion->id, 'code' => 'no'],
                [
                    'label' => 'No',
                    'is_active' => true,
                    'sort_order' => 2,
                ]
            );

            $calculatorQuestions[] = [$stepQuestion, $stepYes];
        }

        $pricingVersion = PricingRuleVersion::updateOrCreate(
            ['version_number' => 1],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'Initial pricing rules',
                'status' => 'published',
                'effective_from' => now(),
                'created_by' => $admin->id,
                'published_by' => $admin->id,
                'published_at' => now(),
            ]
        );

        foreach ($calculatorQuestions as $priority => [$calculatorQuestion, $calculatorYes]) {
            PricingRule::updateOrCreate(
                [
                    'pricing_rule_version_id' => $pricingVersion->id,
                    'model_variant_id' => $variant->id,
                    'condition_question_id' => $calculatorQuestion->id,
                    'condition_option_id' => $calculatorYes->id,
                ],
                [
                    'rule_type' => 'fixed_price',
                    'amount' => 0,
                    'priority' => $priority + 1,
                    'is_active' => true,
                ]
            );
        }

        $quote = Quote::updateOrCreate(
            ['quote_number' => 'Q-LOCAL-001'],
            [
                'uuid' => (string) Str::uuid(),
                'user_id' => $customer->id,
                'model_variant_id' => $variant->id,
                'pricing_rule_version_id' => $pricingVersion->id,
                'base_price' => 24400,
                'condition_deduction' => 0,
                'accessory_bonus' => 0,
                'processing_fee' => 100,
                'imei_validation_fee' => 20,
                'offer_discount' => 0,
                'final_price' => 23281,
                'status' => 'active',
                'expires_at' => now()->addDays(7),
            ]
        );

        QuoteAnswer::updateOrCreate(
            ['quote_id' => $quote->id, 'condition_question_id' => $question->id],
            [
                'condition_option_id' => $yes->id,
                'answer_value' => 'yes',
            ]
        );

        QuotePriceBreakdown::updateOrCreate(
            ['quote_id' => $quote->id, 'label' => 'Base Price'],
            [
                'rule_code' => 'base_price',
                'amount' => 24400,
                'entry_type' => 'add',
            ]
        );

        $paymentMethod = PaymentMethod::updateOrCreate(
            ['code' => 'upi'],
            [
                'name' => 'UPI',
                'provider' => 'local',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $order = Order::updateOrCreate(
            ['service_number' => 'MPMXA23229995'],
            [
                'uuid' => (string) Str::uuid(),
                'user_id' => $customer->id,
                'quote_id' => $quote->id,
                'address_id' => $address->id,
                'payment_method_id' => $paymentMethod->id,
                'status' => 'pickup_scheduled',
                'base_price' => 24400,
                'processing_fee' => 100,
                'imei_validation_fee' => 20,
                'discount_amount' => 0,
                'final_amount' => 23281,
                'quote_snapshot' => ['quote_number' => $quote->quote_number],
                'address_snapshot' => ['pincode' => '380055'],
                'checkout_id' => 'local-checkout',
                'idempotency_key' => 'local-order-001',
            ]
        );

        OrderStatusHistory::updateOrCreate(
            ['order_id' => $order->id, 'to_status' => 'pickup_scheduled'],
            [
                'from_status' => 'checkout_started',
                'reason' => 'Local development seed',
                'changed_by' => $admin->id,
                'metadata' => ['source' => 'seeder'],
            ]
        );

        OrderItem::updateOrCreate(
            ['order_id' => $order->id, 'model_variant_id' => $variant->id],
            [
                'device_name' => 'Apple iPhone 13 (4 GB / 128 GB)',
                'quantity' => 1,
                'original_price' => 24400,
                'final_price' => 23281,
            ]
        );

        $slot = PickupSlot::updateOrCreate(
            [
                'city_id' => $city->id,
                'pincode_id' => $pincode->id,
                'slot_date' => now()->addDays(2)->toDateString(),
                'start_time' => '10:00:00',
                'end_time' => '14:00:00',
                'pickup_type' => 'default',
            ],
            [
                'capacity' => 10,
                'booked_count' => 1,
                'is_active' => true,
            ]
        );

        PickupSlotReservation::updateOrCreate(
            ['reservation_token' => 'local-reservation-001'],
            [
                'pickup_slot_id' => $slot->id,
                'order_id' => $order->id,
                'expires_at' => now()->addHour(),
                'status' => 'confirmed',
            ]
        );

        $agent = PickupAgent::updateOrCreate(
            ['employee_code' => 'AGENT-001'],
            [
                'user_id' => $customer->id,
                'phone' => '9876543210',
                'city_id' => $city->id,
                'status' => 'active',
            ]
        );

        PickupAssignment::updateOrCreate(
            ['order_id' => $order->id, 'agent_id' => $agent->id],
            [
                'pickup_slot_id' => $slot->id,
                'assigned_by' => $admin->id,
                'status' => 'assigned',
                'assigned_at' => now(),
            ]
        );

        Payment::updateOrCreate(
            ['order_id' => $order->id, 'transaction_reference' => 'LOCAL-TXN-001'],
            [
                'uuid' => (string) Str::uuid(),
                'payment_method_id' => $paymentMethod->id,
                'amount' => 23281,
                'currency' => 'INR',
                'status' => 'pending',
                'provider' => 'local',
                'provider_reference' => 'LOCAL-PAY-001',
            ]
        );

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'milestone_one.seed',
            'entity_type' => 'Seeder',
            'entity_id' => null,
            'old_values' => null,
            'new_values' => ['seed' => 'milestone-one'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'DatabaseSeeder',
            'request_id' => 'local-seed',
        ]);
    }
}
