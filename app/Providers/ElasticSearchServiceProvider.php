<?php

namespace App\Providers;

use App\Models\ElasticSearch\Query;
use App\Services\AutocompleteService;
use App\Services\MagentoTranslator;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Exception;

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

        $app->singleton('App\Services\MagentoTranslator', function ($app, ...$params) {
            return new MagentoTranslator();
        });

        $app->singleton('App\Services\AutocompleteService', function ($app) {
            return new AutocompleteService();
        });
    }
}
