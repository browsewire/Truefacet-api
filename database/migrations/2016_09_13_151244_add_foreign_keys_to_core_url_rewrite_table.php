<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCoreUrlRewriteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('core_url_rewrite', function(Blueprint $table)
		{
			$table->foreign('category_id', 'FK_CORE_URL_REWRITE_CTGR_ID_CAT_CTGR_ENTT_ENTT_ID')->references('entity_id')->on('catalog_category_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('product_id', 'FK_CORE_URL_REWRITE_PRODUCT_ID_CATALOG_PRODUCT_ENTITY_ENTITY_ID')->references('entity_id')->on('catalog_product_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('store_id', 'FK_CORE_URL_REWRITE_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('core_url_rewrite', function(Blueprint $table)
		{
			$table->dropForeign('FK_CORE_URL_REWRITE_CTGR_ID_CAT_CTGR_ENTT_ENTT_ID');
			$table->dropForeign('FK_CORE_URL_REWRITE_PRODUCT_ID_CATALOG_PRODUCT_ENTITY_ENTITY_ID');
			$table->dropForeign('FK_CORE_URL_REWRITE_STORE_ID_CORE_STORE_STORE_ID');
		});
	}

}
