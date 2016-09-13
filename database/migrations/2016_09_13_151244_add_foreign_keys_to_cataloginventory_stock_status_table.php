<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCataloginventoryStockStatusTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('cataloginventory_stock_status', function(Blueprint $table)
		{
			$table->foreign('product_id', 'FK_CATINV_STOCK_STS_PRD_ID_CAT_PRD_ENTT_ENTT_ID')->references('entity_id')->on('catalog_product_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('stock_id', 'FK_CATINV_STOCK_STS_STOCK_ID_CATINV_STOCK_STOCK_ID')->references('stock_id')->on('cataloginventory_stock')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('website_id', 'FK_CATINV_STOCK_STS_WS_ID_CORE_WS_WS_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('cataloginventory_stock_status', function(Blueprint $table)
		{
			$table->dropForeign('FK_CATINV_STOCK_STS_PRD_ID_CAT_PRD_ENTT_ENTT_ID');
			$table->dropForeign('FK_CATINV_STOCK_STS_STOCK_ID_CATINV_STOCK_STOCK_ID');
			$table->dropForeign('FK_CATINV_STOCK_STS_WS_ID_CORE_WS_WS_ID');
		});
	}

}
