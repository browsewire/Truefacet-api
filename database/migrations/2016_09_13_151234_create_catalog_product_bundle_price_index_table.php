<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductBundlePriceIndexTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_bundle_price_index', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned();
			$table->smallInteger('website_id')->unsigned()->index('IDX_CATALOG_PRODUCT_BUNDLE_PRICE_INDEX_WEBSITE_ID');
			$table->smallInteger('customer_group_id')->unsigned()->index('IDX_CATALOG_PRODUCT_BUNDLE_PRICE_INDEX_CUSTOMER_GROUP_ID');
			$table->decimal('min_price', 12, 4);
			$table->decimal('max_price', 12, 4);
			$table->primary(['entity_id','website_id','customer_group_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_bundle_price_index');
	}

}
