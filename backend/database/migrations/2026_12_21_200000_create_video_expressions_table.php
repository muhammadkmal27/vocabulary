<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kosa Kata Menarik & Frasa Praktikal (Useful Vocabulary & Practical Expressions)
     * bagi setiap video. Dipaparkan sebagai tab di sisi transkrip video.
     */
    public function up(): void
    {
        Schema::create('video_expressions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('video_id')->constrained('youtube_videos')->cascadeOnDelete();
            $table->string('category', 100);
            $table->string('term', 255);
            $table->text('meaning');
            $table->text('example')->nullable();
            $table->text('example_translation')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->index(['video_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_expressions');
    }
};
