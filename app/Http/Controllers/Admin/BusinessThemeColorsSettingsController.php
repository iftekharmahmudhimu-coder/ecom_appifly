<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessThemeColorsSettingsController extends BusinessSettingsController
{
    public function index()
    {
        return parent::themeColors();
    }

    public function update(Request $request): RedirectResponse
    {
        return parent::updateThemeColors($request);
    }

    public function paletteStore(Request $request): RedirectResponse
    {
        return parent::themePaletteStore($request);
    }

    public function paletteEdit(int $id)
    {
        return parent::themePaletteEdit($id);
    }

    public function paletteUpdate(Request $request, int $id): RedirectResponse
    {
        return parent::themePaletteUpdate($request, $id);
    }

    public function paletteDelete(int $id)
    {
        return parent::themePaletteDelete($id);
    }
}

