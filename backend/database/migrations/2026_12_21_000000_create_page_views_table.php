<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_id', 64)->index();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete()->index();
            $table->string('path', 255)->nullable();
            $table->timestamp('visited_at')->index();
            $table->timestamps();

            $table->index(['visitor_id', 'visited_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
