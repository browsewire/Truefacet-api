<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexEavTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_eav', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_ENTITY_ID');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_ATTRIBUTE_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_STORE_ID');
			$table->integer('value')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_VALUE');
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
		Schema::drop('catalog_product_index_eav');
	}

}
