<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductEntityGroupPriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_entity_group_price', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->integer('entity_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_ENTITY_GROUP_PRICE_ENTITY_ID');
			$table->smallInteger('all_groups')->unsigned()->default(1);
			$table->smallInteger('customer_group_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_ENTITY_GROUP_PRICE_CUSTOMER_GROUP_ID');
			$table->decimal('value', 12, 4)->default(0.0000);
			$table->smallInteger('website_id')->unsigned()->index('IDX_CATALOG_PRODUCT_ENTITY_GROUP_PRICE_WEBSITE_ID');
			$table->unique(['entity_id','all_groups','customer_group_id','website_id'], 'CC12C83765B562314470A24F2BDD0F36');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_entity_group_price');
	}

}
