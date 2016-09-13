<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayDictionaryShippingTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_dictionary_shipping', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->string('ebay_id')->index('ebay_id');
			$table->string('title')->index('title');
			$table->string('category')->index('category');
			$table->boolean('is_flat')->default(0)->index('is_flat');
			$table->boolean('is_calculated')->default(0)->index('is_calculated');
			$table->boolean('is_international')->default(0)->index('is_international');
			$table->text('data');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_dictionary_shipping');
	}

}
