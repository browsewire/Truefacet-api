<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductEntityGroupPriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_entity_group_price', function(Blueprint $table)
		{
			$table->foreign('entity_id', 'FK_CAT_PRD_ENTT_GROUP_PRICE_ENTT_ID_CAT_PRD_ENTT_ENTT_ID')->references('entity_id')->on('catalog_product_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('website_id', 'FK_CAT_PRD_ENTT_GROUP_PRICE_WS_ID_CORE_WS_WS_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('customer_group_id', 'FK_DF909D22C11B60B1E5E3EE64AB220ECE')->references('customer_group_id')->on('customer_group')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_entity_group_price', function(Blueprint $table)
		{
			$table->dropForeign('FK_CAT_PRD_ENTT_GROUP_PRICE_ENTT_ID_CAT_PRD_ENTT_ENTT_ID');
			$table->dropForeign('FK_CAT_PRD_ENTT_GROUP_PRICE_WS_ID_CORE_WS_WS_ID');
			$table->dropForeign('FK_DF909D22C11B60B1E5E3EE64AB220ECE');
		});
	}

}
