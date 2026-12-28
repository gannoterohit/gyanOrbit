<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ad_slots', function (Blueprint $table) {
            if (! Schema::hasColumn('ad_slots', 'ad_unit_id')) {
                $table->string('ad_unit_id', 80)->nullable()->after('provider');
            }
            if (! Schema::hasColumn('ad_slots', 'ad_format')) {
                $table->string('ad_format', 40)->default('auto')->after('ad_unit_id');
            }
            if (! Schema::hasColumn('ad_slots', 'is_responsive')) {
                $table->boolean('is_responsive')->default(true)->after('ad_format');
            }
            if (! Schema::hasColumn('ad_slots', 'show_tablet')) {
                $table->boolean('show_tablet')->default(true)->after('device_visibility');
            }
            if (! Schema::hasColumn('ad_slots', 'starts_at')) {
                $table->date('starts_at')->nullable()->after('priority');
            }
            if (! Schema::hasColumn('ad_slots', 'ends_at')) {
                $table->date('ends_at')->nullable()->after('starts_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ad_slots', function (Blueprint $table) {
            $cols = array_filter(
                ['ad_unit_id', 'ad_format', 'is_responsive', 'show_tablet', 'starts_at', 'ends_at'],
                fn (string $c) => Schema::hasColumn('ad_slots', $c)
            );
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
