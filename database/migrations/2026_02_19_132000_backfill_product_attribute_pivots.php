<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $products = DB::table('products')->select('id', 'color_id', 'size_id')->get();

        $now = now();

        foreach ($products as $product) {
            if (!empty($product->color_id)) {
                DB::table('product_color')->updateOrInsert(
                    ['product_id' => $product->id, 'color_id' => $product->color_id],
                    ['created_at' => $now, 'updated_at' => $now]
                );
            }

            if (!empty($product->size_id)) {
                DB::table('product_size')->updateOrInsert(
                    ['product_id' => $product->id, 'size_id' => $product->size_id],
                    ['created_at' => $now, 'updated_at' => $now]
                );
            }
        }
    }

    public function down(): void
    {
        // No-op rollback for data backfill
    }
};
