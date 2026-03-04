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
        Schema::create('refund_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name')->nullable();
            $table->string('shop_name')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('status', 30)->default('pending');
            $table->string('payment_status', 30)->default('unpaid');
            $table->timestamp('return_date')->nullable();
            $table->timestamps();
        });

        Schema::create('withdraw_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('name');
            $table->string('contact', 60);
            $table->text('message')->nullable();
            $table->string('status', 20)->default('pending');
            $table->text('reason')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamps();
        });

        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->unsignedInteger('duration_days')->nullable();
            $table->unsignedInteger('sell_limit')->nullable();
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('custom_pages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->longText('content')->nullable();
            $table->boolean('is_system')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('site_menus', function (Blueprint $table) {
            $table->id();
            $table->string('navigation_label');
            $table->string('open_in', 20)->default('_self');
            $table->foreignId('custom_page_id')->nullable()->constrained('custom_pages')->nullOnDelete();
            $table->string('custom_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('footer_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type', 40)->default('links');
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('footer_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('footer_section_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('item_type', 30)->default('text');
            $table->string('value')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('gateway', 40)->unique();
            $table->string('mode', 30)->default('test');
            $table->string('title');
            $table->json('credentials')->nullable();
            $table->string('logo_path')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('sms_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 40)->unique();
            $table->json('credentials')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('pusher_configs', function (Blueprint $table) {
            $table->id();
            $table->string('app_id');
            $table->string('app_key');
            $table->string('app_secret');
            $table->string('app_cluster', 40);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('mail_configs', function (Blueprint $table) {
            $table->id();
            $table->string('mailer', 50)->default('smtp');
            $table->string('host');
            $table->unsignedInteger('port')->default(25);
            $table->string('username')->nullable();
            $table->string('password')->nullable();
            $table->string('encryption', 30)->nullable();
            $table->string('from_address');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('firebase_configs', function (Blueprint $table) {
            $table->id();
            $table->string('service_account_json')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('push_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->string('device_type', 30)->default('all');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('push_notification_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('push_notification_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status', 30)->default('queued');
            $table->timestamps();
            $table->unique(['push_notification_id', 'user_id']);
        });

        Schema::create('addons', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('version', 40)->nullable();
            $table->string('purchase_key')->nullable();
            $table->string('zip_path')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });

        Schema::create('contact_infos', function (Blueprint $table) {
            $table->id();
            $table->string('phone_number')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('messenger_link')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('code', 20)->unique();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('languages');
        Schema::dropIfExists('contact_infos');
        Schema::dropIfExists('addons');
        Schema::dropIfExists('push_notification_recipients');
        Schema::dropIfExists('push_notifications');
        Schema::dropIfExists('firebase_configs');
        Schema::dropIfExists('mail_configs');
        Schema::dropIfExists('pusher_configs');
        Schema::dropIfExists('sms_gateways');
        Schema::dropIfExists('payment_gateways');
        Schema::dropIfExists('footer_items');
        Schema::dropIfExists('footer_sections');
        Schema::dropIfExists('site_menus');
        Schema::dropIfExists('custom_pages');
        Schema::dropIfExists('subscription_plans');
        Schema::dropIfExists('withdraw_requests');
        Schema::dropIfExists('refund_requests');
    }
};
