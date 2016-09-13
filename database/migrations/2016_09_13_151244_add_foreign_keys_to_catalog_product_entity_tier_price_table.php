<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductEntityTierPriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_entity_tier_price', function(Blueprint $table)
		{
			$table->foreign('customer_group_id', 'FK_6E08D719F0501DD1D8E6D4EFF2511C85')->references('customer_group_id')->on('customer_group')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('entity_id', 'FK_CAT_PRD_ENTT_TIER_PRICE_ENTT_ID_CAT_PRD_ENTT_ENTT_ID')->references('entity_id')->on('catalog_product_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('website_id', 'FK_CAT_PRD_ENTT_TIER_PRICE_WS_ID_CORE_WS_WS_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_entity_tier_price', function(Blueprint $table)
		{
			$table->dropForeign('FK_6E08D719F0501DD1D8E6D4EFF2511C85');
			$table->dropForeign('FK_CAT_PRD_ENTT_TIER_PRICE_ENTT_ID_CAT_PRD_ENTT_ENTT_ID');
			$table->dropForeign('FK_CAT_PRD_ENTT_TIER_PRICE_WS_ID_CORE_WS_WS_ID');
		});
	}

}
