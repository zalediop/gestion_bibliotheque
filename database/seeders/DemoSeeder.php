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
        $etudiant = User::create([
            'name' => 'Etudiant',
            'email' => 'etudiant1@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'etudiant'
        ]);

      
    }
}
