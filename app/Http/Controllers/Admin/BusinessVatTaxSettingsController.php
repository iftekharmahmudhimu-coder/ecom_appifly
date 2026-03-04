<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessVatTaxSettingsController extends BusinessSettingsController
{
    public function index()
    {
        return parent::vatTax();
    }

    public function store(Request $request): RedirectResponse
    {
        return parent::vatTaxStore($request);
    }

    public function edit(int $id)
    {
        return parent::vatTaxEdit($id);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        return parent::vatTaxUpdate($request, $id);
    }

    public function destroy(int $id)
    {
        return parent::vatTaxDelete($id);
    }
}

