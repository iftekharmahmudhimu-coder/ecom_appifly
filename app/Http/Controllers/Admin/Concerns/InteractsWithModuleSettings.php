<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\CmsSetting;

trait InteractsWithModuleSettings
{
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
                'setting_group' => 'business_modules',
                'setting_value' => json_encode($value),
                'setting_type' => 'json',
                'description' => $description,
                'is_editable' => true,
            ]
        );
    }
}
