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
 * Models/Products
 */
$namespace = 'Models\\Products';
$resourceName = 'products';
Route::get("/$apiPrefix/$resourceName/search", "$namespace\\ProductsSearchController@search");
// Route::resource("/$apiPrefix/$modelName", "$namespace\\ProductsController", ['only' => [ 'index', 'show' ]]);

/**
 * Models/TradeIns
 */
$namespace = 'Models\\TradeIns';
$resourceName = 'trades';

// Statuses
Route::resource("/$apiPrefix/$resourceName/statuses", "$namespace\\StatusesController", ['only' => [ 'store' ]]);
Route::resource("/$apiPrefix/$resourceName/statuses/types", "$namespace\\StatusesController@getAllStatusTypes");
Route::post("/$apiPrefix/$resourceName/statuses/{statusId}/update", "$namespace\\StatusesController@update");

// Send trade emails
Route::post("/$apiPrefix/$resourceName/sendEmail", "$namespace\\TradesEmailController@sendEmail");

// Trade actions
Route::post("/$apiPrefix/$resourceName/{tradeRequestId}/update", "$namespace\\TradesController@update");
Route::post("/$apiPrefix/$resourceName/add_truefacet_item", "$namespace\\TradesController@addTrueFacetItem");

// Read-only resources
Route::resource("/$apiPrefix/$resourceName", "$namespace\\TradesController", ['only' => [ 'index', 'show' ]]);

/**
 * ZipCodes
 */
$namespace = 'Models\\ZipCodes';
$resourceName = 'zip_code';

Route::get("/$apiPrefix/$resourceName/{zipCode}", "$namespace\\ZipCodeController@getZipCode", ['only' => [ 'show' ]]);
