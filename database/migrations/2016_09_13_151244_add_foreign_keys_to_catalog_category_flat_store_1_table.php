<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogCategoryFlatStore1Table extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_category_flat_store_1', function(Blueprint $table)
		{
			$table->foreign('store_id', 'FK_CATALOG_CATEGORY_FLAT_STORE_1_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('entity_id', 'FK_CAT_CTGR_FLAT_STORE_1_ENTT_ID_CAT_CTGR_ENTT_ENTT_ID')->references('entity_id')->on('catalog_category_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_category_flat_store_1', function(Blueprint $table)
		{
			$table->dropForeign('FK_CATALOG_CATEGORY_FLAT_STORE_1_STORE_ID_CORE_STORE_STORE_ID');
			$table->dropForeign('FK_CAT_CTGR_FLAT_STORE_1_ENTT_ID_CAT_CTGR_ENTT_ENTT_ID');
		});
	}

}
