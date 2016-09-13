<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateZeonManufacturerStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('zeon_manufacturer_store', function(Blueprint $table)
		{
			$table->increments('manufacturer_id');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_ZEON_MANUFACTURER_STORE_STORE_ID');
			$table->primary(['manufacturer_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('zeon_manufacturer_store');
	}

}
