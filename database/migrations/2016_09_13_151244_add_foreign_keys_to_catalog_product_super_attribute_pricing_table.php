<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductSuperAttributePricingTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_super_attribute_pricing', function(Blueprint $table)
		{
			$table->foreign('website_id', 'FK_CAT_PRD_SPR_ATTR_PRICING_WS_ID_CORE_WS_WS_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('product_super_attribute_id', 'FK_CDE8813117106CFAA3AD209358F66332')->references('product_super_attribute_id')->on('catalog_product_super_attribute')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_super_attribute_pricing', function(Blueprint $table)
		{
			$table->dropForeign('FK_CAT_PRD_SPR_ATTR_PRICING_WS_ID_CORE_WS_WS_ID');
			$table->dropForeign('FK_CDE8813117106CFAA3AD209358F66332');
		});
	}

}
