<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

$menus = \App\Models\Menu::all();
echo "Total menus: " . count($menus) . "\n\n";
foreach ($menus as $m) {
    echo $m->id . ' | ' . $m->name . ' | ' . $m->route . "\n";
}
