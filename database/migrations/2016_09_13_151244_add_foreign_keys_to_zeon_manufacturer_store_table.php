<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToZeonManufacturerStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('zeon_manufacturer_store', function(Blueprint $table)
		{
			$table->foreign('manufacturer_id', 'FK_ZEON_MANUFR_STORE_MANUFR_ID_ZEON_MANUFR_MANUFR_ID')->references('manufacturer_id')->on('zeon_manufacturer')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('store_id', 'FK_ZEON_MANUFR_STORE_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('zeon_manufacturer_store', function(Blueprint $table)
		{
			$table->dropForeign('FK_ZEON_MANUFR_STORE_MANUFR_ID_ZEON_MANUFR_MANUFR_ID');
			$table->dropForeign('FK_ZEON_MANUFR_STORE_STORE_ID_CORE_STORE_STORE_ID');
		});
	}

}
