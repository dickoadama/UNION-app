<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Association;

class AssociationsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Association::create([
            'nom' => 'Association par défaut',
            'description' => 'Association de démonstration pour l\'application UNION',
            'adresse' => '123 Rue de l\'Association',
            'ville' => 'Paris',
            'code_postal' => '75000',
            'telephone' => '0123456789',
            'email' => 'contact@association-defaut.com',
            'date_creation' => '2020-01-01',
            'numero_siret' => '12345678901234',
            'site_web' => 'https://www.association-defaut.com',
            'statut_juridique' => 'Loi 1901',
            'nombre_membres' => 10
        ]);
    }
}
