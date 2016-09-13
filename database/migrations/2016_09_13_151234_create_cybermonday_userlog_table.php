<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCybermondayUserlogTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('cybermonday_userlog', function(Blueprint $table)
		{
			$table->integer('log_id', true);
			$table->string('email_id');
			$table->integer('result')->unsigned();
			$table->string('discount', 50);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('cybermonday_userlog');
	}

}
