<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ad_slots', function (Blueprint $table): void {
            $table->string('provider', 40)->default('adsense')->after('placement'); // adsense|gam|custom|direct_banner
            $table->string('label', 40)->default('Advertisement')->after('provider');
            $table->string('device_visibility', 20)->default('all')->after('label'); // all|desktop|mobile
            $table->unsignedSmallInteger('min_height')->default(90)->after('device_visibility');
            $table->json('target_pages')->nullable()->after('min_height');
            $table->json('excluded_categories')->nullable()->after('target_pages');
            $table->json('excluded_posts')->nullable()->after('excluded_categories');
            $table->boolean('is_dismissible')->default(false)->after('is_active');
            $table->boolean('is_test_mode')->default(false)->after('is_dismissible');
        });
    }

    public function down(): void
    {
        Schema::table('ad_slots', function (Blueprint $table): void {
            $table->dropColumn([
                'provider', 'label', 'device_visibility', 'min_height',
                'target_pages', 'excluded_categories', 'excluded_posts',
                'is_dismissible', 'is_test_mode',
            ]);
        });
    }
};
