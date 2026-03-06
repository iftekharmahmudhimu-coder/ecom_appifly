<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessGeneralSettingsController extends BusinessSettingsController
{
    public function index()
    {
        return parent::general();
    }

    public function update(Request $request): RedirectResponse
    {
        return parent::updateGeneral($request);
    }
}

