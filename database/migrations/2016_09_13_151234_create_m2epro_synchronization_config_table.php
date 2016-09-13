<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproSynchronizationConfigTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_synchronization_config', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('group')->nullable()->index('group');
			$table->string('key')->index('key');
			$table->string('value')->nullable()->index('value');
			$table->text('notice', 65535)->nullable();
			$table->dateTime('update_date')->nullable();
			$table->dateTime('create_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_synchronization_config');
	}

}
