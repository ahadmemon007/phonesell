<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            Schema::create('customer_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->string('first_name', 80);
                $table->string('last_name', 80)->nullable();
                $table->date('date_of_birth')->nullable();
                $table->string('gender', 30)->nullable();
                $table->string('whatsapp_number', 15)->nullable();
                $table->string('preferred_language', 10)->default('en');
                $table->boolean('marketing_consent')->default(false);
                $table->timestamps();
            });

            Schema::create('cities', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('state', 120);
                $table->string('country_code', 2)->default('IN');
                $table->boolean('is_active')->default(true);
                $table->boolean('express_pickup_enabled')->default(false);
                $table->timestamps();
                $table->unique(['name', 'state', 'country_code']);
            });

            Schema::create('pincodes', function (Blueprint $table) {
                $table->id();
                $table->string('pincode', 10)->unique();
                $table->foreignId('city_id')->constrained()->restrictOnDelete();
                $table->string('area_name', 160)->nullable();
                $table->boolean('is_serviceable')->default(true);
                $table->boolean('pickup_enabled')->default(true);
                $table->boolean('express_pickup_enabled')->default(false);
                $table->timestamps();
            });

            Schema::create('service_areas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('city_id')->constrained()->cascadeOnDelete();
                $table->foreignId('pincode_id')->constrained()->cascadeOnDelete();
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('pickup_capacity')->default(0);
                $table->timestamps();
                $table->unique(['city_id', 'pincode_id']);
            });

            Schema::create('addresses', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('full_name', 120);
                $table->string('mobile', 15);
                $table->string('address_line_1');
                $table->string('address_line_2')->nullable();
                $table->string('landmark', 120)->nullable();
                $table->string('pincode', 10);
                $table->string('city', 120);
                $table->string('state', 120);
                $table->string('address_type', 20)->default('home');
                $table->boolean('is_default')->default(false);
                $table->timestamps();
                $table->softDeletes();
                $table->index(['user_id', 'pincode']);
            });

            Schema::create('brands', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('name', 120)->unique();
                $table->string('slug', 160)->unique();
                $table->string('logo_url')->nullable();
                $table->boolean('is_active')->default(true);
                $table->boolean('is_popular')->default(false);
                $table->unsignedInteger('sort_order')->default(0);
                $table->string('meta_title', 180)->nullable();
                $table->string('meta_description')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });

            Schema::create('models', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->foreignId('brand_id')->constrained()->restrictOnDelete();
                $table->string('name', 160);
                $table->string('slug', 200);
                $table->string('image_url')->nullable();
                $table->boolean('is_active')->default(true);
                $table->boolean('is_top_selling')->default(false);
                $table->unsignedInteger('sort_order')->default(0);
                $table->string('meta_title', 180)->nullable();
                $table->string('meta_description')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->unique(['brand_id', 'slug']);
            });

            Schema::create('model_variants', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->foreignId('model_id')->constrained('models')->cascadeOnDelete();
                $table->string('name', 180);
                $table->string('ram_gb', 20)->nullable();
                $table->string('storage_gb', 20)->nullable();
                $table->decimal('base_price', 12, 2)->default(0);
                $table->decimal('maximum_price', 12, 2)->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
                $table->unique(['model_id', 'name']);
            });

            Schema::create('condition_questions', function (Blueprint $table) {
                $table->id();
                $table->string('code', 80)->unique();
                $table->unsignedTinyInteger('step_number');
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('question_type', 20);
                $table->boolean('is_required')->default(true);
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });

            Schema::create('condition_options', function (Blueprint $table) {
                $table->id();
                $table->foreignId('question_id')->constrained('condition_questions')->cascadeOnDelete();
                $table->string('code', 80);
                $table->string('label');
                $table->text('description')->nullable();
                $table->string('image_url')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->unique(['question_id', 'code']);
            });

            Schema::create('pricing_rule_versions', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->unsignedInteger('version_number')->unique();
                $table->string('name', 120);
                $table->string('status', 20)->default('draft');
                $table->timestamp('effective_from')->nullable();
                $table->timestamp('effective_to')->nullable();
                $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
                $table->foreignId('published_by')->nullable()->constrained('users')->restrictOnDelete();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });

            Schema::create('pricing_rules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pricing_rule_version_id')->constrained()->cascadeOnDelete();
                $table->foreignId('model_variant_id')->constrained()->restrictOnDelete();
                $table->foreignId('condition_question_id')->nullable()->constrained()->restrictOnDelete();
                $table->foreignId('condition_option_id')->nullable()->constrained()->restrictOnDelete();
                $table->string('rule_type', 20);
                $table->decimal('amount', 12, 2)->default(0);
                $table->decimal('percentage', 8, 4)->nullable();
                $table->decimal('minimum_price', 12, 2)->nullable();
                $table->decimal('maximum_price', 12, 2)->nullable();
                $table->unsignedInteger('priority')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->index(['pricing_rule_version_id', 'model_variant_id', 'is_active', 'priority'], 'pricing_lookup');
            });

            Schema::create('quotes', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('quote_number', 40)->unique();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('model_variant_id')->constrained()->restrictOnDelete();
                $table->foreignId('pricing_rule_version_id')->constrained()->restrictOnDelete();
                $table->decimal('base_price', 12, 2);
                $table->decimal('condition_deduction', 12, 2)->default(0);
                $table->decimal('accessory_bonus', 12, 2)->default(0);
                $table->decimal('processing_fee', 12, 2)->default(0);
                $table->decimal('imei_validation_fee', 12, 2)->default(0);
                $table->decimal('offer_discount', 12, 2)->default(0);
                $table->decimal('final_price', 12, 2);
                $table->string('status', 20)->default('draft');
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('converted_at')->nullable();
                $table->timestamps();
                $table->index(['user_id', 'status']);
                $table->index('expires_at');
            });

            Schema::create('quote_answers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
                $table->foreignId('condition_question_id')->constrained()->restrictOnDelete();
                $table->foreignId('condition_option_id')->nullable()->constrained()->restrictOnDelete();
                $table->text('answer_value')->nullable();
                $table->timestamps();
                $table->unique(['quote_id', 'condition_question_id']);
            });

            Schema::create('quote_price_breakdowns', function (Blueprint $table) {
                $table->id();
                $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
                $table->string('label', 120);
                $table->string('rule_code', 80)->nullable();
                $table->decimal('amount', 12, 2);
                $table->string('entry_type', 20);
                $table->timestamp('created_at')->nullable();
                $table->index('quote_id');
            });

            Schema::create('payment_methods', function (Blueprint $table) {
                $table->id();
                $table->string('code', 80)->unique();
                $table->string('name', 120);
                $table->string('provider', 120)->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->string('service_number', 40)->unique();
                $table->foreignId('user_id')->constrained()->restrictOnDelete();
                $table->foreignId('quote_id')->constrained()->restrictOnDelete();
                $table->foreignId('address_id')->constrained()->restrictOnDelete();
                $table->foreignId('payment_method_id')->nullable()->constrained()->restrictOnDelete();
                $table->string('status', 40);
                $table->decimal('base_price', 12, 2);
                $table->decimal('processing_fee', 12, 2)->default(0);
                $table->decimal('imei_validation_fee', 12, 2)->default(0);
                $table->decimal('discount_amount', 12, 2)->default(0);
                $table->decimal('final_amount', 12, 2);
                $table->json('quote_snapshot');
                $table->json('address_snapshot');
                $table->string('checkout_id', 80)->nullable();
                $table->string('idempotency_key', 100)->nullable()->unique();
                $table->timestamp('cancelled_at')->nullable();
                $table->text('cancellation_reason')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index(['user_id', 'status']);
                $table->index('created_at');
            });

            Schema::create('order_status_history', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->string('from_status', 40)->nullable();
                $table->string('to_status', 40);
                $table->text('reason')->nullable();
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->json('metadata')->nullable();
                $table->timestamp('created_at')->nullable();
                $table->index(['order_id', 'created_at']);
            });

            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->foreignId('model_variant_id')->constrained()->restrictOnDelete();
                $table->string('device_name');
                $table->unsignedTinyInteger('quantity')->default(1);
                $table->decimal('original_price', 12, 2);
                $table->decimal('final_price', 12, 2);
                $table->timestamps();
            });

            Schema::create('pickup_slots', function (Blueprint $table) {
                $table->id();
                $table->foreignId('city_id')->constrained()->restrictOnDelete();
                $table->foreignId('pincode_id')->nullable()->constrained()->restrictOnDelete();
                $table->date('slot_date');
                $table->time('start_time');
                $table->time('end_time');
                $table->string('pickup_type', 20)->default('default');
                $table->unsignedInteger('capacity')->default(1);
                $table->unsignedInteger('booked_count')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->unique(['city_id', 'pincode_id', 'slot_date', 'start_time', 'end_time', 'pickup_type'], 'pickup_slot_unique');
                $table->index(['slot_date', 'is_active']);
            });

            Schema::create('pickup_slot_reservations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pickup_slot_id')->constrained()->cascadeOnDelete();
                $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
                $table->string('reservation_token', 100)->unique();
                $table->timestamp('expires_at');
                $table->string('status', 20);
                $table->timestamps();
                $table->index(['expires_at', 'status']);
            });

            Schema::create('pickup_agents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->string('employee_code', 80)->unique();
                $table->string('phone', 15);
                $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
                $table->string('status', 20)->default('active');
                $table->decimal('current_latitude', 10, 7)->nullable();
                $table->decimal('current_longitude', 10, 7)->nullable();
                $table->timestamps();
            });

            Schema::create('pickup_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->foreignId('agent_id')->constrained('pickup_agents')->restrictOnDelete();
                $table->foreignId('pickup_slot_id')->constrained()->restrictOnDelete();
                $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();
                $table->string('status', 20);
                $table->timestamp('assigned_at');
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->text('failure_reason')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->index('status');
            });

            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->foreignId('order_id')->constrained()->restrictOnDelete();
                $table->foreignId('payment_method_id')->constrained()->restrictOnDelete();
                $table->decimal('amount', 12, 2);
                $table->string('currency', 3)->default('INR');
                $table->string('status', 20);
                $table->string('provider', 120)->nullable();
                $table->string('provider_reference', 191)->nullable();
                $table->string('transaction_reference', 191)->nullable();
                $table->text('payment_details_encrypted')->nullable();
                $table->text('failure_reason')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
                $table->unique(['provider', 'provider_reference']);
                $table->index(['order_id', 'status']);
            });

            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name', 80)->unique();
                $table->string('display_name', 120);
                $table->text('description')->nullable();
                $table->boolean('is_system')->default(false);
                $table->timestamps();
            });

            Schema::create('permissions', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120)->unique();
                $table->string('display_name', 160);
                $table->string('module', 80);
                $table->text('description')->nullable();
                $table->timestamps();
                $table->index('module');
            });

            Schema::create('role_user', function (Blueprint $table) {
                $table->id();
                $table->foreignId('role_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('created_at')->nullable();
                $table->unique(['role_id', 'user_id']);
            });

            Schema::create('permission_role', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
                $table->foreignId('role_id')->constrained()->cascadeOnDelete();
                $table->timestamp('created_at')->nullable();
                $table->unique(['permission_id', 'role_id']);
            });

            Schema::create('admin_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->string('employee_code', 80)->nullable()->unique();
                $table->string('department', 120)->nullable();
                $table->boolean('two_factor_enabled')->default(false);
                $table->text('two_factor_secret_encrypted')->nullable();
                $table->boolean('force_password_change')->default(false);
                $table->timestamp('last_password_change_at')->nullable();
                $table->timestamps();
            });

            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('action', 120);
                $table->string('entity_type', 120)->nullable();
                $table->unsignedBigInteger('entity_id')->nullable();
                $table->json('old_values')->nullable();
                $table->json('new_values')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('request_id', 100)->nullable();
                $table->timestamp('created_at')->nullable();
                $table->index(['entity_type', 'entity_id']);
                $table->index('created_at');
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach ([
                'audit_logs', 'admin_profiles', 'permission_role', 'role_user',
                'permissions', 'roles', 'payments', 'pickup_assignments',
                'pickup_agents', 'pickup_slot_reservations', 'pickup_slots',
                'order_items', 'order_status_history', 'orders', 'payment_methods',
                'quote_price_breakdowns', 'quote_answers', 'quotes', 'pricing_rules',
                'pricing_rule_versions', 'condition_options', 'condition_questions',
                'model_variants', 'models', 'brands', 'addresses', 'service_areas',
                'pincodes', 'cities', 'customer_profiles',
            ] as $table) {
                Schema::dropIfExists($table);
            }
        });
    }
};
