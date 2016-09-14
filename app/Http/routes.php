<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

Route::get('/', 'WelcomeController@index');

Route::get('home', 'HomeController@index');

Route::controllers([
	'auth' => 'Auth\AuthController',
	'password' => 'Auth\PasswordController',
]);

$apiPrefix = 'api';


/**
 * Products
 */
$namespace = 'Models\\Products';
$modelName = 'products';
Route::get("/$apiPrefix/$modelName/search", "$namespace\\ProductsSearchController@search");
Route::resource("/$apiPrefix/$modelName", "$namespace\\ProductsController", ['only' => [ 'index', 'show' ]]);

/**
 * Tags
 */
$namespace = 'Models\\Tags';
$modelName = 'tags';
Route::get("/$apiPrefix/$modelName/search", "$namespace\\TagsSearchController@search");
Route::resource("/$apiPrefix/$modelName", "$namespace\\TagsController", ['only' => [ 'index', 'show' ]]);

/**
 * Search
 */

$namespace = 'ElasticSearch';
Route::get("/$apiPrefix/query", "$namespace\\ElasticSearchController@query");
