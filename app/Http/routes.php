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

$apiPrefix = 'api';

/**
 * Search/Autocomplete
 */
$namespace = 'ElasticSearch';
Route::get("/$apiPrefix/search/autocomplete", "$namespace\\AutocompleteController@autocomplete");

/**
 * Search/Models/Products
 */
$namespace = 'Models\\Products';
$modelName = 'products';
Route::get("/$apiPrefix/$modelName/search", "$namespace\\ProductsSearchController@search");
// Route::resource("/$apiPrefix/$modelName", "$namespace\\ProductsController", ['only' => [ 'index', 'show' ]]);

