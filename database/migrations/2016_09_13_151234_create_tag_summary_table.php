<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTagSummaryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('tag_summary', function(Blueprint $table)
		{
			$table->integer('tag_id')->unsigned()->default(0)->index('IDX_TAG_SUMMARY_TAG_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_TAG_SUMMARY_STORE_ID');
			$table->integer('customers')->unsigned()->default(0);
			$table->integer('products')->unsigned()->default(0);
			$table->integer('uses')->unsigned()->default(0);
			$table->integer('historical_uses')->unsigned()->default(0);
			$table->integer('popularity')->unsigned()->default(0);
			$table->integer('base_popularity')->unsigned()->default(0);
			$table->primary(['tag_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('tag_summary');
	}

}
