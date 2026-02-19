<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_color', function (Blueprint $table) {
            $table->decimal('extra_price', 12, 2)->default(0)->after('color_id');
        });

        Schema::table('product_size', function (Blueprint $table) {
            $table->decimal('extra_price', 12, 2)->default(0)->after('size_id');
        });
    }

    public function down(): void
    {
        Schema::table('product_color', function (Blueprint $table) {
            $table->dropColumn('extra_price');
        });

        Schema::table('product_size', function (Blueprint $table) {
            $table->dropColumn('extra_price');
        });
    }
};
