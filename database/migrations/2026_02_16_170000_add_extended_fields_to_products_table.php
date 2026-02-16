<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'short_description')) {
                $table->text('short_description')->nullable()->after('name');
            }
            if (!Schema::hasColumn('products', 'discount_price')) {
                $table->decimal('discount_price', 12, 2)->nullable()->after('cost_price');
            }
            if (!Schema::hasColumn('products', 'min_order_qty')) {
                $table->unsignedInteger('min_order_qty')->default(1)->after('quantity');
            }
            if (!Schema::hasColumn('products', 'thumbnail')) {
                $table->string('thumbnail')->nullable()->after('image_url');
            }
            if (!Schema::hasColumn('products', 'additional_thumbnail')) {
                $table->string('additional_thumbnail')->nullable()->after('thumbnail');
            }
            if (!Schema::hasColumn('products', 'video_type')) {
                $table->string('video_type', 30)->nullable()->after('additional_thumbnail');
            }
            if (!Schema::hasColumn('products', 'video_url')) {
                $table->string('video_url')->nullable()->after('video_type');
            }
            if (!Schema::hasColumn('products', 'meta_title')) {
                $table->string('meta_title')->nullable()->after('video_url');
            }
            if (!Schema::hasColumn('products', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('meta_title');
            }
            if (!Schema::hasColumn('products', 'meta_keywords')) {
                $table->text('meta_keywords')->nullable()->after('meta_description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = [
                'short_description',
                'discount_price',
                'min_order_qty',
                'thumbnail',
                'additional_thumbnail',
                'video_type',
                'video_url',
                'meta_title',
                'meta_description',
                'meta_keywords',
            ];

            $existing = array_filter($columns, fn ($col) => Schema::hasColumn('products', $col));

            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });
    }
};

