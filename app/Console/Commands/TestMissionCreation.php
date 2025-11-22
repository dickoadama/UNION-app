<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Mission;
use App\Models\User;

class TestMissionCreation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-mission';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tester la création d\'une mission';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Vérifier s'il y a des utilisateurs
        $user = User::first();
        
        if (!$user) {
            $this->error('Aucun utilisateur trouvé. Veuillez créer un utilisateur d\'abord.');
            return Command::FAILURE;
        }
        
        // Créer une mission de test
        $mission = Mission::create([
            'user_id' => $user->id,
            'titre' => 'Mission de test',
            'description' => 'Ceci est une mission de test',
            'date_debut' => now(),
            'statut' => 'en_attente'
        ]);
        
        $this->info('Mission créée avec succès:');
        $this->info('ID: ' . $mission->id);
        $this->info('Titre: ' . $mission->titre);
        
        return Command::SUCCESS;
    }
}
