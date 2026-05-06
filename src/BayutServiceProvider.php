<?php
namespace Bayut;

use Illuminate\Support\ServiceProvider;

class BayutServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/bayut.php', 'bayut');

        $this->app->singleton('bayut', function () {
            return new Bayut();
        });
    }

    public function boot()
    {
        $this->publishes([
            __DIR__.'/../config/bayut.php' => config_path('bayut.php'),
        ]);
    }
}
