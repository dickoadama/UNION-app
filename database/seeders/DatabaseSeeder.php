<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Exécuter les seeders dans l'ordre approprié
        $this->call([
            AssociationsTableSeeder::class,
            RolesTableSeeder::class,
            UsersTableSeeder::class,
            SuperAdminSeeder::class,
        ]);
    }
}
