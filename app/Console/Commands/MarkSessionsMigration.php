<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MarkSessionsMigration extends Command
{
    protected $signature = 'migrate:mark-sessions';
    protected $description = 'Mark sessions migration as completed';

    public function handle()
    {
        try {
            DB::table('migrations')->insert([
                'migration' => '2026_03_06_172315_create_sessions_table',
                'batch' => 1,
            ]);
            $this->info('Sessions migration marked as completed');
        } catch (\Exception $e) {
            $this->info('Migration already marked or error: ' . $e->getMessage());
        }
    }
}
