<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessCurrencySettingsController extends BusinessSettingsController
{
    public function index()
    {
        return parent::currencyIndex();
    }

    public function create()
    {
        return parent::currencyCreate();
    }

    public function store(Request $request): RedirectResponse
    {
        return parent::currencyStore($request);
    }

    public function edit(int $id)
    {
        return parent::currencyEdit($id);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        return parent::currencyUpdate($request, $id);
    }

    public function destroy(int $id)
    {
        return parent::currencyDelete($id);
    }
}

