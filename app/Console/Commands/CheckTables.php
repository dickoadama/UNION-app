<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vérifier l\'existence des tables';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $tables = ['users', 'associations', 'roles', 'role_user', 'user_missions', 'user_cotisations', 'user_activites'];
        
        foreach ($tables as $table) {
            try {
                DB::select("SELECT 1 FROM {$table} LIMIT 1");
                $this->info("Table '{$table}' existe");
            } catch (\Exception $e) {
                $this->error("Table '{$table}' n'existe pas: " . $e->getMessage());
            }
        }
        
        return Command::SUCCESS;
    }
}
