<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductOptionTypePriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_option_type_price', function(Blueprint $table)
		{
			$table->increments('option_type_price_id');
			$table->integer('option_type_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_OPTION_TYPE_PRICE_OPTION_TYPE_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_OPTION_TYPE_PRICE_STORE_ID');
			$table->decimal('price', 12, 4)->default(0.0000);
			$table->string('price_type', 7)->default('fixed');
			$table->unique(['option_type_id','store_id'], 'UNQ_CATALOG_PRODUCT_OPTION_TYPE_PRICE_OPTION_TYPE_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_option_type_price');
	}

}
