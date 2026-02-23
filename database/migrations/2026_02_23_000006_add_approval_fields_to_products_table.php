<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'approval_status')) {
                $table->string('approval_status', 20)->default('approved')->after('is_active');
            }
            if (!Schema::hasColumn('products', 'submitted_by')) {
                $table->foreignId('submitted_by')->nullable()->after('seller_id')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('products', 'reviewed_by')) {
                $table->foreignId('reviewed_by')->nullable()->after('submitted_by')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('products', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
            if (!Schema::hasColumn('products', 'review_note')) {
                $table->text('review_note')->nullable()->after('reviewed_at');
            }
        });

        DB::table('products')
            ->whereNull('approval_status')
            ->update(['approval_status' => 'approved']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'review_note')) {
                $table->dropColumn('review_note');
            }
            if (Schema::hasColumn('products', 'reviewed_at')) {
                $table->dropColumn('reviewed_at');
            }
            if (Schema::hasColumn('products', 'reviewed_by')) {
                $table->dropConstrainedForeignId('reviewed_by');
            }
            if (Schema::hasColumn('products', 'submitted_by')) {
                $table->dropConstrainedForeignId('submitted_by');
            }
            if (Schema::hasColumn('products', 'approval_status')) {
                $table->dropColumn('approval_status');
            }
        });
    }
};

