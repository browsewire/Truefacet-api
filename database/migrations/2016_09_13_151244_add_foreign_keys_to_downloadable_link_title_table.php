<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToDownloadableLinkTitleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('downloadable_link_title', function(Blueprint $table)
		{
			$table->foreign('link_id', 'FK_DOWNLOADABLE_LINK_TITLE_LINK_ID_DOWNLOADABLE_LINK_LINK_ID')->references('link_id')->on('downloadable_link')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('store_id', 'FK_DOWNLOADABLE_LINK_TITLE_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('downloadable_link_title', function(Blueprint $table)
		{
			$table->dropForeign('FK_DOWNLOADABLE_LINK_TITLE_LINK_ID_DOWNLOADABLE_LINK_LINK_ID');
			$table->dropForeign('FK_DOWNLOADABLE_LINK_TITLE_STORE_ID_CORE_STORE_STORE_ID');
		});
	}

}
