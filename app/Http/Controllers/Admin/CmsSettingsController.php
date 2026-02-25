<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsSetting;
use Illuminate\Http\Request;

class CmsSettingsController extends Controller
{
    /**
     * Display a listing of the CMS settings.
     */
    public function index()
    {
        $settings = CmsSetting::all()->groupBy('setting_group');
        return view('admin.cms_settings.index', compact('settings'));
    }

    /**
     * Show the form for editing the specified setting.
     */
    public function edit($group = 'general')
    {
        $settings = CmsSetting::where('setting_group', $group)->get();
        $groups = CmsSetting::distinct()->pluck('setting_group');
        return view('admin.cms_settings.edit', compact('settings', 'groups', 'group'));
    }

    /**
     * Update the specified settings in storage.
     */
    public function update(Request $request, $group = 'general')
    {
        $settings = CmsSetting::where('setting_group', $group)->get();

        foreach ($settings as $setting) {
            if ($setting->is_editable && $request->has($setting->setting_key)) {
                $value = $request->input($setting->setting_key);

                if ($setting->setting_type === 'boolean') {
                    $value = $value ? 'true' : 'false';
                } elseif ($setting->setting_type === 'json') {
                    if (is_array($value)) {
                        $value = json_encode($value);
                    }
                }

                $setting->update([
                    'setting_value' => $value,
                ]);
            }
        }

        return redirect()->route('admin.cms_settings.edit', $group)
            ->with('success', 'Settings updated successfully.');
    }

    /**
     * Get a specific setting value
     */
    public function get_setting($key)
    {
        $setting = CmsSetting::get_setting($key);
        return response()->json(['value' => $setting]);
    }

    /**
     * Get all settings by group
     */
    public function get_group_settings($group)
    {
        $settings = CmsSetting::where('setting_group', $group)->get();
        return response()->json($settings);
    }
}

