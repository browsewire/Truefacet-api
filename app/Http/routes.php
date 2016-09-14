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

/**
 * Products
 */
Route::resource('/api/product/search', 'ProductSearchController', ['only' => [ 'index', 'show' ]]);
Route::resource('/api/products', 'ProductsController', ['only' => [ 'index', 'show' ]]);

/**
 * Tags
 */
Route::resource('/api/tags/search', 'TagsSearchController', ['only' => [ 'index', 'show' ]]);
Route::resource('/api/tags', 'TagsController', ['only' => [ 'index', 'show' ]]);

