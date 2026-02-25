<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithModuleSettings;
use App\Http\Controllers\Controller;

class FooterBuilderController extends Controller
{
    use InteractsWithModuleSettings;

    public function index()
    {
        return view('admin.footer_builder.index', [
            'menus' => $this->getSettingArray('module_menu_items', []),
            'pages' => $this->getSettingArray('module_custom_pages', []),
        ]);
    }
}

