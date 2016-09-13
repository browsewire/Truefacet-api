<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexTierPriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_tier_price', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->default(0);
			$table->smallInteger('customer_group_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_TIER_PRICE_CUSTOMER_GROUP_ID');
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_TIER_PRICE_WEBSITE_ID');
			$table->decimal('min_price', 12, 4)->nullable();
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
		Schema::drop('catalog_product_index_tier_price');
	}

}
