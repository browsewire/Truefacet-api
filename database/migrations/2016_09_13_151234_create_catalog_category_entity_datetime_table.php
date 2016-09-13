<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogCategoryEntityDatetimeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_category_entity_datetime', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned();
			$table->smallInteger('attribute_id')->unsigned()->index('IDX_CATALOG_CATEGORY_ENTITY_DATETIME_ATTRIBUTE_ID');
			$table->smallInteger('store_id')->unsigned()->index('IDX_CATALOG_CATEGORY_ENTITY_DATETIME_STORE_ID');
			$table->integer('entity_id')->unsigned()->index('IDX_CATALOG_CATEGORY_ENTITY_DATETIME_ENTITY_ID');
			$table->dateTime('value')->nullable();
			$table->unique(['entity_type_id','entity_id','attribute_id','store_id'], 'UNQ_CAT_CTGR_ENTT_DTIME_ENTT_TYPE_ID_ENTT_ID_ATTR_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_category_entity_datetime');
	}

}
