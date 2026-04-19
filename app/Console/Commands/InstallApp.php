<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:install')]
#[Description('Command description')]
class InstallApp extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dbPath = config('database.connections.sqlite.database');

        if (!file_exists($dbPath)) {
            touch($dbPath);
            $this->info('SQLite database created.');
        }
        $this->info('Seeding raw customer table...');
        $this->call('db:seed', ['--class' => 'CustomerRawSeeder']);

        $this->info('Running migrations...');
        $this->call('migrate', ['--force' => true]);

        $this->info('Normalizing customers...');
        $this->call('app:normalize-customers');

        $this->info('Done! Visit your app in the browser.');
    }
}
