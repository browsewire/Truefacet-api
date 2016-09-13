<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductIndexWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_index_website', function(Blueprint $table)
		{
			$table->foreign('website_id', 'FK_CAT_PRD_IDX_WS_WS_ID_CORE_WS_WS_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_index_website', function(Blueprint $table)
		{
			$table->dropForeign('FK_CAT_PRD_IDX_WS_WS_ID_CORE_WS_WS_ID');
		});
	}

}
