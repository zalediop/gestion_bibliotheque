<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Livre;
use App\Models\Emprunt;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run()
    {
        // ADMIN
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // ETUDIANTS
        $etudiant1 = User::create([
            'name' => 'Etudiant 1',
            'email' => 'etudiant1@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'etudiant'
        ]);

        $etudiant2 = User::create([
            'name' => 'Etudiant 2',
            'email' => 'etudiant2@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'etudiant'
        ]);

        // LIVRES
        $livre1 = Livre::create([
            'titre' => 'Laravel pour débutant',
            'auteur' => 'Jean Dupont',
            'categorie' => 'Informatique',
            'isbn' => 'ISBN001',
            'quantite' => 10,
            'disponible' => 10
        ]);

        $livre2 = Livre::create([
            'titre' => 'Base de données MySQL',
            'auteur' => 'Paul Martin',
            'categorie' => 'Informatique',
            'isbn' => 'ISBN002',
            'quantite' => 5,
            'disponible' => 5
        ]);

        // EMPRUNT
        Emprunt::create([
            'user_id' => $etudiant1->id,
            'livre_id' => $livre1->id,
            'date_emprunt' => now(),
            'date_retour_prevue' => now()->addDays(7),
            'statut' => 'emprunte'
        ]);
    }
}
