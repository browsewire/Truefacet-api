<?php

namespace App\Providers;

use App\Services\ElasticSearchManager;
use App\Services\MagentoTranslator;
use Illuminate\Support\ServiceProvider;

class ElasticSearchServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        $app = $this->app;

        $app->singleton('App\Services\ElasticSearchManager', function ($app) {
            return new ElasticSearchManager();
        });

        $app->singleton('App\Services\MagentoTranslator', function ($app) {
            return new MagentoTranslator();
        });
    }
}
