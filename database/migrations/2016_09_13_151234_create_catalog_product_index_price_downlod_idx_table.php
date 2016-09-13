<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexPriceDownlodIdxTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_price_downlod_idx', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned();
			$table->smallInteger('customer_group_id')->unsigned();
			$table->smallInteger('website_id')->unsigned();
			$table->decimal('min_price', 12, 4)->default(0.0000);
			$table->decimal('max_price', 12, 4)->default(0.0000);
			$table->primary(['entity_id','customer_group_id','website_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_index_price_downlod_idx');
	}

}
