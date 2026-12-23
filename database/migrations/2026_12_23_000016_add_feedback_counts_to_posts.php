<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->unsignedInteger('helpful_yes')->default(0)->after('views_count');
            $table->unsignedInteger('helpful_no')->default(0)->after('helpful_yes');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['helpful_yes', 'helpful_no']);
        });
    }
};
