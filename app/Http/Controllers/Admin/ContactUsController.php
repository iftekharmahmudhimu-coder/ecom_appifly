<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    use InteractsWithModuleSettings;

    public function index()
    {
        return view('admin.contact_us.index', [
            'contact' => $this->getSettingArray('module_contact_us', ['phone' => '', 'whatsapp' => '', 'messenger' => '', 'email' => '']),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'messenger' => ['nullable', 'url'],
            'email' => ['nullable', 'email', 'max:190'],
        ]);

        $this->putSettingArray('module_contact_us', $validated, 'Contact information');

        return back()->with('success', 'Contact info updated.');
    }
}

