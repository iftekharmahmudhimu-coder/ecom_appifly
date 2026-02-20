<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('promo_code_id')->nullable()->after('user_id')->constrained('promo_codes')->nullOnDelete();
            $table->string('promo_code')->nullable()->after('payment_method');
            $table->decimal('manual_discount_amount', 12, 2)->default(0)->after('promo_code');
            $table->decimal('promo_discount_amount', 12, 2)->default(0)->after('manual_discount_amount');
            $table->decimal('tax_amount', 12, 2)->default(0)->after('promo_discount_amount');
            $table->decimal('sub_total', 12, 2)->default(0)->after('tax_amount');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('promo_code_id');
            $table->dropColumn([
                'promo_code',
                'manual_discount_amount',
                'promo_discount_amount',
                'tax_amount',
                'sub_total',
            ]);
        });
    }
};
