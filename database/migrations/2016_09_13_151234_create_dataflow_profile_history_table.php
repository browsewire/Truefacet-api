<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDataflowProfileHistoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('dataflow_profile_history', function(Blueprint $table)
		{
			$table->increments('history_id');
			$table->integer('profile_id')->unsigned()->default(0)->index('IDX_DATAFLOW_PROFILE_HISTORY_PROFILE_ID');
			$table->string('action_code', 64)->nullable();
			$table->integer('user_id')->unsigned()->default(0);
			$table->dateTime('performed_at')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('dataflow_profile_history');
	}

}
