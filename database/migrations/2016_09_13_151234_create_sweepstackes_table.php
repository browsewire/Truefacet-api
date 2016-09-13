<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSweepstackesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sweepstackes', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->string('firstname')->nullable();
			$table->string('lastname')->nullable();
			$table->string('email')->nullable();
			$table->string('remember')->nullable();
			$table->string('record')->nullable();
			$table->string('instagram')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sweepstackes');
	}

}
