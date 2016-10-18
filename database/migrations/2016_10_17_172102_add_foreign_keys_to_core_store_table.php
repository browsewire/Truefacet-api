<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCoreStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('core_store', function(Blueprint $table)
		{
			$table->foreign('group_id', 'FK_CORE_STORE_GROUP_ID_CORE_STORE_GROUP_GROUP_ID')->references('group_id')->on('core_store_group')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('website_id', 'FK_CORE_STORE_WEBSITE_ID_CORE_WEBSITE_WEBSITE_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('core_store', function(Blueprint $table)
		{
			$table->dropForeign('FK_CORE_STORE_GROUP_ID_CORE_STORE_GROUP_GROUP_ID');
			$table->dropForeign('FK_CORE_STORE_WEBSITE_ID_CORE_WEBSITE_WEBSITE_ID');
		});
	}

}
