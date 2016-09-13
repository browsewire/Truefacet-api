<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexPriceTmpTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_price_tmp', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->default(0);
			$table->smallInteger('customer_group_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_PRICE_TMP_CUSTOMER_GROUP_ID');
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_PRICE_TMP_WEBSITE_ID');
			$table->smallInteger('tax_class_id')->unsigned()->nullable()->default(0);
			$table->decimal('price', 12, 4)->nullable();
			$table->decimal('final_price', 12, 4)->nullable();
			$table->decimal('min_price', 12, 4)->nullable()->index('IDX_CATALOG_PRODUCT_INDEX_PRICE_TMP_MIN_PRICE');
			$table->decimal('max_price', 12, 4)->nullable();
			$table->decimal('tier_price', 12, 4)->nullable();
			$table->decimal('group_price', 12, 4)->nullable();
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
		Schema::drop('catalog_product_index_price_tmp');
	}

}
