<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproListingProductVariationOptionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_listing_product_variation_option', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('listing_product_variation_id')->unsigned()->index('listing_product_variation_id');
			$table->integer('product_id')->unsigned()->nullable()->index('product_id');
			$table->string('product_type')->index('product_type');
			$table->string('attribute')->index('attribute');
			$table->string('option')->index('option');
			$table->string('component_mode', 10)->nullable()->index('component_mode');
			$table->dateTime('update_date')->nullable();
			$table->dateTime('create_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_listing_product_variation_option');
	}

}
