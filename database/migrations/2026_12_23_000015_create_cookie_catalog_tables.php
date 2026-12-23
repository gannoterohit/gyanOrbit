<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cookie_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('name', 80);
            $table->text('description')->nullable();
            $table->boolean('is_essential')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('cookie_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cookie_category_id')->constrained('cookie_categories')->cascadeOnDelete();
            $table->string('name', 80);
            $table->string('provider', 120)->default('GyanOrbit');
            $table->string('domain', 120)->nullable();
            $table->string('duration', 60)->default('Session');
            $table->enum('party_type', ['first_party', 'third_party'])->default('first_party');
            $table->text('purpose')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['name', 'provider']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cookie_items');
        Schema::dropIfExists('cookie_categories');
    }
};
