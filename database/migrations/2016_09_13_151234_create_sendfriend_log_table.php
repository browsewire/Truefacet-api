<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSendfriendLogTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sendfriend_log', function(Blueprint $table)
		{
			$table->increments('log_id');
			$table->bigInteger('ip')->unsigned()->default(0)->index('IDX_SENDFRIEND_LOG_IP');
			$table->integer('time')->unsigned()->default(0)->index('IDX_SENDFRIEND_LOG_TIME');
			$table->smallInteger('website_id')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sendfriend_log');
	}

}
