<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRatingOptionVoteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rating_option_vote', function(Blueprint $table)
		{
			$table->bigInteger('vote_id', true)->unsigned();
			$table->integer('option_id')->unsigned()->default(0)->index('IDX_RATING_OPTION_VOTE_OPTION_ID');
			$table->string('remote_ip', 16);
			$table->bigInteger('remote_ip_long')->default(0);
			$table->integer('customer_id')->unsigned()->nullable()->default(0);
			$table->bigInteger('entity_pk_value')->unsigned()->default(0);
			$table->smallInteger('rating_id')->unsigned()->default(0);
			$table->bigInteger('review_id')->unsigned()->nullable()->index('FK_RATING_OPTION_VOTE_REVIEW_ID_REVIEW_REVIEW_ID');
			$table->smallInteger('percent')->default(0);
			$table->smallInteger('value')->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rating_option_vote');
	}

}
