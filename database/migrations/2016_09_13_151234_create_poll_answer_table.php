<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreatePollAnswerTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('poll_answer', function(Blueprint $table)
		{
			$table->increments('answer_id');
			$table->integer('poll_id')->unsigned()->default(0)->index('IDX_POLL_ANSWER_POLL_ID');
			$table->string('answer_title')->nullable();
			$table->integer('votes_count')->unsigned()->default(0);
			$table->smallInteger('answer_order')->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('poll_answer');
	}

}
