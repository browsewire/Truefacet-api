<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogCompareItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_compare_item', function(Blueprint $table)
		{
			$table->foreign('customer_id', 'FK_CATALOG_COMPARE_ITEM_CUSTOMER_ID_CUSTOMER_ENTITY_ENTITY_ID')->references('entity_id')->on('customer_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('store_id', 'FK_CATALOG_COMPARE_ITEM_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('SET NULL');
			$table->foreign('product_id', 'FK_CAT_CMP_ITEM_PRD_ID_CAT_PRD_ENTT_ENTT_ID')->references('entity_id')->on('catalog_product_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_compare_item', function(Blueprint $table)
		{
			$table->dropForeign('FK_CATALOG_COMPARE_ITEM_CUSTOMER_ID_CUSTOMER_ENTITY_ENTITY_ID');
			$table->dropForeign('FK_CATALOG_COMPARE_ITEM_STORE_ID_CORE_STORE_STORE_ID');
			$table->dropForeign('FK_CAT_CMP_ITEM_PRD_ID_CAT_PRD_ENTT_ENTT_ID');
		});
	}

}
