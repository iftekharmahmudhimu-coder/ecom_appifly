<?php

namespace Database\Seeders;

use App\Models\CmsSetting;
use Illuminate\Database\Seeder;

class CmsSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'setting_key' => 'app_name',
                'setting_group' => 'general',
                'setting_value' => 'E-Commerce AppiFly',
                'setting_type' => 'text',
                'description' => 'Application Name',
                'is_editable' => true,
            ],
            [
                'setting_key' => 'app_description',
                'setting_group' => 'general',
                'setting_value' => 'Your e-commerce platform',
                'setting_type' => 'textarea',
                'description' => 'Application Description',
                'is_editable' => true,
            ],
            [
                'setting_key' => 'support_email',
                'setting_group' => 'general',
                'setting_value' => 'support@appifly.com',
                'setting_type' => 'text',
                'description' => 'Support Email Address',
                'is_editable' => true,
            ],
            [
                'setting_key' => 'support_phone',
                'setting_group' => 'general',
                'setting_value' => '+1-800-123-4567',
                'setting_type' => 'text',
                'description' => 'Support Phone Number',
                'is_editable' => true,
            ],
            // Email Settings
            [
                'setting_key' => 'mail_driver',
                'setting_group' => 'email',
                'setting_value' => 'smtp',
                'setting_type' => 'text',
                'description' => 'Mail Driver',
                'is_editable' => true,
            ],
            [
                'setting_key' => 'mail_from_address',
                'setting_group' => 'email',
                'setting_value' => 'noreply@appifly.com',
                'setting_type' => 'text',
                'description' => 'From Address',
                'is_editable' => true,
            ],
            [
                'setting_key' => 'mail_from_name',
                'setting_group' => 'email',
                'setting_value' => 'E-Commerce AppiFly',
                'setting_type' => 'text',
                'description' => 'From Name',
                'is_editable' => true,
            ],
            // System Settings
            [
                'setting_key' => 'items_per_page',
                'setting_group' => 'system',
                'setting_value' => '15',
                'setting_type' => 'number',
                'description' => 'Items Per Page',
                'is_editable' => true,
            ],
            [
                'setting_key' => 'enable_registration',
                'setting_group' => 'system',
                'setting_value' => 'true',
                'setting_type' => 'boolean',
                'description' => 'Enable User Registration',
                'is_editable' => true,
            ],
            [
                'setting_key' => 'maintenance_mode',
                'setting_group' => 'system',
                'setting_value' => 'false',
                'setting_type' => 'boolean',
                'description' => 'Enable Maintenance Mode',
                'is_editable' => true,
            ],
            // Store Settings
            [
                'setting_key' => 'currency',
                'setting_group' => 'store',
                'setting_value' => 'USD',
                'setting_type' => 'text',
                'description' => 'Currency Code',
                'is_editable' => true,
            ],
            [
                'setting_key' => 'currency_symbol',
                'setting_group' => 'store',
                'setting_value' => '$',
                'setting_type' => 'text',
                'description' => 'Currency Symbol',
                'is_editable' => true,
            ],
            [
                'setting_key' => 'tax_percentage',
                'setting_group' => 'store',
                'setting_value' => '0',
                'setting_type' => 'number',
                'description' => 'Tax Percentage',
                'is_editable' => true,
            ],
            [
                'setting_key' => 'free_shipping_threshold',
                'setting_group' => 'store',
                'setting_value' => '100',
                'setting_type' => 'number',
                'description' => 'Free Shipping Threshold Amount',
                'is_editable' => true,
            ],
        ];

        foreach ($settings as $setting) {
            CmsSetting::updateOrCreate(
                ['setting_key' => $setting['setting_key']],
                $setting
            );
        }
    }
}
