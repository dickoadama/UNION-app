<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Association;

class ShowAssociations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:show-associations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Afficher les associations existantes';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $associations = Association::all();
        
        if ($associations->isEmpty()) {
            $this->info('Aucune association trouvée.');
            return Command::SUCCESS;
        }
        
        $this->info('Associations existantes:');
        $this->table(
            ['ID', 'Nom', 'Email'],
            $associations->map(function ($association) {
                return [
                    $association->id,
                    $association->nom,
                    $association->email,
                ];
            })
        );
        
        return Command::SUCCESS;
    }
}
