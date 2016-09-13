<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductOptionTitleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_option_title', function(Blueprint $table)
		{
			$table->foreign('store_id', 'FK_CATALOG_PRODUCT_OPTION_TITLE_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('option_id', 'FK_CAT_PRD_OPT_TTL_OPT_ID_CAT_PRD_OPT_OPT_ID')->references('option_id')->on('catalog_product_option')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_option_title', function(Blueprint $table)
		{
			$table->dropForeign('FK_CATALOG_PRODUCT_OPTION_TITLE_STORE_ID_CORE_STORE_STORE_ID');
			$table->dropForeign('FK_CAT_PRD_OPT_TTL_OPT_ID_CAT_PRD_OPT_OPT_ID');
		});
	}

}
