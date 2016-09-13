<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCmsPageStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('cms_page_store', function(Blueprint $table)
		{
			$table->foreign('page_id', 'FK_CMS_PAGE_STORE_PAGE_ID_CMS_PAGE_PAGE_ID')->references('page_id')->on('cms_page')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('store_id', 'FK_CMS_PAGE_STORE_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('cms_page_store', function(Blueprint $table)
		{
			$table->dropForeign('FK_CMS_PAGE_STORE_PAGE_ID_CMS_PAGE_PAGE_ID');
			$table->dropForeign('FK_CMS_PAGE_STORE_STORE_ID_CORE_STORE_STORE_ID');
		});
	}

}
