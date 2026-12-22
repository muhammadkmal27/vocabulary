<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;

return new class extends Migration
{
    public function up(): void
    {
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\SpecialVideo111Seeder', '--force' => true]);
    }

    public function down(): void
    {
        // Tidak membuang data video khas.
    }
};
