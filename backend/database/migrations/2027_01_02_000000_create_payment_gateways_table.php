<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('is_active')->default(false);
            // Konfigurasi gateway (kredential) — disulitkan melalui cast encrypted:array pada model.
            $table->text('config')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Lalai: ToyyibPay kekal aktif (kelakuan sedia ada). Admin boleh tukar melalui /admin/payment-gateways.
        $now = now();
        $defaults = [
            ['code' => 'toyyibpay', 'name' => 'ToyyibPay', 'description' => 'Pembayaran FPX tempatan melalui ToyyibPay', 'is_active' => true, 'sort_order' => 1],
            ['code' => 'bayarcash', 'name' => 'Bayarcash', 'description' => 'Pembayaran FPX, DuitNow & e-wallet melalui Bayarcash', 'is_active' => false, 'sort_order' => 2],
            ['code' => 'stripe', 'name' => 'Stripe', 'description' => 'Kad kredit/debit antarabangsa (dikonfigurasi melalui .env)', 'is_active' => false, 'sort_order' => 3],
        ];

        foreach ($defaults as $gateway) {
            if (DB::table('payment_gateways')->where('code', $gateway['code'])->exists()) {
                continue;
            }
            DB::table('payment_gateways')->insert([
                'id' => (string) Str::uuid(),
                'code' => $gateway['code'],
                'name' => $gateway['name'],
                'description' => $gateway['description'],
                'is_active' => $gateway['is_active'],
                'config' => null,
                'sort_order' => $gateway['sort_order'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
