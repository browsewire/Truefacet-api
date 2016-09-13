<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToDesignChangeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('design_change', function(Blueprint $table)
		{
			$table->foreign('store_id', 'FK_DESIGN_CHANGE_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('design_change', function(Blueprint $table)
		{
			$table->dropForeign('FK_DESIGN_CHANGE_STORE_ID_CORE_STORE_STORE_ID');
		});
	}

}
