<?php

namespace Haridas\Menu\Console;

use Illuminate\Console\Command;

class InstallMenuCommand extends Command
{
    protected $signature = 'menu:install';
    protected $description = 'Install Menu package (publish config + create table)';

    public function handle()
    {
        $this->info('🚀 Installing Menu Package...');
        // Publish config
        $this->call('vendor:publish', [
            '--tag' => 'menu-config',
        ]);
        $this->info('2/1:✔ menu configuration file created.');
        $this->call('vendor:publish', [
            '--tag' => 'menu-migrations',
        ]);
        $this->info('✔ 2/2: Menu tables created successfully.');
        // Run migration
        // $this->call('migrate');
    }
}
