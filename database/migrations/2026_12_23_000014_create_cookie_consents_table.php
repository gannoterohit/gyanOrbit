<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cookie_consents', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_id', 64)->index();
            $table->string('status', 24); // accepted_all, essential_only, custom
            $table->boolean('analytics')->default(false);
            $table->boolean('functional')->default(false);
            $table->boolean('advertising')->default(false);
            $table->boolean('performance')->default(false);
            $table->string('policy_version', 20)->default('1.0');
            $table->timestamp('consented_at')->useCurrent();
            $table->timestamps();

            $table->index(['policy_version', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cookie_consents');
    }
};
