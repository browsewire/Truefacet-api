<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductBundleSelectionPriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_bundle_selection_price', function(Blueprint $table)
		{
			$table->foreign('website_id', 'FK_CAT_PRD_BNDL_SELECTION_PRICE_WS_ID_CORE_WS_WS_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('selection_id', 'FK_DCF37523AA05D770A70AA4ED7C2616E4')->references('selection_id')->on('catalog_product_bundle_selection')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_bundle_selection_price', function(Blueprint $table)
		{
			$table->dropForeign('FK_CAT_PRD_BNDL_SELECTION_PRICE_WS_ID_CORE_WS_WS_ID');
			$table->dropForeign('FK_DCF37523AA05D770A70AA4ED7C2616E4');
		});
	}

}
