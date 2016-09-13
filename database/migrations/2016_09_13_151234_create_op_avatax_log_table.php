<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateOpAvataxLogTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('op_avatax_log', function(Blueprint $table)
		{
			$table->increments('log_id');
			$table->smallInteger('store_id')->unsigned()->nullable();
			$table->string('level', 50)->nullable();
			$table->string('type', 50)->nullable();
			$table->text('request', 65535)->nullable();
			$table->text('result', 65535)->nullable();
			$table->text('additional', 65535)->nullable();
			$table->dateTime('created_at')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('op_avatax_log');
	}

}
