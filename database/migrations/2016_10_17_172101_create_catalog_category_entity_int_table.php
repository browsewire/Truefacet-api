<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogCategoryEntityIntTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_category_entity_int', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned();
			$table->smallInteger('attribute_id')->unsigned()->index('IDX_CATALOG_CATEGORY_ENTITY_INT_ATTRIBUTE_ID');
			$table->smallInteger('store_id')->unsigned()->index('IDX_CATALOG_CATEGORY_ENTITY_INT_STORE_ID');
			$table->integer('entity_id')->unsigned()->index('IDX_CATALOG_CATEGORY_ENTITY_INT_ENTITY_ID');
			$table->integer('value')->nullable();
			$table->unique(['entity_type_id','entity_id','attribute_id','store_id'], 'UNQ_CAT_CTGR_ENTT_INT_ENTT_TYPE_ID_ENTT_ID_ATTR_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_category_entity_int');
	}

}
