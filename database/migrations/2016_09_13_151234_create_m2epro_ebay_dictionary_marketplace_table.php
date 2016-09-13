<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayDictionaryMarketplaceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_dictionary_marketplace', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->integer('client_categories_version')->unsigned()->nullable();
			$table->integer('server_categories_version')->unsigned()->nullable();
			$table->text('dispatch');
			$table->text('packages');
			$table->text('return_policy');
			$table->text('listing_features');
			$table->text('payments');
			$table->text('shipping_locations');
			$table->text('shipping_locations_exclude');
			$table->text('categories_features_defaults');
			$table->text('tax_categories');
			$table->text('charities');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_dictionary_marketplace');
	}

}
