<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_partners', function (Blueprint $table): void {
            $table->id();
            $table->string('company_name', 160);
            $table->string('logo_url', 500)->nullable();
            $table->string('network_name', 120)->nullable();
            $table->string('dashboard_url', 500)->nullable();
            $table->string('account_id', 120)->nullable();
            $table->string('tracking_id', 120)->nullable();
            $table->string('commission_type', 40)->default('percentage'); // percentage|fixed|tiered
            $table->decimal('default_commission_rate', 8, 2)->nullable();
            $table->decimal('payment_threshold', 12, 2)->nullable();
            $table->string('payment_frequency', 60)->nullable(); // monthly|net-30|net-60
            $table->string('currency', 10)->default('INR');
            $table->string('status', 30)->default('active')->index(); // active|inactive|pending
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('affiliate_campaigns', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('affiliate_partner_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 160);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->string('status', 30)->default('active')->index(); // active|paused|ended
            $table->timestamps();
        });

        Schema::table('affiliate_links', function (Blueprint $table): void {
            $table->foreignId('affiliate_partner_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->foreignId('affiliate_campaign_id')->nullable()->after('affiliate_partner_id')->constrained()->nullOnDelete();
            $table->foreignId('post_id')->nullable()->after('affiliate_campaign_id')->constrained()->nullOnDelete();
            $table->string('product_name', 200)->nullable()->after('destination_url');
            $table->string('product_image', 500)->nullable()->after('product_name');
            $table->decimal('product_price', 12, 2)->nullable()->after('product_image');
            $table->string('product_category', 120)->nullable()->after('product_price');
            $table->text('description')->nullable()->after('product_category');
            $table->unsignedBigInteger('unique_click_count')->default(0)->after('click_count');
            $table->date('starts_at')->nullable()->after('is_active');
            $table->date('expires_at')->nullable()->after('starts_at');
        });

        Schema::table('affiliate_clicks', function (Blueprint $table): void {
            $table->foreignId('affiliate_partner_id')->nullable()->after('affiliate_link_id')->constrained()->nullOnDelete();
            $table->foreignId('post_id')->nullable()->after('affiliate_partner_id')->constrained()->nullOnDelete();
            $table->string('visitor_hash', 64)->nullable()->after('post_id')->index();
            $table->string('referrer_url', 500)->nullable()->after('user_agent');
            $table->string('campaign', 120)->nullable()->after('referrer_url');
            $table->string('utm_source', 100)->nullable()->after('campaign');
            $table->string('utm_medium', 100)->nullable()->after('utm_source');
            $table->string('utm_campaign', 120)->nullable()->after('utm_medium');
            $table->string('device_type', 30)->nullable()->after('utm_campaign');
            $table->string('browser', 60)->nullable()->after('device_type');
            $table->string('os', 60)->nullable()->after('browser');
            $table->string('country', 10)->nullable()->after('os');
            $table->boolean('is_unique')->default(true)->after('country');

            $table->index('clicked_at');
            $table->index(['affiliate_link_id', 'clicked_at']);
        });

        Schema::create('affiliate_conversions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('affiliate_partner_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('affiliate_link_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('post_id')->nullable()->constrained()->nullOnDelete();
            $table->string('transaction_ref', 160)->unique();
            $table->string('product_name', 200)->nullable();
            $table->decimal('order_amount', 12, 2)->default(0);
            $table->decimal('commission_rate', 8, 2)->nullable();
            $table->decimal('commission_amount', 12, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->string('status', 30)->default('pending')->index(); // pending|approved|rejected|cancelled|reversed
            $table->string('source', 30)->default('manual'); // manual|csv|api|webhook
            $table->timestamp('transaction_date')->nullable()->index();
            $table->timestamp('approved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('affiliate_payouts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('affiliate_partner_id')->constrained()->cascadeOnDelete();
            $table->string('payout_ref', 120)->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10)->default('INR');
            $table->date('paid_at')->nullable()->index();
            $table->string('payment_method', 80)->nullable(); // bank_transfer|upi|paypal|wise
            $table->string('transaction_id', 160)->nullable();
            $table->string('status', 30)->default('pending')->index(); // pending|processing|paid|failed
            $table->text('notes')->nullable();
            $table->string('document_path', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('affiliate_audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 100)->index();
            $table->string('subject_type', 120)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('description', 500);
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_audit_logs');
        Schema::dropIfExists('affiliate_payouts');
        Schema::dropIfExists('affiliate_conversions');

        Schema::table('affiliate_clicks', function (Blueprint $table): void {
            $table->dropIndex(['affiliate_link_id', 'clicked_at']);
            $table->dropIndex(['clicked_at']);
            $table->dropConstrainedForeignId('affiliate_partner_id');
            $table->dropConstrainedForeignId('post_id');
            $table->dropColumn([
                'visitor_hash', 'referrer_url', 'campaign', 'utm_source', 'utm_medium',
                'utm_campaign', 'device_type', 'browser', 'os', 'country', 'is_unique',
            ]);
        });

        Schema::table('affiliate_links', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('affiliate_partner_id');
            $table->dropConstrainedForeignId('affiliate_campaign_id');
            $table->dropConstrainedForeignId('post_id');
            $table->dropColumn([
                'product_name', 'product_image', 'product_price', 'product_category',
                'description', 'unique_click_count', 'starts_at', 'expires_at',
            ]);
        });

        Schema::dropIfExists('affiliate_campaigns');
        Schema::dropIfExists('affiliate_partners');
    }
};
