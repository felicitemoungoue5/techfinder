<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Competence;

$count = Competence::count();
echo "Nombre actuel: $count\n";

if ($count > 128) {
    $toDelete = $count - 128;
    echo "Suppression de $toDelete compétences...\n";
    Competence::orderBy('code_comp', 'desc')->limit($toDelete)->delete();
    echo "Fait!\n";
}

echo "Nombre final: " . Competence::count() . "\n";
