<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexEavTmpTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_eav_tmp', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_TMP_ENTITY_ID');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_TMP_ATTRIBUTE_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_TMP_STORE_ID');
			$table->integer('value')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_TMP_VALUE');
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
		Schema::drop('catalog_product_index_eav_tmp');
	}

}
