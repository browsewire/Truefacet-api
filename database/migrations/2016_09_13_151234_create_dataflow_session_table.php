<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDataflowSessionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('dataflow_session', function(Blueprint $table)
		{
			$table->integer('session_id', true);
			$table->integer('user_id');
			$table->dateTime('created_date')->nullable();
			$table->string('file')->nullable();
			$table->string('type', 32)->nullable();
			$table->string('direction', 32)->nullable();
			$table->string('comment')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('dataflow_session');
	}

}
