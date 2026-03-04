<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessSocialLinksSettingsController extends BusinessSettingsController
{
    public function index()
    {
        return parent::socialLinks();
    }

    public function store(Request $request): RedirectResponse
    {
        return parent::socialLinksStore($request);
    }

    public function edit(int $id)
    {
        return parent::socialLinksEdit($id);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        return parent::socialLinksUpdate($request, $id);
    }

    public function destroy(int $id)
    {
        return parent::socialLinksDelete($id);
    }
}

