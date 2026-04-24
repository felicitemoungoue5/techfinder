<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Utilisateur;

echo "\n=== STATISTIQUES DES UTILISATEURS ===\n";
echo "Total utilisateurs : " . Utilisateur::count() . "\n";
echo "Actifs : " . Utilisateur::where('etat_user', 'actif')->count() . "\n";
echo "Inactifs : " . Utilisateur::where('etat_user', 'inactif')->count() . "\n";
echo "Suspendus : " . Utilisateur::where('etat_user', 'suspendu')->count() . "\n";
echo "\nPar rôle :\n";
echo "- Admins : " . Utilisateur::where('role_user', 'admin')->count() . "\n";
echo "- Techniciens : " . Utilisateur::where('role_user', 'technicien')->count() . "\n";
echo "- Clients : " . Utilisateur::where('role_user', 'client')->count() . "\n";
echo "\nSexe :\n";
echo "- Hommes (M) : " . Utilisateur::where('sexe_user', 'M')->count() . "\n";
echo "- Femmes (F) : " . Utilisateur::where('sexe_user', 'F')->count() . "\n";
echo "\n✓ Base de données remplie avec succès !\n\n";
