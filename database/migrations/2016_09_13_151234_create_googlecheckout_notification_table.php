<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateGooglecheckoutNotificationTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('googlecheckout_notification', function(Blueprint $table)
		{
			$table->string('serial_number', 64)->primary();
			$table->dateTime('started_at')->nullable();
			$table->smallInteger('status')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('googlecheckout_notification');
	}

}
