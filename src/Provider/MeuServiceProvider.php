<?php

namespace Haridas\Menu\Provider;

use Haridas\Menu\Console\Commands\InstallMenuCommand;
use Illuminate\Support\ServiceProvider;

class MeuServiceProvider extends ServiceProvider
{
    public function boot(): void
    {

        $this->mergeConfigFrom(__DIR__ . '/../config/menu.php', 'menu');
        $this->app->singleton('menu-service', function () {
            return new \Haridas\Menu\Services\MenuService();
        });
    }

    public function register(): void
    {
        $this->publishes([
            __DIR__ . '/../config/menu.php' => config_path('menu.php'),
        ], 'menu-config');

        // public migration file
        $this->publishes([
            __DIR__ . '/../database/migrations/create_menus_table.php' =>
            database_path('migrations/' . date('Y_m_d_His') . '_create_menus_table.php'),
        ], 'menu-migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([
                InstallMenuCommand::class
            ]);
        }
    }

    protected function vendorPublish(): void
    {
        // Example for asset publishing (uncomment and customize if needed)
        /*
        $this->publishes([
            __DIR__ . '/../resources/assets/js' => public_path('vendor/haridas/js'),
        ], 'haridas-assets');
        */
    }
}
