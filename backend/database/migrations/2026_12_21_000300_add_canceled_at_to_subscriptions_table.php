<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->timestamp('canceled_at')->nullable()->after('ends_at')->index();
        });

        // Anggaran tarikh pembatalan bagi data lama yang sudah berstatus canceled
        DB::table('subscriptions')
            ->where('stripe_status', 'canceled')
            ->whereNull('canceled_at')
            ->update(['canceled_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('canceled_at');
        });
    }
};
