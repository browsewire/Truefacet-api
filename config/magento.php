<?php

return [

	/*
	|--------------------------------------------------------------------------
	| Magento Public URL
	|--------------------------------------------------------------------------
	|
	| This address is used to connect to Magento for proxied (or otherwise)
	| API calls, in addition to authentication calls
	|
	| Host should contain the protocol (e.g., "http://www.example.org")
	|
	*/

	'host' => env('MAGENTO_HOST', 'http://localhost'),

];
