<?php

namespace App\Providers;

use App\Services\ElasticSearch\AutocompleteService;
use App\Services\ElasticSearch\MagentoTranslator;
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

        $app->singleton('App\Services\ElasticSearch\MagentoTranslator', function ($app, ...$params) {
            return new MagentoTranslator();
        });

        $app->singleton('App\Services\ElasticSearch\AutocompleteService', function ($app) {
            return new AutocompleteService();
        });
    }
}
