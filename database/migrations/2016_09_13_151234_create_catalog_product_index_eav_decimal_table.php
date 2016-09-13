<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexEavDecimalTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_eav_decimal', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_DECIMAL_ENTITY_ID');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_DECIMAL_ATTRIBUTE_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_DECIMAL_STORE_ID');
			$table->decimal('value', 12, 4)->default(0.0000)->index('IDX_CATALOG_PRODUCT_INDEX_EAV_DECIMAL_VALUE');
			$table->primary(['entity_id','attribute_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_index_eav_decimal');
	}

}
