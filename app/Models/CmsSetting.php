<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CmsSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'setting_key',
        'setting_group',
        'setting_value',
        'setting_type',
        'description',
        'is_editable',
    ];

    protected $casts = [
        'is_editable' => 'boolean',
    ];

    public static function get_setting($key, $default = null)
    {
        $setting = self::where('setting_key', $key)->first();

        if (!$setting) {
            return $default;
        }

        if ($setting->setting_type === 'json') {
            return json_decode($setting->setting_value, true);
        } elseif ($setting->setting_type === 'boolean') {
            return $setting->setting_value === 'true' || $setting->setting_value === '1';
        } elseif ($setting->setting_type === 'number') {
            return is_numeric($setting->setting_value) ? $setting->setting_value : $default;
        }

        return $setting->setting_value;
    }

    public static function set_setting($key, $value, $group = 'general', $type = 'text')
    {
        return self::updateOrCreate(
            ['setting_key' => $key],
            [
                'setting_group' => $group,
                'setting_value' => is_array($value) ? json_encode($value) : $value,
                'setting_type' => $type,
            ]
        );
    }

    public function getValueAttribute()
    {
        if ($this->setting_type === 'json') {
            return json_decode($this->setting_value, true);
        } elseif ($this->setting_type === 'boolean') {
            return $this->setting_value === 'true' || $this->setting_value === '1';
        }

        return $this->setting_value;
    }
}
