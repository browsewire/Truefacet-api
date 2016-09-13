<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToZeonManufacturerTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('zeon_manufacturer', function(Blueprint $table)
		{
			$table->foreign('manufacturer', 'FK_ZEON_MANUFACTURER_OPT_ID_EAV_ATTR_OPT_OPT_ID')->references('option_id')->on('eav_attribute_option')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('zeon_manufacturer', function(Blueprint $table)
		{
			$table->dropForeign('FK_ZEON_MANUFACTURER_OPT_ID_EAV_ATTR_OPT_OPT_ID');
		});
	}

}
