<?php

namespace Oran\Admin;

use Illuminate\Support\ServiceProvider;

class OranServiceProvider extends ServiceProvider
{
   
    public function register(): void
    {
       $this->publishes([
            __DIR__.'/../config/oran.php' => config_path('oran.php'),
        ], 'oran-config');

        $this->mergeConfigFrom(
            __DIR__.'/../config/oran.php', 'oran'
        );
    }
   
    public function boot(): void
    {
         $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

           $this->commands([
            \Oran\Admin\Commands\MakePanelCommand::class,
            \Oran\Admin\Commands\MakeCrudCommand::class,
            \Oran\Admin\Commands\CreateUser::class,
            \Oran\Admin\Commands\InstallorCommand::class,
        ]);
    }
}