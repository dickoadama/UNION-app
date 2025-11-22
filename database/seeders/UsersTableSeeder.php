<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Association;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Récupérer l'association par défaut
        $association = Association::first();
        
        // Créer un utilisateur admin
        $admin = User::create([
            'nom' => 'Admin',
            'prenom' => 'Super',
            'email' => 'admin@union.com',
            'password' => Hash::make('password'),
            'telephone' => '0123456789',
            'date_naissance' => '1980-01-01',
            'adresse' => '123 Rue de l\'Admin',
            'ville' => 'Paris',
            'code_postal' => '75000',
            'fonction' => 'Administrateur',
            'association_id' => $association ? $association->id : 1
        ]);
        
        // Assigner le rôle admin
        $adminRole = Role::where('nom', 'admin')->first();
        if ($adminRole) {
            $admin->roles()->attach($adminRole->id);
        }
        
        // Créer un utilisateur standard
        $user = User::create([
            'nom' => 'User',
            'prenom' => 'Standard',
            'email' => 'user@union.com',
            'password' => Hash::make('password'),
            'telephone' => '0123456790',
            'date_naissance' => '1990-01-01',
            'adresse' => '124 Rue de l\'User',
            'ville' => 'Lyon',
            'code_postal' => '69000',
            'fonction' => 'Membre',
            'association_id' => $association ? $association->id : 1
        ]);
        
        // Assigner le rôle user
        $userRole = Role::where('nom', 'user')->first();
        if ($userRole) {
            $user->roles()->attach($userRole->id);
        }
    }
}
