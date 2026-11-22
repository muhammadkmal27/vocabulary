<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Jalankan seeder khusus untuk Video #54 (fEif1GIWhFg: Just One Piece of Advice | Mufti Menk - Lanarkshire | 2026)
        Artisan::call('db:seed', [
            '--class' => 'Database\\Seeders\\SpecialVideo54Seeder',
            '--force' => true,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op rollback
    }
};
