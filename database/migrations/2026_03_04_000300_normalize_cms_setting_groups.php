<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('cms_settings')) {
            return;
        }

        // Legacy group used by module settings.
        DB::table('cms_settings')
            ->where('setting_group', 'business_modules')
            ->update(['setting_group' => 'cms-modules']);

        // CMS/business module keys stay under cms-modules.
        DB::table('cms_settings')
            ->whereIn('setting_key', [
                'business_modules',
                'module_subscription_plans',
                'module_menu_items',
                'module_custom_pages',
                'module_footer_settings',
                'module_addons',
                'module_contact_us',
                'module_languages',
                'module_refund_orders',
            ])
            ->update(['setting_group' => 'cms-modules']);

        // 3rd-party integration keys.
        DB::table('cms_settings')
            ->whereIn('setting_key', [
                'module_payment_stripe',
                'module_payment_paypal',
                'module_pusher',
                'module_sms_twilio',
                'module_sms_telesign',
                'module_mail',
                'module_firebase',
            ])
            ->update(['setting_group' => 'third-party-module']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('cms_settings')) {
            return;
        }

        DB::table('cms_settings')
            ->whereIn('setting_group', ['cms-modules', 'third-party-module'])
            ->where(function ($query) {
                $query->where('setting_key', 'business_modules')
                    ->orWhere('setting_key', 'module_subscription_plans')
                    ->orWhere('setting_key', 'module_menu_items')
                    ->orWhere('setting_key', 'module_custom_pages')
                    ->orWhere('setting_key', 'module_footer_settings')
                    ->orWhere('setting_key', 'module_addons')
                    ->orWhere('setting_key', 'module_contact_us')
                    ->orWhere('setting_key', 'module_languages')
                    ->orWhere('setting_key', 'module_refund_orders')
                    ->orWhere('setting_key', 'module_payment_stripe')
                    ->orWhere('setting_key', 'module_payment_paypal')
                    ->orWhere('setting_key', 'module_pusher')
                    ->orWhere('setting_key', 'module_sms_twilio')
                    ->orWhere('setting_key', 'module_sms_telesign')
                    ->orWhere('setting_key', 'module_mail')
                    ->orWhere('setting_key', 'module_firebase');
            })
            ->update(['setting_group' => 'business_modules']);
    }
};
