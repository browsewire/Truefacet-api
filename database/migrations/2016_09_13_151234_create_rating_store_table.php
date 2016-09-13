<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRatingStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rating_store', function(Blueprint $table)
		{
			$table->smallInteger('rating_id')->unsigned()->default(0);
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_RATING_STORE_STORE_ID');
			$table->primary(['rating_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rating_store');
	}

}
