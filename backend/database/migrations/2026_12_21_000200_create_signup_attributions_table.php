<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('signup_attributions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('visitor_id', 64)->nullable()->index();
            $table->string('first_page', 255)->nullable();
            $table->string('last_page', 255)->nullable();
            $table->string('register_page', 255)->nullable();
            $table->string('method', 20)->nullable();
            $table->unsignedInteger('pages_viewed')->default(0);
            $table->timestamp('first_seen_at')->nullable();
            $table->timestamp('last_seen_before_signup_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('signup_attributions');
    }
};
