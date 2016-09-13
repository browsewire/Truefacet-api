<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexPriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_price', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->default(0);
			$table->smallInteger('customer_group_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_PRICE_CUSTOMER_GROUP_ID');
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_PRICE_WEBSITE_ID');
			$table->smallInteger('tax_class_id')->unsigned()->nullable()->default(0);
			$table->decimal('price', 12, 4)->nullable();
			$table->decimal('final_price', 12, 4)->nullable();
			$table->decimal('min_price', 12, 4)->nullable()->index('IDX_CATALOG_PRODUCT_INDEX_PRICE_MIN_PRICE');
			$table->decimal('max_price', 12, 4)->nullable();
			$table->decimal('tier_price', 12, 4)->nullable();
			$table->decimal('group_price', 12, 4)->nullable();
			$table->primary(['entity_id','customer_group_id','website_id']);
			$table->index(['website_id','customer_group_id','min_price'], 'IDX_CAT_PRD_IDX_PRICE_WS_ID_CSTR_GROUP_ID_MIN_PRICE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_index_price');
	}

}
