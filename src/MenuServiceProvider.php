<?php

namespace Haridas\Menu;

use Illuminate\Support\ServiceProvider;
use Haridas\Menu\Console\InstallMenuCommand;

class MenuServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/config/menu.php', 'menu');
        $this->app->singleton('menu-service', function () {
            return new \Haridas\Menu\Services\MenuService();
        });
    }

    public function boot()
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/config/menu.php' => config_path('menu.php'),
        ], 'menu-config');
        // public migrateion file
        $this->publishes([
            __DIR__ . '/database/migrations/create_menus_table.php.stub' =>
            database_path('migrations/' . date('Y_m_d_His') . '_create_menus_table.php'),
        ], 'menu-migrations');

        // Load migrations
        // $this->loadMigrationsFrom(__DIR__ . '/database/migrations');

        // Register install command
        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallMenuCommand::class
            ]);
        }
    }
}
