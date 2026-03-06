<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessVerificationSettingsController extends BusinessSettingsController
{
    public function index()
    {
        return parent::verification();
    }

    public function update(Request $request): RedirectResponse
    {
        return parent::updateVerification($request);
    }
}

