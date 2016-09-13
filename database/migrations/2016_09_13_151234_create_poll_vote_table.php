<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreatePollVoteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('poll_vote', function(Blueprint $table)
		{
			$table->increments('vote_id');
			$table->integer('poll_id')->unsigned()->default(0);
			$table->integer('poll_answer_id')->unsigned()->default(0)->index('IDX_POLL_VOTE_POLL_ANSWER_ID');
			$table->bigInteger('ip_address')->nullable();
			$table->integer('customer_id')->nullable();
			$table->dateTime('vote_time')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('poll_vote');
	}

}
