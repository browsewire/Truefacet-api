<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateReviewDetailTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('review_detail', function(Blueprint $table)
		{
			$table->bigInteger('detail_id', true)->unsigned();
			$table->bigInteger('review_id')->unsigned()->default(0)->index('IDX_REVIEW_DETAIL_REVIEW_ID');
			$table->smallInteger('store_id')->unsigned()->nullable()->default(0)->index('IDX_REVIEW_DETAIL_STORE_ID');
			$table->string('title');
			$table->text('detail', 65535);
			$table->string('nickname', 128);
			$table->integer('customer_id')->unsigned()->nullable()->index('IDX_REVIEW_DETAIL_CUSTOMER_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('review_detail');
	}

}
