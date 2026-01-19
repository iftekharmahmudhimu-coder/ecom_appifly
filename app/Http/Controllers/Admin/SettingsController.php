<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Show the admin settings page.
     */
    public function index()
    {
        return view('admin.settings.index');
    }

    /**
     * Update settings.
     */
    public function update(Request $request)
    {
        // Handle settings update
        return redirect()->back()->with('success', 'Settings updated successfully');
    }
}
