<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexGroupPriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_group_price', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned();
			$table->smallInteger('customer_group_id')->unsigned()->index('IDX_CATALOG_PRODUCT_INDEX_GROUP_PRICE_CUSTOMER_GROUP_ID');
			$table->smallInteger('website_id')->unsigned()->index('IDX_CATALOG_PRODUCT_INDEX_GROUP_PRICE_WEBSITE_ID');
			$table->decimal('price', 12, 4)->nullable();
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
		Schema::drop('catalog_product_index_group_price');
	}

}
