<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogCategoryProductTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_category_product', function(Blueprint $table)
		{
			$table->integer('category_id')->unsigned()->default(0);
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_CATALOG_CATEGORY_PRODUCT_PRODUCT_ID');
			$table->integer('position')->default(0);
			$table->primary(['category_id','product_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_category_product');
	}

}
