<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateReviewEntitySummaryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('review_entity_summary', function(Blueprint $table)
		{
			$table->bigInteger('primary_id', true);
			$table->bigInteger('entity_pk_value')->default(0);
			$table->smallInteger('entity_type')->default(0);
			$table->smallInteger('reviews_count')->default(0);
			$table->smallInteger('rating_summary')->default(0);
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_REVIEW_ENTITY_SUMMARY_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('review_entity_summary');
	}

}
