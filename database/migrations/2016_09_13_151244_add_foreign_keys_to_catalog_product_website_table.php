<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_website', function(Blueprint $table)
		{
			$table->foreign('website_id', 'FK_CATALOG_PRODUCT_WEBSITE_WEBSITE_ID_CORE_WEBSITE_WEBSITE_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('product_id', 'FK_CAT_PRD_WS_PRD_ID_CAT_PRD_ENTT_ENTT_ID')->references('entity_id')->on('catalog_product_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_website', function(Blueprint $table)
		{
			$table->dropForeign('FK_CATALOG_PRODUCT_WEBSITE_WEBSITE_ID_CORE_WEBSITE_WEBSITE_ID');
			$table->dropForeign('FK_CAT_PRD_WS_PRD_ID_CAT_PRD_ENTT_ENTT_ID');
		});
	}

}
