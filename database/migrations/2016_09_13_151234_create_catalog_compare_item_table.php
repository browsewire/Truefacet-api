<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogCompareItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_compare_item', function(Blueprint $table)
		{
			$table->increments('catalog_compare_item_id');
			$table->integer('visitor_id')->unsigned()->default(0);
			$table->integer('customer_id')->unsigned()->nullable()->index('IDX_CATALOG_COMPARE_ITEM_CUSTOMER_ID');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_CATALOG_COMPARE_ITEM_PRODUCT_ID');
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_CATALOG_COMPARE_ITEM_STORE_ID');
			$table->index(['visitor_id','product_id'], 'IDX_CATALOG_COMPARE_ITEM_VISITOR_ID_PRODUCT_ID');
			$table->index(['customer_id','product_id'], 'IDX_CATALOG_COMPARE_ITEM_CUSTOMER_ID_PRODUCT_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_compare_item');
	}

}
