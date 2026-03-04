<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessTicketIssueTypesSettingsController extends BusinessSettingsController
{
    public function index()
    {
        return parent::ticketIssueTypes();
    }

    public function store(Request $request): RedirectResponse
    {
        return parent::ticketIssueTypesStore($request);
    }

    public function edit(int $id)
    {
        return parent::ticketIssueTypesEdit($id);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        return parent::ticketIssueTypesUpdate($request, $id);
    }

    public function destroy(int $id)
    {
        return parent::ticketIssueTypesDelete($id);
    }
}

