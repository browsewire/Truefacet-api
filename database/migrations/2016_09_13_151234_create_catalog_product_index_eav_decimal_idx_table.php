<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexEavDecimalIdxTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_eav_decimal_idx', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_DECIMAL_IDX_ENTITY_ID');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_DECIMAL_IDX_ATTRIBUTE_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_DECIMAL_IDX_STORE_ID');
			$table->decimal('value', 12, 4)->default(0.0000)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_DECIMAL_IDX_VALUE');
			$table->primary(['entity_id','attribute_id','store_id','value']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_index_eav_decimal_idx');
	}

}
