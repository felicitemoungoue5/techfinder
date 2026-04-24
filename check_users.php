<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$count = \App\Models\Utilisateur::count();
echo "Total utilisateurs : " . $count . "\n";

if ($count > 0) {
    echo "Premier utilisateur : " . \App\Models\Utilisateur::first()->nom_user . "\n";
}
