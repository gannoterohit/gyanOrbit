<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_page_views', function (Blueprint $table): void {
            $table->id();
            $table->date('date')->index();
            $table->string('path', 255);
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('device_mobile')->default(0);
            $table->unsignedInteger('device_desktop')->default(0);
            $table->unsignedInteger('ref_search')->default(0);
            $table->unsignedInteger('ref_social')->default(0);
            $table->unsignedInteger('ref_direct')->default(0);
            $table->unsignedInteger('ref_other')->default(0);
            $table->timestamps();

            $table->unique(['date', 'path']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_page_views');
    }
};
