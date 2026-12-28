<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('broken_links', function (Blueprint $table) {
            $table->id();
            $table->string('source_url', 500);
            $table->string('target_url', 500);
            $table->string('status_code', 10)->nullable();
            $table->string('checked_at')->nullable();
            $table->timestamps();

            $table->index(['source_url']);
            $table->index(['target_url']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('broken_links');
    }
};
