<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayListingProductVariationOptionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_listing_product_variation_option', function(Blueprint $table)
		{
			$table->integer('listing_product_variation_option_id')->unsigned()->primary();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_listing_product_variation_option');
	}

}
