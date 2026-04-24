<?php

namespace Database\Seeders;

use App\Models\Utilisateur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UtilisateurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer 123 utilisateurs
        for ($i = 1; $i <= 123; $i++) {
            Utilisateur::create([
                'code_user' => 'USR' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'nom_user' => fake()->lastName(),
                'prenom_user' => fake()->firstName(),
                'login_user' => 'user' . $i,
                'password_user' => bcrypt('password123'),
                'tel_user' => fake()->phoneNumber(),
                'sexe_user' => fake()->randomElement(['M', 'F']),
                'role_user' => fake()->randomElement(['admin', 'technicien', 'client']),
                'etat_user' => fake()->randomElement(['actif', 'inactif', 'suspendu']),
            ]);
        }
        
        $this->command->info('123 utilisateurs créés avec succès !');
    }
}
