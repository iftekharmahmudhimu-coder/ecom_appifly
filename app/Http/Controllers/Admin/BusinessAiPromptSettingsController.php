<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessAiPromptSettingsController extends BusinessSettingsController
{
    public function index()
    {
        return parent::aiPrompt();
    }

    public function update(Request $request): RedirectResponse
    {
        return parent::updateAiPrompt($request);
    }
}

