<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreatePollTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('poll', function(Blueprint $table)
		{
			$table->increments('poll_id');
			$table->string('poll_title')->nullable();
			$table->integer('votes_count')->unsigned()->default(0);
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_POLL_STORE_ID');
			$table->timestamp('date_posted')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->dateTime('date_closed')->nullable();
			$table->smallInteger('active')->default(1);
			$table->smallInteger('closed')->default(0);
			$table->smallInteger('answers_display')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('poll');
	}

}
