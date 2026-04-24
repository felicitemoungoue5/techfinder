<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Utilisateur;
use Illuminate\Support\Facades\DB;

// Compter les utilisateurs existants
$currentCount = Utilisateur::count();
$targetCount = 123;
$usersToCreate = $targetCount - $currentCount;

echo "Utilisateurs existants : " . $currentCount . "\n";
echo "À créer : " . $usersToCreate . "\n";

if ($usersToCreate > 0) {
    // Préparer les données en masse
    $data = [];
    $now = \Carbon\Carbon::now();
    
    for ($i = 1; $i <= $usersToCreate; $i++) {
        $currentNum = $currentCount + $i;
        $data[] = [
            'code_user' => 'U' . str_pad($currentNum, 5, '0', STR_PAD_LEFT),
            'nom_user' => fake()->lastName(),
            'prenom_user' => fake()->firstName(),
            'login_user' => 'user_' . $currentNum . '_' . time() . $i,
            'password_user' => bcrypt('password123'),
            'tel_user' => fake()->phoneNumber(),
            'sexe_user' => fake()->randomElement(['M', 'F']),
            'role_user' => fake()->randomElement(['admin', 'technicien', 'client']),
            'etat_user' => fake()->randomElement(['actif', 'inactif', 'suspendu']),
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }
    
    // Insérer par lots de 50
    $chunks = array_chunk($data, 50);
    foreach ($chunks as $chunk) {
        DB::table('utilisateurs')->insert($chunk);
        echo "✓ " . count($chunk) . " utilisateurs insérés\n";
    }
}

$finalCount = Utilisateur::count();
echo "\n✓✓✓ Total final : " . $finalCount . " utilisateurs\n";
