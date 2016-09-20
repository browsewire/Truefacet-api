<?php

namespace App\Providers;

use App\Models\ElasticSearch\Query;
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

        $app->singleton('App\Services\MagentoTranslator', function ($app, array $params) {
            if(!$params){
                throw new Exception('Parameter required to create App\Services\MagentoTranslator');
            }

            $builder = $params[0];
            if(!($builder instanceof Query)){
                throw new Exception('First parameter must be an instance of '.get_class(new Query()));
            }

            return new MagentoTranslator($builder);
        });
    }
}
