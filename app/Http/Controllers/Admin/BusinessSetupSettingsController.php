<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessSetupSettingsController extends BusinessSettingsController
{
    public function index()
    {
        return parent::setup();
    }

    public function update(Request $request): RedirectResponse
    {
        return parent::updateSetup($request);
    }
}

