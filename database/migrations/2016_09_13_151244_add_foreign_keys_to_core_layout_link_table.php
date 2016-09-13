<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCoreLayoutLinkTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('core_layout_link', function(Blueprint $table)
		{
			$table->foreign('store_id', 'FK_CORE_LAYOUT_LINK_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('layout_update_id', 'FK_CORE_LYT_LNK_LYT_UPDATE_ID_CORE_LYT_UPDATE_LYT_UPDATE_ID')->references('layout_update_id')->on('core_layout_update')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('core_layout_link', function(Blueprint $table)
		{
			$table->dropForeign('FK_CORE_LAYOUT_LINK_STORE_ID_CORE_STORE_STORE_ID');
			$table->dropForeign('FK_CORE_LYT_LNK_LYT_UPDATE_ID_CORE_LYT_UPDATE_LYT_UPDATE_ID');
		});
	}

}
