<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('color_id')->nullable()->after('product_id')->constrained()->nullOnDelete();
            $table->foreignId('size_id')->nullable()->after('color_id')->constrained()->nullOnDelete();
            $table->string('color_name')->nullable()->after('sku');
            $table->string('size_name')->nullable()->after('color_name');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('size_id');
            $table->dropConstrainedForeignId('color_id');
            $table->dropColumn(['color_name', 'size_name']);
        });
    }
};
