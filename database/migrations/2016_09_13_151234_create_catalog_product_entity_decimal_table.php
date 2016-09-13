<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductEntityDecimalTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_entity_decimal', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned();
			$table->smallInteger('attribute_id')->unsigned()->index('IDX_CATALOG_PRODUCT_ENTITY_DECIMAL_ATTRIBUTE_ID');
			$table->smallInteger('store_id')->unsigned()->index('IDX_CATALOG_PRODUCT_ENTITY_DECIMAL_STORE_ID');
			$table->integer('entity_id')->unsigned()->index('IDX_CATALOG_PRODUCT_ENTITY_DECIMAL_ENTITY_ID');
			$table->decimal('value', 12, 4)->nullable();
			$table->unique(['entity_id','attribute_id','store_id'], 'UNQ_CAT_PRD_ENTT_DEC_ENTT_ID_ATTR_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_entity_decimal');
	}

}
