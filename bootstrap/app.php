<?php

/*
|--------------------------------------------------------------------------
| Create The Application
|--------------------------------------------------------------------------
|
| The first thing we will do is create a new Laravel application instance
| which serves as the "glue" for all the components of Laravel, and is
| the IoC container for the system binding all of the various parts.
|
*/

$app = new Illuminate\Foundation\Application(
	realpath(__DIR__.'/../')
);

/*
|--------------------------------------------------------------------------
| Bind Important Interfaces
|--------------------------------------------------------------------------
|
| Next, we need to bind some important interfaces into the container so
| we will be able to resolve them when needed. The kernels serve the
| incoming requests to this application from both the web and CLI.
|
*/

$app->singleton(
	'Illuminate\Contracts\Http\Kernel',
	'App\Http\Kernel'
);

$app->singleton(
	'Illuminate\Contracts\Console\Kernel',
	'App\Console\Kernel'
);

$app->singleton(
	'Illuminate\Contracts\Debug\ExceptionHandler',
	'App\Exceptions\Handler'
);


/*
|--------------------------------------------------------------------------
| Load Environment File on Startup
|--------------------------------------------------------------------------
|
| This will determine, which environment will be loaded for our application.
|
*/
$app->beforeBootstrapping(
    'Illuminate\Foundation\Bootstrap\DetectEnvironment',
    function($app) {
        $envPath = __DIR__.'/../';

        if ($environmentName = $app->detectEnvironment(function () {})) {
            putenv('APP_ENV='.$environmentName);
        }
        else{
            // Try to get the main environment name from '.env'. That file is only expected to have APP_ENV set
            // If the .env file doesn't exist, default to production
            try{
                Dotenv::load($envPath, $app->environmentFile());
                $environmentName = getenv('APP_ENV');
            }
            catch (InvalidArgumentException $e){
                $environmentName = 'production';
            }
        }

        // Sets Application's '.env' file to '.env.$environmentName'
        $envFileName = $app->environmentFile() . '.' . $environmentName;
        if (file_exists($envPath.$envFileName)){
            // Make dotenv mutable, then immediately immutable, so that '.env.{{environment}}' will always override
            // anything in '.env' (with no environment name)
            Dotenv::makeMutable();
            Dotenv::load(__DIR__ . '/../', $envFileName);
            $app->loadEnvironmentFrom($envFileName); // This sets $app's 'environmentFile' property
            Dotenv::makeImmutable();
        }
    }
);


/*
|--------------------------------------------------------------------------
| Return The Application
|--------------------------------------------------------------------------
|
| This script returns the application instance. The instance is given to
| the calling script so we can separate the building of the instances
| from the actual running of the application and sending responses.
|
*/

return $app;
