<?php

namespace App\Providers;

use App\Services\Magento\MagentoClientService;
use App\Services\Magento\MagentoLookupService;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;

class MagentoServiceProvider extends ServiceProvider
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

        $app->singleton('App\Services\Magento\MagentoLookupService', function ($app, ...$params) {
            return new MagentoLookupService();
        });

        $app->singleton('App\Services\Magento\MagentoClientService', function ($app) {
            $magentoHost = config('magento.host');
            $guzzleClient = new Client([
                'base_uri' => $magentoHost,

                // Timeout if the client fails to connect to the server in `n` seconds. Type: float
                'timeout' => 5.0,

                'headers' => [
                    'User-Agent' => MagentoClientService::USER_AGENT,
                ],
            ]);

            return new MagentoClientService($guzzleClient);
        });
    }
}
