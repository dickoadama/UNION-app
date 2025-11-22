<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Association;

class AssociationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Créer quelques associations de test
        Association::create([
            'nom' => 'Association des Développeurs',
            'description' => 'Association pour les développeurs passionnés',
            'adresse' => '123 Rue des Développeurs',
            'ville' => 'Paris',
            'code_postal' => '75001',
            'telephone' => '0123456789',
            'email' => 'contact@dev-assoc.fr'
        ]);
        
        Association::create([
            'nom' => 'Club des Innovateurs',
            'description' => 'Club pour les innovateurs et entrepreneurs',
            'adresse' => '456 Avenue de l\'Innovation',
            'ville' => 'Lyon',
            'code_postal' => '69001',
            'telephone' => '0987654321',
            'email' => 'info@innovateurs.fr'
        ]);
    }
}
