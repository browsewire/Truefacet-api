<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductBundleOptionValueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_bundle_option_value', function(Blueprint $table)
		{
			$table->increments('value_id');
			$table->integer('option_id')->unsigned();
			$table->smallInteger('store_id')->unsigned();
			$table->string('title')->nullable();
			$table->unique(['option_id','store_id'], 'UNQ_CATALOG_PRODUCT_BUNDLE_OPTION_VALUE_OPTION_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_bundle_option_value');
	}

}
