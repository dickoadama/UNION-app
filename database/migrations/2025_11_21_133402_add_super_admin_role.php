<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Vérifier si le rôle super admin existe déjà
        if (!DB::table('roles')->where('nom', 'super_admin')->exists()) {
            DB::table('roles')->insert([
                'nom' => 'super_admin',
                'description' => 'Super administrateur avec contrôle total sur l\'application',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Supprimer le rôle super admin si nécessaire
        DB::table('roles')->where('nom', 'super_admin')->delete();
    }
};
