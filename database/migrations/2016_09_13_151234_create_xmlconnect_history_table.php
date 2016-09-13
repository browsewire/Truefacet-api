<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateXmlconnectHistoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('xmlconnect_history', function(Blueprint $table)
		{
			$table->increments('history_id');
			$table->smallInteger('application_id')->unsigned()->index('FK_8F08B9513373BC19F49EE3EF8340E270');
			$table->dateTime('created_at')->nullable();
			$table->smallInteger('store_id')->unsigned()->nullable();
			$table->binary('params', 65535)->nullable();
			$table->string('title', 200);
			$table->string('activation_key');
			$table->string('name');
			$table->string('code', 32);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('xmlconnect_history');
	}

}
