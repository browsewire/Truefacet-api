<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductOptionTypeValueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_option_type_value', function(Blueprint $table)
		{
			$table->increments('option_type_id');
			$table->integer('option_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_OPTION_TYPE_VALUE_OPTION_ID');
			$table->string('sku', 64)->nullable();
			$table->integer('sort_order')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_option_type_value');
	}

}
