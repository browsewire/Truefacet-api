<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductSuperAttributeLabelTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_super_attribute_label', function(Blueprint $table)
		{
			$table->foreign('product_super_attribute_id', 'FK_309442281DF7784210ED82B2CC51E5D5')->references('product_super_attribute_id')->on('catalog_product_super_attribute')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('store_id', 'FK_CAT_PRD_SPR_ATTR_LBL_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_super_attribute_label', function(Blueprint $table)
		{
			$table->dropForeign('FK_309442281DF7784210ED82B2CC51E5D5');
			$table->dropForeign('FK_CAT_PRD_SPR_ATTR_LBL_STORE_ID_CORE_STORE_STORE_ID');
		});
	}

}
