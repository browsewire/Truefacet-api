<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCmsBlockStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('cms_block_store', function(Blueprint $table)
		{
			$table->foreign('block_id', 'FK_CMS_BLOCK_STORE_BLOCK_ID_CMS_BLOCK_BLOCK_ID')->references('block_id')->on('cms_block')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('store_id', 'FK_CMS_BLOCK_STORE_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('cms_block_store', function(Blueprint $table)
		{
			$table->dropForeign('FK_CMS_BLOCK_STORE_BLOCK_ID_CMS_BLOCK_BLOCK_ID');
			$table->dropForeign('FK_CMS_BLOCK_STORE_STORE_ID_CORE_STORE_STORE_ID');
		});
	}

}
