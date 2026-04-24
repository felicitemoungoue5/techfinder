<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Utilisateur;

// Compter les utilisateurs existants
$currentCount = Utilisateur::count();
$targetCount = 123;
$usersToCreate = $targetCount - $currentCount;

echo "Utilisateurs existants : " . $currentCount . "\n";
echo "À créer : " . $usersToCreate . "\n";

// Créer les utilisateurs manquants
for ($i = 1; $i <= $usersToCreate; $i++) {
    $currentNum = $currentCount + $i;
    try {
        Utilisateur::create([
            'code_user' => 'U' . str_pad($currentNum, 5, '0', STR_PAD_LEFT),
            'nom_user' => fake()->lastName(),
            'prenom_user' => fake()->firstName(),
            'login_user' => 'user' . $currentNum . '_' . uniqid(),
            'password_user' => bcrypt('password123'),
            'tel_user' => fake()->phoneNumber(),
            'sexe_user' => fake()->randomElement(['M', 'F']),
            'role_user' => fake()->randomElement(['admin', 'technicien', 'client']),
            'etat_user' => fake()->randomElement(['actif', 'inactif', 'suspendu']),
        ]);
    } catch (\Exception $e) {
        echo "Erreur lors de la création de l'utilisateur $currentNum : " . $e->getMessage() . "\n";
    }
}

$finalCount = Utilisateur::count();
echo "✓ Total final : " . $finalCount . " utilisateurs\n";

