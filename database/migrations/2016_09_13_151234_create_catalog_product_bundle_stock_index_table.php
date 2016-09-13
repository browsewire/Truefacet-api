<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductBundleStockIndexTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_bundle_stock_index', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned();
			$table->smallInteger('website_id')->unsigned();
			$table->smallInteger('stock_id')->unsigned();
			$table->integer('option_id')->unsigned()->default(0);
			$table->smallInteger('stock_status')->nullable()->default(0);
			$table->primary(['entity_id','stock_id','website_id','option_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_bundle_stock_index');
	}

}
