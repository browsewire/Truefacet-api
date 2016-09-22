<?php

/*
|--------------------------------------------------------------------------
| Detect The Application Environment
|--------------------------------------------------------------------------
|
| Modified version from:
|   http://developers.ph/laravel-framework/laravel-5/how-to-setup-multiple-environment-for-laravel-5-developers-way/
|
| The environment is loaded from `.env.{{{environmentName}}}`. If the file
| doesn't exist, then it just takes the values within `.env`. Defaults
| to the environment, 'production'.
|
*/
$env = $app->detectEnvironment(function() use ($app){
    $envPath = __DIR__.'/../';

    $environmentName = getenv('APP_ENV');
    if(!$environmentName){
        // If the .env file doesn't exist, default to production
        try{
            Dotenv::load($envPath, $app->environmentFile());
            $environmentName = getenv('APP_ENV');
        }
        catch (InvalidArgumentException $e){
            $environmentName = 'production';
        }
    }

    if($environmentName === 'production'){
        // Base Laravel install will handle it from here
        return;
    }
    else{
        // Sets Application's '.env' file to '.env.$environmentName'
        $envFileName = $app->environmentFile() . '.' . $environmentName;
        if (file_exists($envPath.$envFileName)){
            Dotenv::load(__DIR__ . '/../', $envFileName);
            $app->loadEnvironmentFrom($envFileName); // This sets $app's 'environmentFile' property
        }
    }
});