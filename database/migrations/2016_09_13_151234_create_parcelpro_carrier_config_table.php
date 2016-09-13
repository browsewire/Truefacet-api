<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateParcelproCarrierConfigTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('parcelpro_carrier_config', function(Blueprint $table)
		{
			$table->increments('index_id');
			$table->string('carrier')->default('');
			$table->string('config_type')->default('');
			$table->string('config_key')->default('');
			$table->string('config_value')->default('');
			$table->string('apply_to')->default('');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('parcelpro_carrier_config');
	}

}
