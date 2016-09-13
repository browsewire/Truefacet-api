<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateReviewStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('review_store', function(Blueprint $table)
		{
			$table->bigInteger('review_id')->unsigned()->default(0);
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_REVIEW_STORE_STORE_ID');
			$table->primary(['review_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('review_store');
	}

}
