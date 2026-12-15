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
        Schema::create('otp_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('mobile', 15);
            $table->string('otp_hash');
            $table->string('purpose', 20);
            $table->unsignedTinyInteger('attempt_count')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('verified_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['mobile', 'purpose']);
            $table->index('expires_at');
        });

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('tokenable_type');
            $table->unsignedBigInteger('tokenable_id');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->index(['tokenable_type', 'tokenable_id']);
        });

        Schema::create('catalog_imports', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('imported_by')->constrained('users')->restrictOnDelete();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('status', 20);
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('success_rows')->default(0);
            $table->unsignedInteger('failed_rows')->default(0);
            $table->json('error_report')->nullable();
            $table->timestamps();
        });

        Schema::create('fee_configs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 80)->unique();
            $table->string('name', 120);
            $table->string('fee_type', 20);
            $table->decimal('amount', 12, 2)->default(0);
            $table->decimal('percentage', 8, 4)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('code', 80)->unique();
            $table->string('name', 160);
            $table->string('offer_type', 20);
            $table->decimal('amount', 12, 2)->default(0);
            $table->decimal('percentage', 8, 4)->nullable();
            $table->decimal('minimum_order_amount', 12, 2)->nullable();
            $table->decimal('maximum_discount', 12, 2)->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('per_user_limit')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('quote_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
            $table->foreignId('offer_id')->constrained()->restrictOnDelete();
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->string('status', 20);
            $table->timestamps();
            $table->unique(['quote_id', 'offer_id']);
        });

        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('offer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('voucher_code', 100)->unique();
            $table->string('provider', 120);
            $table->decimal('amount', 12, 2);
            $table->string('status', 20);
            $table->foreignId('issued_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('redeemed_at')->nullable();
            $table->string('provider_reference', 191)->nullable();
            $table->timestamps();
        });

        Schema::create('order_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->text('note');
            $table->string('visibility', 20)->default('internal');
            $table->timestamps();
        });

        Schema::create('pickup_agent_availability', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained('pickup_agents')->cascadeOnDelete();
            $table->date('available_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            $table->unique(['agent_id', 'available_date', 'start_time', 'end_time'], 'agent_availability_unique');
        });

        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('agent_id')->constrained('pickup_agents')->restrictOnDelete();
            $table->decimal('original_quote_amount', 12, 2);
            $table->decimal('revised_quote_amount', 12, 2)->nullable();
            $table->json('actual_condition')->nullable();
            $table->text('inspection_notes')->nullable();
            $table->string('customer_decision', 20)->default('pending');
            $table->timestamp('customer_decision_at')->nullable();
            $table->boolean('device_identity_verified')->default(false);
            $table->boolean('device_returned')->default(false);
            $table->timestamp('inspected_at')->nullable();
            $table->timestamps();
            $table->unique('order_id');
        });

        Schema::create('inspection_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_type', 80);
            $table->string('photo_type', 20);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->string('event_type', 80);
            $table->string('provider_status', 80)->nullable();
            $table->json('provider_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->boolean('is_success')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->index(['payment_id', 'created_at']);
        });

        Schema::create('payment_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 120);
            $table->string('event_id', 191);
            $table->string('event_type', 120);
            $table->json('payload');
            $table->string('signature')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->text('processing_error')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->unique(['provider', 'event_id']);
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('payment_id')->constrained()->restrictOnDelete();
            $table->decimal('amount', 12, 2);
            $table->text('reason')->nullable();
            $table->string('status', 20);
            $table->string('provider_reference', 191)->nullable();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('code', 120);
            $table->string('channel', 20);
            $table->string('language', 10)->default('en');
            $table->string('subject')->nullable();
            $table->text('body');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['code', 'channel', 'language']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->string('notifiable_type');
            $table->unsignedBigInteger('notifiable_id');
            $table->json('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['notifiable_type', 'notifiable_id', 'read_at']);
        });

        Schema::create('notification_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('template_id')->nullable()->constrained('notification_templates')->nullOnDelete();
            $table->string('channel', 20);
            $table->string('recipient', 191);
            $table->string('subject')->nullable();
            $table->text('body');
            $table->string('status', 20);
            $table->string('provider', 120)->nullable();
            $table->string('provider_reference', 191)->nullable();
            $table->unsignedTinyInteger('attempt_count')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('ticket_number', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('subject');
            $table->text('description');
            $table->string('category', 80);
            $table->string('priority', 20)->default('normal');
            $table->string('status', 20);
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'priority']);
        });

        Schema::create('support_ticket_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('message');
            $table->string('visibility', 20)->default('customer');
            $table->string('attachment_path')->nullable();
            $table->timestamps();
        });

        Schema::create('customer_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('interaction_type', 20);
            $table->string('channel_reference', 191)->nullable();
            $table->text('summary');
            $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 120)->unique();
            $table->text('value')->nullable();
            $table->string('type', 20)->default('string');
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });

        Schema::create('feature_flags', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->unique();
            $table->boolean('is_enabled')->default(false);
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_name', 120);
            $table->string('entity_type', 120)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('properties')->nullable();
            $table->string('session_id', 191)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['event_name', 'created_at']);
        });

        Schema::create('daily_report_snapshots', function (Blueprint $table) {
            $table->id();
            $table->date('report_date');
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('total_quotes')->default(0);
            $table->unsignedInteger('converted_quotes')->default(0);
            $table->unsignedInteger('total_orders')->default(0);
            $table->unsignedInteger('completed_orders')->default(0);
            $table->unsignedInteger('cancelled_orders')->default(0);
            $table->decimal('total_payment', 12, 2)->default(0);
            $table->timestamps();
            $table->unique(['report_date', 'city_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ([
            'daily_report_snapshots',
            'analytics_events',
            'feature_flags',
            'settings',
            'customer_interactions',
            'support_ticket_messages',
            'support_tickets',
            'notification_deliveries',
            'notifications',
            'notification_templates',
            'refunds',
            'payment_webhook_events',
            'payment_transactions',
            'inspection_photos',
            'inspections',
            'pickup_agent_availability',
            'order_notes',
            'vouchers',
            'quote_offers',
            'offers',
            'fee_configs',
            'catalog_imports',
            'personal_access_tokens',
            'otp_verifications',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
