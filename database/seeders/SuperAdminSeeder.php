<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Créer un utilisateur super admin par défaut
        $superAdmin = User::create([
            'nom' => 'Admin',
            'prenom' => 'Super',
            'email' => 'dickoadama08@gmail.com',
            'password' => Hash::make('2250767294255'),
            'telephone' => '2250767294255',
            'date_naissance' => '1985-06-15',
            'adresse' => '123 Avenue des Administrateurs',
            'ville' => 'Abidjan',
            'code_postal' => '01 BP 1234',
            'fonction' => 'Super Administrateur',
            'association_id' => 1
        ]);

        // Assigner le rôle super admin
        $superAdminRole = Role::where('nom', 'super_admin')->first();
        if ($superAdminRole) {
            $superAdmin->roles()->attach($superAdminRole->id);
        }
    }
}
