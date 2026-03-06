<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\CmsSetting;

trait InteractsWithModuleSettings
{
    protected const THIRD_PARTY_MODULE_KEYS = [
        'module_pusher',
        'module_mail',
        'module_firebase',
    ];

    protected function getSettingArray(string $key, array $default = []): array
    {
        $value = CmsSetting::get_setting($key, $default);

        return is_array($value) ? $value : $default;
    }

    protected function putSettingArray(string $key, array $value, ?string $description = null): void
    {
        CmsSetting::updateOrCreate(
            ['setting_key' => $key],
            [
                'setting_group' => $this->resolveSettingGroup($key),
                'setting_value' => json_encode($value),
                'setting_type' => 'json',
                'description' => $description,
                'is_editable' => true,
            ]
        );
    }

    protected function resolveSettingGroup(string $key): string
    {
        if (
            str_starts_with($key, 'module_payment_')
            || str_starts_with($key, 'module_sms_')
            || in_array($key, self::THIRD_PARTY_MODULE_KEYS, true)
        ) {
            return 'third-party-module';
        }

        return 'cms-modules';
    }
}
