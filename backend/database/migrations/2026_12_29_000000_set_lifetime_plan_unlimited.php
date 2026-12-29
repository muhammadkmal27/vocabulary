<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * member_limit = null bermaksud "tanpa had" (unlimited) — kini lalai untuk kuota promo.
     * Pelan lifetime sedia ada (member_limit 100) ditukar kepada tanpa had supaya pelanggan
     * boleh membeli tanpa sekatan quota. Admin boleh tetapkan had semula melalui panel admin.
     */
    public function up(): void
    {
        DB::table('subscription_plans')
            ->where('slug', 'lifetime')
            ->update(['member_limit' => null, 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Tiada pemulihan automatik — had lama tidak diketahui.
    }
};
