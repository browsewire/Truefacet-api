<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRatingOptionVoteAggregatedTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rating_option_vote_aggregated', function(Blueprint $table)
		{
			$table->integer('primary_id', true);
			$table->smallInteger('rating_id')->unsigned()->default(0)->index('IDX_RATING_OPTION_VOTE_AGGREGATED_RATING_ID');
			$table->bigInteger('entity_pk_value')->unsigned()->default(0);
			$table->integer('vote_count')->unsigned()->default(0);
			$table->integer('vote_value_sum')->unsigned()->default(0);
			$table->smallInteger('percent')->default(0);
			$table->smallInteger('percent_approved')->nullable()->default(0);
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_RATING_OPTION_VOTE_AGGREGATED_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rating_option_vote_aggregated');
	}

}
