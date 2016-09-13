<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductSuperAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_super_attribute', function(Blueprint $table)
		{
			$table->increments('product_super_attribute_id');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_SUPER_ATTRIBUTE_PRODUCT_ID');
			$table->smallInteger('attribute_id')->unsigned()->default(0);
			$table->smallInteger('position')->unsigned()->default(0);
			$table->unique(['product_id','attribute_id'], 'UNQ_CATALOG_PRODUCT_SUPER_ATTRIBUTE_PRODUCT_ID_ATTRIBUTE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_super_attribute');
	}

}
