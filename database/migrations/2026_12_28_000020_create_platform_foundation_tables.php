<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platform_modules', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('category', 60)->default('core');
            $table->string('description', 300)->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->json('config')->nullable();
            $table->timestamps();
        });

        Schema::create('content_types', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('description', 300)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('content_type_fields', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('content_type_id')->constrained()->cascadeOnDelete();
            $table->string('field_key', 80);
            $table->string('label', 120);
            $table->string('field_type', 40)->default('text'); // text|number|url|date|textarea|select|checkbox|image
            $table->json('options')->nullable();
            $table->boolean('is_required')->default(false);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();

            $table->unique(['content_type_id', 'field_key']);
        });

        Schema::create('homepage_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 80)->unique();
            $table->string('title', 160);
            $table->string('layout', 60)->default('default');
            $table->boolean('is_enabled')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->json('settings')->nullable();
            $table->timestamps();
        });

        Schema::create('revenue_sources', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 140);
            $table->string('category', 60)->default('custom');
            $table->string('tracking_method', 60)->default('manual'); // manual|csv|api|webhook
            $table->string('commission_type', 40)->default('fixed'); // fixed|percentage|mixed
            $table->string('currency', 10)->default('INR');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('financial_transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('revenue_source_id')->nullable()->constrained()->nullOnDelete();
            $table->string('transaction_ref', 140)->unique();
            $table->string('type', 20)->default('income')->index(); // income|expense
            $table->string('description', 300);
            $table->decimal('gross_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('fee_amount', 12, 2)->default(0);
            $table->decimal('net_amount', 12, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->string('status', 30)->default('pending')->index(); // estimated|pending|approved|received|rejected|cancelled|refunded|reversed
            $table->date('transaction_date')->index();
            $table->date('received_date')->nullable();
            $table->string('payment_method', 80)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('platform_leads', function (Blueprint $table): void {
            $table->id();
            $table->string('form_type', 50)->default('general')->index(); // general|sponsored|guest_post|advertiser|donation
            $table->string('name', 160);
            $table->string('email', 160);
            $table->string('phone', 40)->nullable();
            $table->string('company', 160)->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 30)->default('new')->index(); // new|contacted|approved|closed
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('automation_rules', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->string('trigger_event', 100);
            $table->string('action_type', 100);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_run_at')->nullable();
            $table->unsignedInteger('run_count')->default(0);
            $table->json('config')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('automation_rules');
        Schema::dropIfExists('platform_leads');
        Schema::dropIfExists('financial_transactions');
        Schema::dropIfExists('revenue_sources');
        Schema::dropIfExists('homepage_sections');
        Schema::dropIfExists('content_type_fields');
        Schema::dropIfExists('content_types');
        Schema::dropIfExists('platform_modules');
    }
};
