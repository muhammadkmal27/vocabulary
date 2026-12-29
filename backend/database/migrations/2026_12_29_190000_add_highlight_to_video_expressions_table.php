<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kata kunci untuk ditonjolkan (bold) dalam contoh ayat & terjemahan contoh
     * bagi "Kosa Kata Menarik & Frasa Praktikal" (video_expressions).
     *
     * contoh: example = "I want to start off by..."
     *         example_highlight = "start off"
     *         example_translation = "Saya ingin memulakan..."
     *         example_translation_highlight = "memulakan"
     */
    public function up(): void
    {
        Schema::table('video_expressions', function (Blueprint $table) {
            $table->string('example_highlight', 255)->nullable()->after('example');
            $table->string('example_translation_highlight', 255)->nullable()->after('example_translation');
        });
    }

    public function down(): void
    {
        Schema::table('video_expressions', function (Blueprint $table) {
            $table->dropColumn(['example_highlight', 'example_translation_highlight']);
        });
    }
};
